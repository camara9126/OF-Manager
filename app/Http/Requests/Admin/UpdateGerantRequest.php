<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateGerantRequest extends FormRequest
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
        $gerant = $this->route('gerant');

        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => [
                'required', 'string', 'email', 'max:255',
                Rule::unique('users', 'email')->ignore($gerant->id),
            ],
            'chariot_id' => ['required', 'exists:chariots,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Le nom du gérant est obligatoire.',
            'email.required' => 'L\'email est obligatoire.',
            'email.unique' => 'Cet email est déjà utilisé.',
            'chariot_id.required' => 'Vous devez assigner un chariot.',
            'chariot_id.exists' => 'Le chariot sélectionné est invalide.',
        ];
    }
}
