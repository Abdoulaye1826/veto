<?php

namespace App\Support\Documents;

use App\Models\ClinicDocumentSetting;
use App\Models\Facture;
use App\Models\Ordonnance;
use Carbon\CarbonInterface;

final class DocumentPresenter
{
    public function invoice(Facture $facture, ClinicDocumentSetting $settings): array
    {
        $settings = $this->documentSettings($settings, $facture->document_snapshot, [
            'currency_code' => $facture->currency_code,
            'currency_label' => $facture->currency_label,
            'currency_decimal_places' => $facture->currency_decimal_places,
        ]);
        $consultation = $facture->consultation;
        $patient = $consultation->patient;
        $client = $patient->client;
        $decimalPlaces = $settings->currency_decimal_places;
        $consultationAmount = Money::toMinorUnits($consultation->montant, $decimalPlaces);
        $itemsAmount = 0;
        $rows = [[
            'name' => 'Consultation – ' . DocumentLabels::consultationType($consultation->type_consultation),
            'note' => 'Date : ' . $this->date($consultation->date_consultation, $settings),
            'quantity' => '1',
            'unit_price' => Money::formatMinor($consultationAmount, $settings),
            'amount' => Money::formatMinor($consultationAmount, $settings),
        ]];

        foreach ($facture->items as $item) {
            $lineAmount = Money::toMinorUnits($item->montant_total, $decimalPlaces);
            $itemsAmount += $lineAmount;
            $rows[] = [
                'name' => $item->nom,
                'note' => $item->notes,
                'quantity' => (string) $item->quantite,
                'unit_price' => Money::format($item->prix_unitaire, $settings),
                'amount' => Money::formatMinor($lineAmount, $settings),
            ];
        }

        $subtotal = $consultationAmount + $itemsAmount;
        $taxEnabled = $facture->tax_enabled;
        $taxRate = $facture->tax_rate;
        $tax = $taxEnabled ? Money::percentage($subtotal, $taxRate) : 0;
        $total = $subtotal + $tax;
        $amountPaid = Money::toMinorUnits($facture->montant_verse, $decimalPlaces);
        if ($facture->statut === 'payee' && $amountPaid === 0) {
            $amountPaid = $total;
        }
        $remaining = max(0, $total - $amountPaid);
        $overpayment = max(0, $amountPaid - $total);
        $prescriber = $this->veterinarian($consultation->veterinaire);

        $dueDate = $settings->invoice_due_days !== null
            ? $facture->created_at->copy()->addDays($settings->invoice_due_days)
            : null;

        return [
            'type' => 'invoice',
            'title' => 'FACTURE',
            'number' => $facture->numero,
            'display_number' => $facture->numero,
            'date' => $this->date($facture->created_at, $settings),
            'due_date' => $dueDate ? $this->date($dueDate, $settings) : null,
            'status' => DocumentLabels::invoiceStatus($facture->statut),
            'clinic' => $this->clinic($settings),
            'logo' => DocumentAssets::dataUri($settings->logo_path, 'images/elevage-service/elevage-services-512.png'),
            'client' => [
                'name' => $this->requiredText($client->nom_complet),
                'phone' => $client->telephone,
                'address' => $client->adresse,
                'city' => $client->ville,
            ],
            'patient' => [
                'name' => $this->requiredText($patient->nom),
                'species' => $this->requiredText($patient->espece),
                'breed' => $patient->race,
                'sex' => $this->sex($patient->sexe),
                'age' => AgeFormatter::format($patient->date_naissance),
                'weight' => $patient->poids ? $patient->poids . ' kg' : null,
                'identification' => $patient->numero_identification,
            ],
            'consultation' => [
                'type' => DocumentLabels::consultationType($consultation->type_consultation),
                'date' => $this->date($consultation->date_consultation, $settings),
            ],
            'veterinarian' => $prescriber,
            'rows' => $rows,
            'subtotal_consultation' => Money::formatMinor($consultationAmount, $settings),
            'subtotal_items' => Money::formatMinor($itemsAmount, $settings),
            'subtotal' => Money::formatMinor($subtotal, $settings),
            'tax_enabled' => $taxEnabled,
            'tax_rate' => $taxRate,
            'tax_amount' => Money::formatMinor($tax, $settings),
            'total' => Money::formatMinor($total, $settings),
            'amount_paid' => Money::formatMinor($amountPaid, $settings),
            'remaining' => Money::formatMinor($remaining, $settings),
            'overpayment' => $overpayment > 0 ? Money::formatMinor($overpayment, $settings) : null,
            'payment_mode' => DocumentLabels::paymentMode($facture->mode_paiement),
            'payment_date' => $facture->date_paiement
                ? $this->date($facture->date_paiement, $settings, 'd/m/Y H:i')
                : null,
            'payment_terms' => $settings->payment_terms,
            'accepted_payment_modes' => $this->acceptedPaymentModes($settings),
            'mobile_money_number' => $settings->mobile_money_number,
            'needs_payment' => $remaining > 0,
            'has_items' => $facture->items->isNotEmpty(),
        ];
    }

