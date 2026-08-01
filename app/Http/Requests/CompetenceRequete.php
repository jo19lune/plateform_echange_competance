<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CompetenceRequete extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'titre' => ['required', 'string', 'max:120'],
            'categorie_id' => ['required', 'exists:categories,id'],
            'description' => ['nullable', 'string', 'max:1000'],
            'niveau' => ['required', 'in:debutant,intermediaire,avance,expert'],
            'type' => ['required', 'in:offre,besoin'],
        ];
    }

    public function messages(): array
    {
        return [
            'titre.required' => 'Le titre de la compétence est obligatoire.',
            'titre.max' => 'Le titre ne peut pas dépasser 120 caractères.',
            'categorie_id.required' => 'Veuillez choisir une catégorie.',
            'categorie_id.exists' => 'La catégorie sélectionnée est invalide.',
            'description.max' => 'La description ne peut pas dépasser 1000 caractères.',
            'niveau.required' => 'Veuillez indiquer le niveau.',
            'niveau.in' => 'Le niveau sélectionné est invalide.',
            'type.required' => 'Veuillez préciser le type de la compétence.',
            'type.in' => 'Le type sélectionné est invalide.',
        ];
    }
}
