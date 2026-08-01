<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DemandeEchangeRequete extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'competence_id' => ['required', 'exists:competences,id'],
            'message' => ['required', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'competence_id.required' => 'La compétence concernée est obligatoire.',
            'competence_id.exists' => 'La compétence sélectionnée est invalide.',
            'message.required' => 'Veuillez rédiger un message de présentation.',
            'message.max' => 'Le message ne peut pas dépasser 1000 caractères.',
        ];
    }
}
