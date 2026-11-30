<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFactureRequest;
use App\Http\Requests\UpdateFactureRequest;
use App\Models\ClinicDocumentSetting;
use App\Models\Consultation;
use App\Models\Facture;
use App\Models\Medicament;
use App\Services\FactureService;
use App\Support\Documents\DocumentPresenter;
use App\Support\Documents\PdfRenderer;
use App\Support\Documents\PhoneNumberNormalizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;
use Throwable;

class FactureController extends Controller
{
    public function __construct(
        private FactureService $factureService
    ) {}

    public function index(Request $request): View
    {
        $query = Facture::with('consultation.patient.client', 'items')->latest();
        
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('numero', 'like', "%{$s}%")
                    ->orWhereHas('consultation.patient', fn ($q) => $q->where('nom', 'like', "%{$s}%"));
            });
        }
        
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }
        
        $factures = $query->paginate(10)->withQueryString();
        
        return view('factures.index', compact('factures'));
    }

    public function create(): View
    {
        $consultationsSansFacture = Consultation::whereDoesntHave('facture')
            ->with('patient.client')
            ->latest('date_consultation')
            ->get();
            
        return view('factures.create', compact('consultationsSansFacture'));
    }

    public function store(StoreFactureRequest $request): RedirectResponse
    {
        $consultation = Consultation::findOrFail($request->consultation_id);
        $facture = $this->factureService->createFromConsultation($consultation, $request->validated());
        
        return redirect()->route('factures.show', $facture)
            ->with('success', 'Facture créée avec succès.');
    }

    public function show(Facture $facture): View
    {
        $facture->load('consultation.patient.client', 'consultation.veterinaire', 'items');
        $settings = ClinicDocumentSetting::current();
        $presenter = app(DocumentPresenter::class);
        $document = $presenter->invoice($facture, $settings);
        $shareUrl = URL::temporarySignedRoute(
            'factures.share-pdf',
            now()->addDays(7),
            ['facture' => $facture->id]
        );
        $phone = $facture->consultation->patient->client->telephone;
        $whatsAppNumber = PhoneNumberNormalizer::toWhatsApp($phone, $settings->country_calling_code);
        $whatsAppUrl = $whatsAppNumber
            ? 'https://wa.me/' . $whatsAppNumber . '?text=' . urlencode($presenter->whatsappMessage(
                'invoice',
                $facture->consultation->patient->client->nom_complet,
                $facture->numero,
                $document['date'],
                $document['clinic']['name'],
                $shareUrl,
                $document['total']
            ))
            : null;

        return view('factures.show', [
            'facture' => $facture,
            'document' => $document,
            'pdfUrl' => route('factures.pdf', $facture),
            'whatsAppUrl' => $whatsAppUrl,
            'whatsAppInvalid' => trim((string) $phone) !== '' && $whatsAppNumber === null,
        ]);
    }

    public function edit(Facture $facture): View
    {
        if ($facture->isIssued()) {
            return redirect()->route('factures.show', $facture)
                ->with('error', 'Une facture émise ne peut plus être modifiée. Enregistrez un paiement ou établissez un avoir.');
        }

        // Charger les médicaments disponibles
        $medicaments = Medicament::orderBy('nom')->get();
        
        // Charger les items existants de la facture si vous avez une relation
        $facture->load('items');
        
        return view('factures.edit', compact('facture', 'medicaments'));
    }

    public function update(UpdateFactureRequest $request, Facture $facture): RedirectResponse
    {
        if ($facture->isIssued()) {
            return redirect()->route('factures.show', $facture)
                ->with('error', 'Une facture émise ne peut plus être modifiée. Enregistrez un paiement ou établissez un avoir.');
        }

        $data = $request->validated();
        $items = $data['items'] ?? [];
        unset($data['items']);
        foreach ($items as $itemData) {
            if (empty($itemData['medicament_id'])) {
                continue;
            }

            $medicament = Medicament::findOrFail($itemData['medicament_id']);
            if ($medicament->stock < (int) $itemData['quantity']) {
                return back()->withErrors([
                    'stock' => "Stock insuffisant pour {$medicament->nom}. Stock disponible : {$medicament->stock}"
                ])->withInput();
            }
        }

        DB::transaction(function () use ($facture, $data, $items) {
            $status = $data['statut'];
            $data['montant_verse'] = $status === 'non_payee'
                ? 0
                : ($data['montant_verse'] ?? 0);
            $data['date_paiement'] = in_array($status, ['payee', 'partielle'], true) ? now() : null;
            $facture->update($data);

            foreach ($items as $itemData) {
                $quantity = (int) $itemData['quantity'];
                if (!empty($itemData['medicament_id'])) {
                    Medicament::whereKey($itemData['medicament_id'])->decrement('stock', $quantity);
                }

                $facture->items()->create([
                    'type' => $itemData['type'],
                    'medicament_id' => $itemData['medicament_id'] ?? null,
                    'nom' => $itemData['name'],
                    'quantite' => $quantity,
                    'prix_unitaire' => $itemData['price'],
                    'notes' => $itemData['notes'] ?? null,
                ]);
            }

            if ($status === 'payee') {
                $facture->load(['consultation', 'items']);
                $this->factureService->marquerPayee($facture, $data['mode_paiement']);
            } elseif ($status === 'partielle') {
                $facture->load(['consultation', 'items']);
                $this->factureService->synchroniserPaiement($facture);
            }
        });

        return redirect()->route('factures.show', $facture)
            ->with('success', 'Facture mise à jour avec succès.');
    }

    public function destroy(Facture $facture): RedirectResponse
    {
        return redirect()->route('factures.show', $facture)
            ->with('error', 'Les numéros de facture sont conservés pour garantir la séquence. La suppression des factures est désactivée.');
    }

    public function marquerPayee(Facture $facture, Request $request): RedirectResponse
    {
        $data = $request->validate([
            'mode_paiement' => ['nullable', 'in:cash,mobile_money,carte,virement,wave,orange_money,free'],
        ]);
        $this->factureService->marquerPayee($facture, $data['mode_paiement'] ?? null);

        return back()->with('success', 'Facture marquée comme payée.');
    }

    public function recordPayment(Facture $facture, Request $request): RedirectResponse
    {
        $data = $request->validate([
            'montant' => ['required', 'numeric', 'gt:0'],
            'mode_paiement' => ['required', 'in:cash,mobile_money,carte,virement,wave,orange_money,free'],
        ]);

        if ($facture->isPayee()) {
            return back()->with('error', 'Cette facture est déjà intégralement payée.');
        }

        $this->factureService->enregistrerPaiement(
            $facture,
            (string) $data['montant'],
            $data['mode_paiement']
        );

        return back()->with('success', 'Paiement enregistré.');
    }

    public function downloadPdf(Facture $facture)
    {
        $facture->load('consultation.patient.client', 'consultation.veterinaire', 'items');
        $document = app(DocumentPresenter::class)->invoice($facture, ClinicDocumentSetting::current());
        $pdf = app(PdfRenderer::class)->render($document);

        return $pdf->download($this->filename($facture));
    }

    public function downloadPdfShared(Facture $facture)
    {
        $facture->load('consultation.patient.client', 'consultation.veterinaire', 'items');
        $document = app(DocumentPresenter::class)->invoice($facture, ClinicDocumentSetting::current());
        $pdf = app(PdfRenderer::class)->render($document);

        return $pdf->stream($this->filename($facture));
    }

    public function sendEmailPdf(Facture $facture): RedirectResponse
    {
        $facture->load('consultation.patient.client', 'consultation.veterinaire', 'items');

        $client = $facture->consultation->patient->client;
        $email = trim((string) ($client->email ?? ''));

        if ($email === '') {
            return back()->withErrors(['email' => 'Aucun email renseigne pour ce client.']);
        }

        $settings = ClinicDocumentSetting::current();
        $document = app(DocumentPresenter::class)->invoice($facture, $settings);
        $pdf = app(PdfRenderer::class)->render($document);
        $pdfContent = $pdf->output();
        $filename = $this->filename($facture);

        $message = "Bonjour {$client->nom_complet},\n\n" .
            "Veuillez trouver en piece jointe votre facture numero {$facture->numero}.\n" .
            "Montant total : " . $document['total'] . ".\n\n" .
            "Merci pour votre confiance.";

        try {
            Mail::raw($message, function ($mail) use ($email, $facture, $pdfContent, $filename) {
                $mail->to($email)
                    ->subject('Facture ' . $facture->numero)
                    ->attachData($pdfContent, $filename, ['mime' => 'application/pdf']);
            });
        } catch (Throwable $e) {
            return back()->withErrors(['email' => "Erreur lors de l'envoi de l'email : " . $e->getMessage()]);
        }

        return back()->with('success', 'Facture envoyee par email avec le PDF en piece jointe.');
    }

    private function filename(Facture $facture): string
    {
        return 'Facture-' . preg_replace('/[^A-Za-z0-9_-]/', '_', $facture->numero) . '.pdf';
    }
}

