<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Models\Competence;
use Illuminate\View\View;

class AccueilController extends Controller
{
    public function index(): View
    {
        $categories = Categorie::withCount('competences')->orderBy('nom')->get();
        $dernieresOffres = Competence::publiques()
            ->where('type', 'offre')
            ->with(['utilisateur.avisRecus', 'categorie'])
            ->latest()
            ->take(6)
            ->get();
        $derniersBesoins = Competence::publiques()
            ->where('type', 'besoin')
            ->with(['utilisateur.avisRecus', 'categorie'])
            ->latest()
            ->take(6)
            ->get();

        return view('accueil', compact('categories', 'dernieresOffres', 'derniersBesoins'));
    }
}
