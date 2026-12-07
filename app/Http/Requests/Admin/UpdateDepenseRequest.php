<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDepenseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'libelle' => ['required', 'string', 'max:200'],
            'categorie' => ['nullable', 'string', 'max:100'],
            'montant' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'taux_tva' => ['required', 'numeric', 'min:0', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'libelle.required' => 'Le libellé est obligatoire.',
            'montant.required' => 'Le montant est obligatoire.',
            'montant.numeric' => 'Le montant doit être un nombre.',
            'montant.min' => 'Le montant ne peut pas être négatif.',
            'taux_tva.required' => 'Le taux de TVA est obligatoire.',
        ];
    }
}