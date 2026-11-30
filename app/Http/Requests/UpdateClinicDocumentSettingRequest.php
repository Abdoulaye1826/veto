<?php

namespace App\Http\Requests;

use App\Models\Facture;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateClinicDocumentSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isSuperAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'clinic_name' => ['required', 'string', 'max:255'],
            'legal_name' => ['nullable', 'string', 'max:255'],
            'specialty' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:2000'],
            'city' => ['nullable', 'string', 'max:100'],
            'region' => ['nullable', 'string', 'max:100'],
            'phone_primary' => ['nullable', 'string', 'max:30'],
            'phone_secondary' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'ninea' => ['nullable', 'string', 'max:100'],
            'rccm' => ['nullable', 'string', 'max:100'],
            'accepted_payment_modes' => ['nullable', 'array'],
            'accepted_payment_modes.*' => ['string', Rule::in(array_keys(Facture::modesPaiement()))],
            'mobile_money_number' => ['nullable', 'string', 'max:30'],
            'currency_code' => ['required', 'string', 'size:3'],
            'currency_label' => ['required', 'string', 'max:10'],
            'currency_decimal_places' => ['required', 'integer', 'between:0,3'],
            'tax_enabled' => ['required', 'boolean'],
            'tax_rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'vat_exemption_note' => ['nullable', 'string', 'max:255'],
            'country_calling_code' => ['required', 'regex:/^[0-9]{1,5}$/'],
            'timezone' => ['required', 'timezone'],
            'invoice_due_days' => ['nullable', 'integer', 'min:0', 'max:3650'],
            'prescription_show_price' => ['required', 'boolean'],
            'prescription_validity_days' => ['required', 'integer', 'min:1', 'max:3650'],
            'payment_terms' => ['nullable', 'string', 'max:2000'],
            'footer_mentions' => ['nullable', 'string', 'max:2000'],
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg', 'max:5120'],
            'signature' => ['nullable', 'image', 'mimes:png,jpg,jpeg', 'max:5120'],
            'stamp' => ['nullable', 'image', 'mimes:png,jpg,jpeg', 'max:5120'],
        ];
    }
}
