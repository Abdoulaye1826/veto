<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicDocumentSetting extends Model
{
    protected $table = 'clinic_document_settings';

    protected $fillable = [
        'clinic_name',
        'legal_name',
        'specialty',
        'address',
        'city',
        'region',
        'phone_primary',
        'phone_secondary',
        'email',
        'logo_path',
        'ninea',
        'rccm',
        'accepted_payment_modes',
        'mobile_money_number',
        'currency_code',
        'currency_label',
        'currency_decimal_places',
        'tax_enabled',
        'tax_rate',
        'vat_exemption_note',
        'country_calling_code',
        'timezone',
        'invoice_due_days',
        'prescription_show_price',
        'prescription_validity_days',
        'payment_terms',
        'footer_mentions',
        'signature_path',
        'stamp_path',
    ];

    protected function casts(): array
    {
        return [
            'accepted_payment_modes' => 'array',
            'currency_decimal_places' => 'integer',
            'tax_enabled' => 'boolean',
            'tax_rate' => 'decimal:2',
            'invoice_due_days' => 'integer',
            'prescription_show_price' => 'boolean',
            'prescription_validity_days' => 'integer',
        ];
    }

    public static function current(): self
    {
        return static::query()->firstOrCreate(
            ['id' => 1],
            [
                'clinic_name' => 'LE PASTORAL-VET',
                'legal_name' => 'LE PASTORAL-VET',
                'specialty' => 'Cabinet de soins vétérinaires',
                'phone_primary' => '77 465 66 29',
                'phone_secondary' => '70 582 58 60',
                'email' => 'bmbaye2603@gmail.com',
                'logo_path' => 'images/logo/logo-veto-512.png',
                'accepted_payment_modes' => [
                    'cash',
                    'mobile_money',
                    'carte',
                    'virement',
                    'wave',
                    'orange_money',
                    'free',
                ],
                'currency_code' => 'XOF',
                'currency_label' => 'FCFA',
                'currency_decimal_places' => 0,
                'tax_enabled' => false,
                'tax_rate' => 18,
                'vat_exemption_note' => 'TVA non applicable',
                'country_calling_code' => '221',
                'timezone' => 'Africa/Dakar',
                'prescription_show_price' => true,
                'prescription_validity_days' => 90,
            ]
        );
    }

    public function snapshot(): array
    {
        return $this->only([
            'clinic_name',
            'legal_name',
            'specialty',
            'address',
            'city',
            'region',
            'phone_primary',
            'phone_secondary',
            'email',
            'logo_path',
            'ninea',
            'rccm',
            'accepted_payment_modes',
            'mobile_money_number',
            'currency_code',
            'currency_label',
            'currency_decimal_places',
            'tax_enabled',
            'tax_rate',
            'vat_exemption_note',
            'country_calling_code',
            'timezone',
            'invoice_due_days',
            'prescription_show_price',
            'prescription_validity_days',
            'payment_terms',
            'footer_mentions',
            'signature_path',
            'stamp_path',
        ]);
    }
}
