<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Models\Competence;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnnuaireController extends Controller
{
    public function index(Request $requete): View
    {
        $categories = Categorie::orderBy('nom')->get();

        $competences = Competence::publiques()
            ->with(['utilisateur', 'categorie'])
            ->recherche($requete->input('q'))
            ->parCategorie($requete->integer('categorie_id') ?: null)
            ->parNiveau($requete->input('niveau'))
            ->parType($requete->input('type'))
            ->parLocalisation($requete->input('localisation'))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('annuaire.index', [
            'competences' => $competences,
            'categories' => $categories,
            'filtres' => $requete->only(['q', 'categorie_id', 'niveau', 'type', 'localisation']),
        ]);
    }

    public function parCategorie(Categorie $categorie): View
    {
        $competences = Competence::publiques()
            ->where('categorie_id', $categorie->id)
            ->with(['utilisateur'])
            ->latest()
            ->paginate(12);

        return view('annuaire.categorie', compact('categorie', 'competences'));
    }
}
