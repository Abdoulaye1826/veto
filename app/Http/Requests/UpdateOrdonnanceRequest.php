<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\Role;

class UpdateOrdonnanceRequest extends FormRequest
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
            'medications_existing' => ['nullable', 'array'],
            'medications_existing.*.medicament_id' => ['nullable', 'exists:medicaments,id'],
            'medications_existing.*.dose_utilisee' => ['nullable', 'numeric', 'gt:0'],
            'medications_existing.*.prix_vente_unitaire' => ['nullable', 'integer', 'min:1'],
            'medications_existing.*.instructions' => ['nullable', 'string'],
            'medications_existing.*.voie_administration' => ['nullable', 'string', 'max:120'],
            'medications_existing.*.frequence' => ['nullable', 'string', 'max:255'],
            'medications_existing.*.duree_traitement' => ['nullable', 'string', 'max:120'],
            'medications_existing.*.delai_attente' => ['nullable', 'string', 'max:255'],
            'medications_existing.*.quantite_totale' => ['nullable', 'numeric', 'gt:0'],
            'medications_new' => ['nullable', 'array'],
            'medications_new.*.medicament_id' => ['nullable', 'exists:medicaments,id'],
            'medications_new.*.dose_utilisee' => ['nullable', 'numeric', 'gt:0'],
            'medications_new.*.prix_vente_unitaire' => ['nullable', 'integer', 'min:1'],
            'medications_new.*.instructions' => ['nullable', 'string'],
            'medications_new.*.voie_administration' => ['nullable', 'string', 'max:120'],
            'medications_new.*.frequence' => ['nullable', 'string', 'max:255'],
            'medications_new.*.duree_traitement' => ['nullable', 'string', 'max:120'],
            'medications_new.*.delai_attente' => ['nullable', 'string', 'max:255'],
            'medications_new.*.quantite_totale' => ['nullable', 'numeric', 'gt:0'],
        ];
    }
}
