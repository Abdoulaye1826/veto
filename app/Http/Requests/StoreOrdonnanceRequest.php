<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\Role;

class StoreOrdonnanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'patient_id' => ['required', 'exists:patients,id'],
            'veterinaire_id' => [
                'required',
                Rule::exists('users', 'id')->where('role_id', Role::where('slug', Role::VETERINAIRE)->value('id')),
            ],
            'date_ordonnance' => ['required', 'date'],
            'observations' => ['nullable', 'string'],
            'medicaments_hors_stock' => ['nullable', 'string', 'max:10000'],
            'prix' => ['nullable', 'numeric', 'min:0'],
            'medications' => ['nullable', 'array'],
            'medications.*.medicament_id' => ['nullable', 'exists:medicaments,id'],
            'medications.*.dose_utilisee' => ['nullable', 'numeric', 'gt:0'],
            'medications.*.prix_vente_unitaire' => ['nullable', 'integer', 'min:1'],
            'medications.*.instructions' => ['nullable', 'string'],
            'medications.*.voie_administration' => ['nullable', 'string', 'max:120'],
            'medications.*.frequence' => ['nullable', 'string', 'max:255'],
            'medications.*.duree_traitement' => ['nullable', 'string', 'max:120'],
            'medications.*.delai_attente' => ['nullable', 'string', 'max:255'],
            'medications.*.quantite_totale' => ['nullable', 'numeric', 'gt:0'],
        ];
    }
}
