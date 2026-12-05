<?php

namespace App\Http\Requests\Gerant;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateClotureRequest extends FormRequest
{
    public function authorize(): bool
    {
        $cloture = $this->route('cloture');

        // Le gérant ne peut modifier que les clôtures de SON chariot
        // ET uniquement si en_attente ou rejetee
        return $this->user()->isGerant()
            && $cloture->chariot_id === $this->user()->chariot_id
            && in_array($cloture->statut, ['en_attente', 'rejetee'], true);
    }

    public function rules(): array
    {
        $cloture = $this->route('cloture');

        return [
            'date_cloture' => [
                'required', 'date', 'before_or_equal:today',
                Rule::unique('clotures_journalieres', 'date_cloture')
                    ->where('chariot_id', $this->user()->chariot_id)
                    ->ignore($cloture->id),
            ],
            'montant_caisse' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'commentaire' => ['nullable', 'string', 'max:1000'],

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
            'montant_caisse.required' => 'Le montant en caisse est obligatoire.',
            'montant_caisse.numeric' => 'Le montant doit être un nombre.',
            'montant_caisse.min' => 'Le montant ne peut pas être négatif.',
            'depenses.*.libelle.required_with' => 'Le libellé de la dépense est obligatoire.',
            'depenses.*.montant.required_with' => 'Le montant de la dépense est obligatoire.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('depenses') && is_array($this->input('depenses'))) {
            $depenses = array_filter($this->input('depenses'), function ($d) {
                return !empty($d['libelle']) || (isset($d['montant']) && $d['montant'] !== '');
            });
            $this->merge(['depenses' => array_values($depenses)]);
        }
    }
}