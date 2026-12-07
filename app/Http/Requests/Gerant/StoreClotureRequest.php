<?php

namespace App\Http\Requests\Gerant;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreClotureRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isGerant() && $this->user()->chariot_id !== null;
    }

    public function rules(): array
    {
        return [
            'date_cloture' => [
                'required', 'date', 'before_or_equal:today',
                // Unique par chariot (le gérant ne peut déclarer qu'une fois par date)
                Rule::unique('clotures_journalieres', 'date_cloture')
                    ->where('chariot_id', $this->user()->chariot_id),
            ],
            // 'montant_caisse' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'montant_compte' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'commentaire' => ['nullable', 'string', 'max:1000'],

            // Dépenses optionnelles (tableau)
            'depenses' => ['nullable', 'array'],
            'depenses.*.libelle' => ['required_with:depenses.*.montant', 'string', 'max:150'],
            'depenses.*.montant' => ['required_with:depenses.*.libelle', 'numeric', 'min:0', 'max:9999999.99'],
        ];
    }

    public function messages(): array
    {
        return [
            'date_cloture.required' => 'La date est obligatoire.',
            'date_cloture.before_or_equal' => 'La date ne peut pas être dans le futur.',
            'date_cloture.unique' => 'Une clôture existe déjà pour cette date.',
            'montant_compte.required' => 'Le montant compté est obligatoire.',
            'montant_compte.numeric' => 'Le montant doit être un nombre.',
            'montant_compte.min' => 'Le montant ne peut pas être négatif.',
            'depenses.*.libelle.required_with' => 'Le libellé de la dépense est obligatoire.',
            'depenses.*.montant.required_with' => 'Le montant de la dépense est obligatoire.',
        ];
    }

    protected function prepareForValidation(): void
    {
        // Nettoie les lignes de dépenses vides (libellé ET montant vides)
        if ($this->has('depenses') && is_array($this->input('depenses'))) {
            $depenses = array_filter($this->input('depenses'), function ($d) {
                return !empty($d['libelle']) || (isset($d['montant']) && $d['montant'] !== '');
            });
            $this->merge(['depenses' => array_values($depenses)]);
        }
    }
}