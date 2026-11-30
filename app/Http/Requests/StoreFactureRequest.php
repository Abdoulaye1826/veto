<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFactureRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'consultation_id' => ['required', 'exists:consultations,id'],
            'mode_paiement' => ['required', 'in:cash,mobile_money,carte,virement,wave,orange_money,free'],
            'statut' => ['required', 'in:payee,non_payee,partielle'],
            'montant_verse' => ['nullable', 'required_if:statut,partielle', 'numeric', 'min:0'],
        ];
    }
}
