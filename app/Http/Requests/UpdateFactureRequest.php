<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFactureRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'mode_paiement' => ['required', 'in:cash,mobile_money,carte,virement,wave,orange_money,free'],
            'statut' => ['required', 'in:payee,non_payee,partielle'],
            'montant_verse' => ['nullable', 'required_if:statut,partielle', 'numeric', 'min:0'],
            'items' => ['nullable', 'array'],
            'items.*.type' => ['required', 'in:medicament,prescription'],
            'items.*.medicament_id' => ['nullable', 'exists:medicaments,id'],
            'items.*.name' => ['required', 'string', 'max:255'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.price' => ['required', 'numeric', 'min:0'],
            'items.*.notes' => ['nullable', 'string', 'max:5000'],
        ];
    }
}
