<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrdonnanceRequest;
use App\Http\Requests\UpdateOrdonnanceRequest;
use App\Models\ClinicDocumentSetting;
use App\Models\Medicament;
use App\Models\Ordonnance;
use App\Models\OrdonnanceItem;
use App\Models\Patient;
use App\Models\Role;
use App\Models\User;
use App\Support\Documents\DocumentPresenter;
use App\Support\Documents\Money;
use App\Support\Documents\PdfRenderer;
use App\Support\Documents\PhoneNumberNormalizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class OrdonnanceController extends Controller
{
    public function index(Request $request): View
    {
        $query = Ordonnance::with(['patient.client'])->latest('date_ordonnance');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->whereHas('patient', fn ($patientQuery) => $patientQuery
                    ->where('nom', 'like', "%{$s}%")
                    ->orWhereHas('client', fn ($clientQuery) => $clientQuery
                        ->where('nom', 'like', "%{$s}%")
                        ->orWhere('prenom', 'like', "%{$s}%")));
            });
        }

        if ($request->filled('patient_id')) {
            $query->where('patient_id', $request->patient_id);
        }

        if ($request->filled('date_debut')) {
            $query->where('date_ordonnance', '>=', $request->date_debut);
        }

        if ($request->filled('date_fin')) {
            $query->where('date_ordonnance', '<=', $request->date_fin);
        }

        $ordonnances = $query->paginate(15)->withQueryString();

        return view('ordonnances.index', compact('ordonnances'));
    }

    public function create(): View
    {
        $patients = Patient::with('client')->orderBy('nom')->get();
        $veterinaires = User::whereHas('role', fn ($query) => $query->where('slug', Role::VETERINAIRE))
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
        $medicaments = Medicament::query()
            ->with([
                'firme',
                'stockTravail',
                'prelevements' => fn ($q) => $q->where('statut', 'actif')->latest('id'),
            ])
            ->orderBy('nom')
            ->get();

        return view('ordonnances.create', compact('patients', 'medicaments', 'veterinaires'));
    }

    public function store(StoreOrdonnanceRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['medications']);
        $settings = ClinicDocumentSetting::current();
        $data['currency_code'] = $settings->currency_code;
        $data['currency_label'] = $settings->currency_label;
        $data['currency_decimal_places'] = $settings->currency_decimal_places;
        $data['document_snapshot'] = $settings->snapshot();
        $medications = $request->input('medications', []);

        $ordonnance = DB::transaction(function () use ($data, $medications, $settings) {
            $ordonnance = Ordonnance::create($data);
            $totalProduits = 0;

            foreach ($medications as $itemData) {
                $medicament = Medicament::find($itemData['medicament_id'] ?? null);
                if (!$medicament) {
                    continue;
                }

                $doseUtilisee = (float) ($itemData['dose_utilisee'] ?? 0);
                $prixVenteUnitaire = (int) ($itemData['prix_vente_unitaire'] ?? 0);
                $instructions = $itemData['instructions'] ?? null;

                if ($doseUtilisee <= 0 || $prixVenteUnitaire <= 0) {
                    continue;
                }

                $ordonnanceItem = new OrdonnanceItem([
                    'ordonnance_id' => $ordonnance->id,
                    'medicament_id' => $medicament->id,
                    'dose_utilisee' => $doseUtilisee,
                    'prix_vente_unitaire' => $prixVenteUnitaire,
                    'instructions' => $instructions,
                    'voie_administration' => $itemData['voie_administration'] ?? null,
                    'frequence' => $itemData['frequence'] ?? null,
                    'duree_traitement' => $itemData['duree_traitement'] ?? null,
                    'delai_attente' => $itemData['delai_attente'] ?? null,
                    'quantite_totale' => $itemData['quantite_totale'] ?? null,
                ]);
                $ordonnanceItem->medicament()->associate($medicament);
                $ordonnanceItem->calculerMontants();
                $ordonnanceItem->save();

                $totalProduits += Money::multiplyByDecimalQuantity(
                    $prixVenteUnitaire,
                    $doseUtilisee,
                    $settings->currency_decimal_places
                );
            }

            $prixConsultation = Money::toMinorUnits(
                $data['prix'] ?? 0,
                $settings->currency_decimal_places
            );
            $ordonnance->total_ordonnance = Money::fromMinorUnits(
                $totalProduits + $prixConsultation,
                $settings->currency_decimal_places
            );
            $ordonnance->save();

            return $ordonnance;
        });

        return redirect()->route('ordonnances.index')->with('success', 'Ordonnance creee avec succes.');
    }

    public function show(Ordonnance $ordonnance): View
    {
        $ordonnance->load(['patient.client', 'veterinaire', 'items.medicament']);
        $settings = ClinicDocumentSetting::current();
        $presenter = app(DocumentPresenter::class);
        $document = $presenter->prescription($ordonnance, $settings);
        $shareUrl = URL::temporarySignedRoute(
            'ordonnances.share-pdf',
            now()->addDays(7),
            ['ordonnance' => $ordonnance->id]
        );
        $phone = $ordonnance->patient->client->telephone;
        $whatsAppNumber = PhoneNumberNormalizer::toWhatsApp($phone, $settings->country_calling_code);
        $whatsAppUrl = $whatsAppNumber
            ? 'https://wa.me/' . $whatsAppNumber . '?text=' . urlencode($presenter->whatsappMessage(
                'prescription',
                $ordonnance->patient->client->nom_complet,
                $document['display_number'],
                $document['date'],
                $document['clinic']['name'],
                $shareUrl
            ))
            : null;

        return view('ordonnances.show', [
            'ordonnance' => $ordonnance,
            'document' => $document,
            'pdfUrl' => route('ordonnances.pdf', $ordonnance),
            'whatsAppUrl' => $whatsAppUrl,
            'whatsAppInvalid' => trim((string) $phone) !== '' && $whatsAppNumber === null,
        ]);
    }

    public function edit(Ordonnance $ordonnance): View
    {
        $patients = Patient::with('client')->orderBy('nom')->get();
        $veterinaires = User::whereHas('role', fn ($query) => $query->where('slug', Role::VETERINAIRE))
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
        $medicaments = Medicament::query()
            ->with([
                'firme',
                'stockTravail',
                'prelevements' => fn ($q) => $q->where('statut', 'actif')->latest('id'),
            ])
            ->orderBy('nom')
            ->get();
        $ordonnance->load(['items.medicament']);

        return view('ordonnances.edit', compact('ordonnance', 'patients', 'medicaments', 'veterinaires'));
    }

    public function update(UpdateOrdonnanceRequest $request, Ordonnance $ordonnance): RedirectResponse
    {
        $validated = $request->validated();
        $medicationsExisting = $validated['medications_existing'] ?? [];
        $medicationsNew = $validated['medications_new'] ?? [];
        unset($validated['medications_existing'], $validated['medications_new']);
        $settingsForDocument = clone ClinicDocumentSetting::current();
        if ($ordonnance->document_snapshot) {
            $settingsForDocument->forceFill($ordonnance->document_snapshot);
        }
        if ($ordonnance->currency_code !== null) {
            $settingsForDocument->currency_code = $ordonnance->currency_code;
            $settingsForDocument->currency_label = $ordonnance->currency_label;
            $settingsForDocument->currency_decimal_places = $ordonnance->currency_decimal_places;
        }
        if (!$ordonnance->document_snapshot) {
            $validated['currency_code'] = $settingsForDocument->currency_code;
            $validated['currency_label'] = $settingsForDocument->currency_label;
            $validated['currency_decimal_places'] = $settingsForDocument->currency_decimal_places;
            $validated['document_snapshot'] = $settingsForDocument->snapshot();
        }

        DB::transaction(function () use ($ordonnance, $medicationsExisting, $medicationsNew, $validated, $settingsForDocument) {
            $ordonnance->update($validated);
            $itemsExistants = $ordonnance->items()->get()->keyBy('id');
            $idsToKeep = [];
            $totalProduits = 0;
            $settings = $settingsForDocument;

            foreach ($medicationsExisting as $itemId => $itemData) {
                $item = $itemsExistants->get((int) $itemId);
                if (!$item) {
                    continue;
                }

                $nouveauMedicamentId = (int) ($itemData['medicament_id'] ?? $item->medicament_id);
                $nouvelleDose = (float) ($itemData['dose_utilisee'] ?? 0);
                $prixVenteUnitaire = (int) ($itemData['prix_vente_unitaire'] ?? 0);
                $instructions = $itemData['instructions'] ?? null;

                if ($nouvelleDose <= 0 || $prixVenteUnitaire <= 0) {
                    $item->delete();
                    continue;
                }

                $medicament = Medicament::find($nouveauMedicamentId);
                if (!$medicament) {
                    $item->delete();
                    continue;
                }

                $item->medicament_id = $nouveauMedicamentId;
                $item->dose_utilisee = $nouvelleDose;
                $item->prix_vente_unitaire = $prixVenteUnitaire;
                $item->instructions = $instructions;
                $item->voie_administration = $itemData['voie_administration'] ?? null;
                $item->frequence = $itemData['frequence'] ?? null;
                $item->duree_traitement = $itemData['duree_traitement'] ?? null;
                $item->delai_attente = $itemData['delai_attente'] ?? null;
                $item->quantite_totale = $itemData['quantite_totale'] ?? null;
                $item->medicament()->associate($medicament);
                $item->calculerMontants();
                $item->save();

                $idsToKeep[] = $item->id;
                $totalProduits += Money::multiplyByDecimalQuantity(
                    $prixVenteUnitaire,
                    $nouvelleDose,
                    $settings->currency_decimal_places
                );
            }

            foreach ($medicationsNew as $itemData) {
                $medicament = Medicament::find($itemData['medicament_id'] ?? null);
                if (!$medicament) {
                    continue;
                }

                $doseUtilisee = (float) ($itemData['dose_utilisee'] ?? 0);
                $prixVenteUnitaire = (int) ($itemData['prix_vente_unitaire'] ?? 0);
                $instructions = $itemData['instructions'] ?? null;

                if ($doseUtilisee <= 0 || $prixVenteUnitaire <= 0) {
                    continue;
                }

                $item = new OrdonnanceItem([
                    'ordonnance_id' => $ordonnance->id,
                    'medicament_id' => $medicament->id,
                    'dose_utilisee' => $doseUtilisee,
                    'prix_vente_unitaire' => $prixVenteUnitaire,
                    'instructions' => $instructions,
                    'voie_administration' => $itemData['voie_administration'] ?? null,
                    'frequence' => $itemData['frequence'] ?? null,
                    'duree_traitement' => $itemData['duree_traitement'] ?? null,
                    'delai_attente' => $itemData['delai_attente'] ?? null,
                    'quantite_totale' => $itemData['quantite_totale'] ?? null,
                ]);
                $item->medicament()->associate($medicament);
                $item->calculerMontants();
                $item->save();

                $idsToKeep[] = $item->id;
                $totalProduits += Money::multiplyByDecimalQuantity(
                    $prixVenteUnitaire,
                    $doseUtilisee,
                    $settings->currency_decimal_places
                );
            }

            foreach ($itemsExistants as $itemId => $item) {
                if (!in_array($itemId, $idsToKeep, true)) {
                    $item->delete();
                }
            }

            $prixConsultation = Money::toMinorUnits(
                $validated['prix'] ?? 0,
                $settings->currency_decimal_places
            );
            $ordonnance->total_ordonnance = Money::fromMinorUnits(
                $totalProduits + $prixConsultation,
                $settings->currency_decimal_places
            );
            $ordonnance->save();
        });

        return redirect()->route('ordonnances.show', $ordonnance)->with('success', 'Ordonnance mise a jour avec succes.');
    }

    public function destroy(Ordonnance $ordonnance): RedirectResponse
    {
        DB::transaction(function () use ($ordonnance) {
            $ordonnance->delete();
        });

        return redirect()->route('ordonnances.index')->with('success', 'Ordonnance supprimee.');
    }

    public function downloadPdf(Ordonnance $ordonnance)
    {
        $ordonnance->load(['patient.client', 'veterinaire', 'items.medicament']);

        $document = app(DocumentPresenter::class)->prescription($ordonnance, ClinicDocumentSetting::current());
        $pdf = app(PdfRenderer::class)->render($document);
        $filename = $this->filename($ordonnance);

        return $pdf->download($filename);
    }

    public function downloadPdfShared(Ordonnance $ordonnance)
    {
        $ordonnance->load(['patient.client', 'veterinaire', 'items.medicament']);

        $document = app(DocumentPresenter::class)->prescription($ordonnance, ClinicDocumentSetting::current());
        $pdf = app(PdfRenderer::class)->render($document);
        $filename = $this->filename($ordonnance);

        return $pdf->stream($filename);
    }

    public function sendEmailPdf(Ordonnance $ordonnance): RedirectResponse
    {
        $ordonnance->load(['patient.client', 'veterinaire', 'items.medicament']);

        $client = $ordonnance->patient->client;
        $email = trim((string) ($client->email ?? ''));

        if ($email === '') {
            return back()->withErrors(['email' => 'Aucun email renseigne pour ce client.']);
        }

        $document = app(DocumentPresenter::class)->prescription($ordonnance, ClinicDocumentSetting::current());
        $pdf = app(PdfRenderer::class)->render($document);
        $pdfContent = $pdf->output();
        $filename = $this->filename($ordonnance);

        $message = "Bonjour {$client->nom_complet},\n\n" .
            "Veuillez trouver en piece jointe votre ordonnance numero {$document['display_number']}.\n" .
            "Montant total : " . $document['total'] . ".\n\n" .
            "Merci pour votre confiance.";
        $displayNumber = $document['display_number'];

        try {
            Mail::raw($message, function ($mail) use ($email, $displayNumber, $pdfContent, $filename) {
                $mail->to($email)
                    ->subject('Ordonnance ' . $displayNumber)
                    ->attachData($pdfContent, $filename, ['mime' => 'application/pdf']);
            });
        } catch (Throwable $e) {
            return back()->withErrors(['email' => "Erreur lors de l'envoi de l'email : " . $e->getMessage()]);
        }

        return back()->with('success', 'Ordonnance envoyee par email avec le PDF en piece jointe.');
    }

    private function filename(Ordonnance $ordonnance): string
    {
        $patientName = Str::slug($ordonnance->patient?->nom ?? '');

        return 'Ordonnance-ORD-' . str_pad((string) $ordonnance->id, 6, '0', STR_PAD_LEFT)
            . ($patientName !== '' ? '-' . $patientName : '')
            . '.pdf';
    }
}
