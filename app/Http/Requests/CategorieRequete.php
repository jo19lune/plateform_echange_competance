<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CategorieRequete extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nom' => ['required', 'string', 'max:80', 'unique:categories,nom,'.$this->route('categorie')],
            'description' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom de la catégorie est obligatoire.',
            'nom.max' => 'Le nom ne peut pas dépasser 80 caractères.',
            'nom.unique' => 'Cette catégorie existe déjà.',
            'description.max' => 'La description ne peut pas dépasser 500 caractères.',
        ];
    }
}
