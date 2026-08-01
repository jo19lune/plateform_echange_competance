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

        $niveau = in_array($requete->input('niveau'), Competence::NIVEAUX, true) ? $requete->input('niveau') : null;
        $type = in_array($requete->input('type'), Competence::TYPES, true) ? $requete->input('type') : null;
        $categorieId = $requete->integer('categorie_id') ?: null;

        $competences = Competence::publiques()
            ->with(['utilisateur.avisRecus', 'categorie'])
            ->recherche($requete->input('q'))
            ->parCategorie($categorieId)
            ->parNiveau($niveau)
            ->parType($type)
            ->parLocalisation($requete->input('localisation'))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('annuaire.index', [
            'competences' => $competences,
            'categories' => $categories,
            'filtres' => [
                'q' => $requete->input('q'),
                'categorie_id' => $categorieId,
                'niveau' => $niveau,
                'type' => $type,
                'localisation' => $requete->input('localisation'),
            ],
        ]);
    }

    public function parCategorie(Categorie $categorie): View
    {
        $competences = Competence::publiques()
            ->where('categorie_id', $categorie->id)
            ->with(['utilisateur.avisRecus'])
            ->latest()
            ->paginate(12);

        return view('annuaire.categorie', compact('categorie', 'competences'));
    }
}
