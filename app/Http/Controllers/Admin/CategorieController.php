<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategorieRequete;
use App\Models\Categorie;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategorieController extends Controller
{
    public function index(): View
    {
        return view('admin.categories.index', [
            'categories' => Categorie::withCount('competences')->orderBy('nom')->paginate(15),
        ]);
    }

    public function stocker(CategorieRequete $requete): RedirectResponse
    {
        Categorie::create($requete->validated());

        return redirect()->route('admin.categories.index')->with('succes', 'La catégorie « '.$requete->validated()['nom'].' » a été créée.');
    }

    public function mettreAJour(CategorieRequete $requete, Categorie $categorie): RedirectResponse
    {
        $categorie->update($requete->validated());

        return redirect()->route('admin.categories.index')->with('succes', 'La catégorie a été mise à jour.');
    }

    public function supprimer(Categorie $categorie): RedirectResponse
    {
        if ($categorie->competences()->exists()) {
            return back()->withErrors(['categorie' => 'Cette catégorie contient des compétences : elle ne peut pas être supprimée.']);
        }

        $categorie->delete();

        return redirect()->route('admin.categories.index')->with('succes', 'La catégorie a été supprimée.');
    }
}
