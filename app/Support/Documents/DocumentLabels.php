<?php

namespace App\Support\Documents;

use Illuminate\Support\Str;

final class DocumentLabels
{
    private const PAYMENT_MODES = [
        'cash' => 'Espèces',
        'mobile_money' => 'Mobile Money',
        'carte' => 'Carte bancaire',
        'virement' => 'Virement bancaire',
        'wave' => 'Wave',
        'orange_money' => 'Orange Money',
        'free' => 'Free Money',
        'cheque' => 'Chèque',
    ];

    public static function paymentMode(?string $value): string
    {
        return self::label($value, self::PAYMENT_MODES);
    }

    public static function invoiceStatus(?string $value): string
    {
        $labels = [
            'payee' => 'PAYÉE',
            'partielle' => 'PARTIELLEMENT PAYÉE',
            'non_payee' => 'NON PAYÉE',
        ];

        return mb_strtoupper(self::label($value, $labels), 'UTF-8');
    }

    public static function consultationType(?string $value): string
    {
        $labels = [
            'vaccination' => 'Vaccination',
            'urgence' => 'Urgence',
            'controle' => 'Contrôle',
            'chirurgie' => 'Chirurgie',
            'dentisterie' => 'Dentisterie',
            'dermatologie' => 'Dermatologie',
            'autre' => 'Autre',
        ];

        return self::label($value, $labels);
    }

    private static function label(?string $value, array $labels): string
    {
        if ($value === null || trim($value) === '') {
            return 'Non renseigné';
        }

        return $labels[$value] ?? Str::headline($value);
    }
}
