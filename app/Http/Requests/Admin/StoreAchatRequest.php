<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreAchatRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'date_achat' => ['required', 'date', 'before_or_equal:today'],
            'fournisseur' => ['nullable', 'string', 'max:150'],
            'libelle' => ['required', 'string', 'max:200'],
            'categorie' => ['nullable', 'string', 'max:100'],
            'montant_ttc' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'taux_tva' => ['required', 'numeric', 'min:0', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'date_achat.required' => 'La date est obligatoire.',
            'date_achat.before_or_equal' => 'La date ne peut pas être dans le futur.',
            'libelle.required' => 'Le libellé est obligatoire.',
            'montant_ttc.required' => 'Le montant TTC est obligatoire.',
            'montant_ttc.numeric' => 'Le montant doit être un nombre.',
            'montant_ttc.min' => 'Le montant ne peut pas être négatif.',
            'taux_tva.required' => 'Le taux de TVA est obligatoire.',
            'taux_tva.min' => 'Le taux ne peut pas être négatif.',
            'taux_tva.max' => 'Le taux ne peut pas dépasser 100%.',
        ];
    }
}