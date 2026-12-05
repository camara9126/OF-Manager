<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateChariotRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
   public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        $chariot = $this->route('chariot');

        return [
            'nom' => [
                'required', 'string', 'max:100',
                Rule::unique('chariots', 'nom')->ignore($chariot->id),
            ],
            'localisation' => ['required', 'string', 'max:255'],
            'actif' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom du chariot est obligatoire.',
            'nom.unique' => 'Un chariot porte déjà ce nom.',
            'localisation.required' => 'La localisation est obligatoire.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'actif' => $this->boolean('actif'),
        ]);
    }
}
