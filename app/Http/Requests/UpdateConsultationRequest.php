<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateConsultationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'date_consultation' => ['required', 'date'],
            'type_consultation' => ['required', 'string', 'max:255'],
            'symptomes' => ['nullable', 'string'],
            'diagnostic' => ['nullable', 'string'],
            'traitement' => ['nullable', 'string'],
            'montant' => ['required', 'numeric', 'min:0'],
            'patient_id' => ['required', 'exists:patients,id'],
            'veterinaire_id' => ['required', 'exists:users,id'],
            'temperature' => ['nullable', 'numeric', 'min:20', 'max:45'],
            'frequence_cardiaque' => ['nullable', 'integer', 'min:20', 'max:200'],
        ];
    }
}