    public function prescription(Ordonnance $ordonnance, ClinicDocumentSetting $settings): array
    {
        $settings = $this->documentSettings($settings, $ordonnance->document_snapshot, [
            'currency_code' => $ordonnance->currency_code,
            'currency_label' => $ordonnance->currency_label,
            'currency_decimal_places' => $ordonnance->currency_decimal_places,
        ]);
        $patient = $ordonnance->patient;
        $client = $patient->client;
        $veterinarian = $this->veterinarian($ordonnance->veterinaire);
        $medications = [];

        foreach ($ordonnance->items as $item) {
            $unit = $item->medicament?->unite_mesure ?: 'unité';
            $dose = $item->dose_utilisee !== null
                ? trim($this->formatQuantity((string) $item->dose_utilisee) . ' ' . $unit)
                : null;

            $medications[] = [
                'name' => $this->requiredText($item->medicament?->nom),
                'form' => null,
                'dose' => $dose,
                'route' => $item->voie_administration,
                'frequency' => $item->frequence,
                'duration' => $item->duree_traitement,
                'instructions' => $item->instructions,
                'waiting_period' => $item->delai_attente,
                'quantity' => $item->quantite_totale !== null
                    ? trim($this->formatQuantity((string) $item->quantite_totale) . ' ' . $unit)
                    : null,
            ];
        }

        $validityDate = $ordonnance->date_ordonnance->copy()
            ->addDays($settings->prescription_validity_days);
        $signaturePath = $ordonnance->veterinaire?->signature_path ?: $settings->signature_path;
        $stampPath = $ordonnance->veterinaire?->cachet_path ?: $settings->stamp_path;

        $displayNumber = 'ORD-' . str_pad((string) $ordonnance->id, 6, '0', STR_PAD_LEFT);

        return [
            'type' => 'prescription',
            'title' => 'ORDONNANCE',
            'number' => $displayNumber,
            'display_number' => $displayNumber,
            'date' => $this->date($ordonnance->date_ordonnance, $settings),
            'valid_until' => $this->date($validityDate, $settings),
            'clinic' => $this->clinic($settings),
            'logo' => DocumentAssets::dataUri($settings->logo_path, 'images/elevage-service/elevage-services-512.png'),
            'client' => [
                'name' => $this->requiredText($client->nom_complet),
                'phone' => $client->telephone,
                'address' => $client->adresse,
                'city' => $client->ville,
            ],
            'patient' => [
                'name' => $this->requiredText($patient->nom),
                'species' => $this->requiredText($patient->espece),
                'breed' => $patient->race,
                'sex' => $this->sex($patient->sexe),
                'age' => AgeFormatter::format($patient->date_naissance),
                'weight' => $patient->poids ? $patient->poids . ' kg' : null,
                'identification' => $patient->numero_identification,
            ],
            'veterinarian' => $veterinarian,
            'medications' => $medications,
            'offsite_medications' => $this->nonEmptyLines($ordonnance->medicaments_hors_stock),
            'observations' => $ordonnance->observations,
            'show_price' => $settings->prescription_show_price,
            'total' => Money::format($ordonnance->total_ordonnance ?? $ordonnance->prix ?? 0, $settings),
            'signature' => $signaturePath
                ? DocumentAssets::dataUri($signaturePath, $signaturePath)
                : null,
            'stamp' => $stampPath
                ? DocumentAssets::dataUri($stampPath, $stampPath)
                : null,
        ];
    }

