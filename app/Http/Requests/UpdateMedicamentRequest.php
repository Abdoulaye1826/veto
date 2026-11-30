<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMedicamentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nom' => ['required', 'string', 'max:255'],
            'categorie' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'stock' => ['required', 'integer', 'min:0'],
            'stock_alerte' => ['required', 'integer', 'min:0'],
            'date_expiration' => ['nullable', 'date'],
            'prix_unitaire' => ['required', 'integer', 'min:0'],
            'firme_id' => ['nullable', 'exists:firmes,id'],
            'prix_acquisition' => ['nullable', 'numeric', 'min:0'],
        ];
    }
}
