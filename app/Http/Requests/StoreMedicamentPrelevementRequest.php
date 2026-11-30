<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMedicamentPrelevementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'medicament_id' => ['required', 'exists:medicaments,id'],
            'type_medicament' => ['required', 'in:comprime,liquide,sachet'],
            'motif' => ['nullable', 'string', 'max:255'],
        ];
    }
}
