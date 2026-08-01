<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Avis;
use App\Models\Categorie;
use App\Models\Competence;
use App\Models\DemandeEchange;
use App\Models\Utilisateur;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'nbUtilisateurs' => Utilisateur::count(),
            'nbCompetences' => Competence::count(),
            'nbEchanges' => DemandeEchange::count(),
            'nbAvisSignales' => Avis::where('est_signale', true)->count(),
            'derniersInscrits' => Utilisateur::latest()->take(5)->get(),
            'categories' => Categorie::withCount('competences')->orderByDesc('competences_count')->take(5)->get(),
        ]);
    }
}
