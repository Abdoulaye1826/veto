<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePatientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nom' => ['required', 'string', 'max:100'],
            'espece' => ['required', 'string', 'max:50'],
            'race' => ['nullable', 'string', 'max:100'],
            'sexe' => ['nullable', 'in:M,F'],
            'date_naissance' => ['nullable', 'date'],
            'client_id' => ['required', 'exists:clients,id'],
            'notes' => ['nullable', 'string'],
            'poids' => ['nullable', 'numeric', 'gt:0', 'max:999999'],
            'numero_identification' => ['nullable', 'string', 'max:100'],
        ];
    }
}