    public function whatsappMessage(
        string $type,
        string $clientName,
        string $number,
        string $date,
        string $clinicName,
        string $url,
        ?string $invoiceTotal = null
    ): string {
        if ($type === 'invoice') {
            return "Bonjour {$clientName}, voici votre facture {$number} du {$date}, d'un montant de {$invoiceTotal} émise par {$clinicName}. Vous pouvez la télécharger ici : {$url} (lien valable 7 jours). Merci de votre confiance.";
        }

        return "Bonjour {$clientName}, voici votre ordonnance {$number} du {$date}, émise par {$clinicName}. Vous pouvez la télécharger ici : {$url} (lien valable 7 jours). Merci de votre confiance.";
    }

    private function clinic(ClinicDocumentSetting $settings): array
    {
        return [
            'name' => $settings->clinic_name,
            'legal_name' => $settings->legal_name ?: $settings->clinic_name,
            'specialty' => $settings->specialty,
            'address' => $settings->address,
            'city' => $settings->city,
            'region' => $settings->region,
            'phone_primary' => $settings->phone_primary,
            'phone_secondary' => $settings->phone_secondary,
            'email' => $settings->email,
            'header_lines' => array_values(array_filter([
                implode(', ', array_filter([$settings->address, $settings->city, $settings->region])),
                implode(' / ', array_filter([$settings->phone_primary, $settings->phone_secondary])),
                $settings->email,
            ])),
            'ninea' => $settings->ninea,
            'rccm' => $settings->rccm,
            'footer_mentions' => $settings->footer_mentions,
            'vat_note' => $settings->vat_exemption_note,
            'mobile_money_number' => $settings->mobile_money_number,
        ];
    }

    private function veterinarian(mixed $veterinarian): array
    {
        if (!$veterinarian) {
            return ['name' => 'Non renseigné', 'is_missing' => true, 'order_number' => null, 'phone' => null, 'email' => null];
        }

        $name = preg_replace('/^Dr\.?\s*/i', '', trim((string) $veterinarian->name));
        $name = $name !== '' ? 'Dr ' . $name : null;

        return [
            'name' => $name ?: 'Non renseigné',
            'is_missing' => $name === null || $name === '',
            'order_number' => $veterinarian->numero_ordre,
            'phone' => $veterinarian->telephone,
            'email' => $veterinarian->email,
        ];
    }

    private function acceptedPaymentModes(ClinicDocumentSetting $settings): array
    {
        $modes = $settings->accepted_payment_modes ?? [];

        return array_map(
            static fn (string $mode): string => DocumentLabels::paymentMode($mode),
            $modes
        );
    }

    private function sex(?string $sex): ?string
    {
        return match ($sex) {
            'M' => 'Mâle',
            'F' => 'Femelle',
            default => null,
        };
    }

    private function date(?CarbonInterface $date, ClinicDocumentSetting $settings, string $format = 'd/m/Y'): ?string
    {
        return $date?->copy()->setTimezone($settings->timezone)->format($format);
    }

    private function nonEmptyLines(?string $text): array
    {
        return array_values(array_filter(
            array_map('trim', preg_split('/\R/u', $text ?? '') ?: []),
            static fn (string $line): bool => $line !== ''
        ));
    }

    private function formatQuantity(string $value): string
    {
        $formatted = rtrim(rtrim($value, '0'), '.');

        return str_replace('.', ',', $formatted === '' ? '0' : $formatted);
    }

    private function requiredText(mixed $value): string
    {
        $text = trim((string) $value);

        return $text === '' ? 'Non renseigné' : $text;
    }

    private function documentSettings(
        ClinicDocumentSetting $settings,
        ?array $snapshot,
        array $currencySnapshot
    ): ClinicDocumentSetting {
        $documentSettings = clone $settings;
        if ($snapshot) {
            $documentSettings->forceFill($snapshot);
        }

        foreach ($currencySnapshot as $key => $value) {
            if ($value !== null) {
                $documentSettings->setAttribute($key, $value);
            }
        }

        return $documentSettings;
    }
}
