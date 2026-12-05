<?php

namespace App\Http\Requests\Gerant;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProduitChariotRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isGerant() && $this->user()->chariot_id !== null;
    }

    public function rules(): array
    {
        return [
            'prix_override' => ['nullable', 'numeric', 'min:0', 'max:9999999.99'],
            'disponible' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'prix_override.numeric' => 'Le prix doit être un nombre.',
            'prix_override.min' => 'Le prix ne peut pas être négatif.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'disponible' => $this->boolean('disponible'),
        ]);
    }
}