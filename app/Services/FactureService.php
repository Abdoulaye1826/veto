<?php

namespace App\Services;

use App\Models\Consultation;
use App\Models\ClinicDocumentSetting;
use App\Models\Facture;
use App\Support\Documents\Money;
use Illuminate\Support\Facades\DB;

class FactureService
{
    public function createFromConsultation(Consultation $consultation, array $data): Facture
    {
        return DB::transaction(function () use ($consultation, $data) {
            $settings = ClinicDocumentSetting::current();
            $amount = Money::toMinorUnits($consultation->montant, $settings->currency_decimal_places);
            $taxEnabled = $settings->tax_enabled;
            $taxRate = $taxEnabled ? $settings->tax_rate : 0;
            $total = $amount + ($taxEnabled ? Money::percentage($amount, $taxRate) : 0);
            $status = $data['statut'] ?? 'non_payee';
            $amountPaid = match ($status) {
                'payee' => $total,
                'partielle' => Money::toMinorUnits($data['montant_verse'] ?? 0, $settings->currency_decimal_places),
                default => 0,
            };
            if ($status === 'partielle') {
                $status = $amountPaid >= $total ? 'payee' : ($amountPaid > 0 ? 'partielle' : 'non_payee');
            }

            return Facture::create([
                'numero' => $this->genererNumero(),
                'consultation_id' => $consultation->id,
                'montant_total' => $consultation->montant,
                'mode_paiement' => $data['mode_paiement'] ?? 'cash',
                'statut' => $status,
                'montant_verse' => Money::fromMinorUnits($amountPaid, $settings->currency_decimal_places),
                'date_paiement' => $status === 'payee' || $status === 'partielle' ? now() : null,
                'tax_enabled' => $taxEnabled,
                'tax_rate' => $taxRate,
                'currency_code' => $settings->currency_code,
                'currency_label' => $settings->currency_label,
                'currency_decimal_places' => $settings->currency_decimal_places,
                'document_snapshot' => $settings->snapshot(),
            ]);
        });
    }

    public function genererNumero(): string
    {
        $year = (int) now()->format('Y');

        return DB::transaction(function () use ($year) {
            $lastExisting = Facture::whereYear('created_at', $year)
                ->orderByDesc('id')
                ->value('numero');
            $existingSequence = $lastExisting && preg_match('/(\d{5})$/', $lastExisting, $match)
                ? (int) $match[1]
                : 0;

            DB::table('document_number_sequences')->insertOrIgnore([
                'year' => $year,
                'last_sequence' => $existingSequence,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $sequence = DB::table('document_number_sequences')
                ->where('year', $year)
                ->lockForUpdate()
                ->first();

            $next = max((int) $sequence->last_sequence, $existingSequence) + 1;
            DB::table('document_number_sequences')->where('id', $sequence->id)->update([
                'last_sequence' => $next,
                'updated_at' => now(),
            ]);

            return 'FAC-' . $year . '-' . str_pad((string) $next, 5, '0', STR_PAD_LEFT);
        });
    }

    public function marquerPayee(Facture $facture, ?string $modePaiement = null): void
    {
        $facture->loadMissing(['consultation', 'items']);
        $settings = $this->settingsFor($facture);
        $totalMinor = $this->totalMinor($facture, $settings);

        $facture->update([
            'statut' => 'payee',
            'montant_verse' => Money::fromMinorUnits($totalMinor, $settings->currency_decimal_places),
            'date_paiement' => now(),
            'mode_paiement' => $modePaiement ?? $facture->mode_paiement,
        ]);
    }

    public function enregistrerPaiement(Facture $facture, string $montant, string $modePaiement): void
    {
        $facture->loadMissing(['consultation', 'items']);
        $settings = $this->settingsFor($facture);
        $amountPaid = Money::toMinorUnits($facture->montant_verse, $settings->currency_decimal_places)
            + Money::toMinorUnits($montant, $settings->currency_decimal_places);
        $total = $this->totalMinor($facture, $settings);

        $facture->update([
            'montant_verse' => Money::fromMinorUnits($amountPaid, $settings->currency_decimal_places),
            'statut' => $amountPaid >= $total ? 'payee' : 'partielle',
            'date_paiement' => now(),
            'mode_paiement' => $modePaiement,
        ]);
    }

    public function synchroniserPaiement(Facture $facture): void
    {
        $facture->loadMissing(['consultation', 'items']);
        $settings = $this->settingsFor($facture);
        $amountPaid = Money::toMinorUnits($facture->montant_verse, $settings->currency_decimal_places);
        $total = $this->totalMinor($facture, $settings);
        $status = $amountPaid >= $total
            ? 'payee'
            : ($amountPaid > 0 ? 'partielle' : 'non_payee');

        $facture->update([
            'statut' => $status,
            'date_paiement' => $amountPaid > 0 ? ($facture->date_paiement ?? now()) : null,
        ]);
    }

    public function totalMinor(Facture $facture, ClinicDocumentSetting $settings): int
    {
        $decimalPlaces = $settings->currency_decimal_places;
        $subtotal = Money::toMinorUnits($facture->consultation->montant, $decimalPlaces);
        foreach ($facture->items as $item) {
            $subtotal += Money::toMinorUnits($item->montant_total, $decimalPlaces);
        }

        return $subtotal + ($facture->tax_enabled ? Money::percentage($subtotal, $facture->tax_rate) : 0);
    }

    private function settingsFor(Facture $facture): ClinicDocumentSetting
    {
        $settings = clone ClinicDocumentSetting::current();
        if ($facture->document_snapshot) {
            $settings->forceFill($facture->document_snapshot);
        }
        if ($facture->currency_code !== null) {
            $settings->currency_code = $facture->currency_code;
            $settings->currency_label = $facture->currency_label;
            $settings->currency_decimal_places = $facture->currency_decimal_places;
        }

        return $settings;
    }
}
