<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Utilisateur;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class UtilisateurController extends Controller
{
    public function index(Request $requete): View
    {
        return view('admin.utilisateurs.index', [
            'utilisateurs' => Utilisateur::recherche($requete->input('q'))
                ->latest()
                ->paginate(15)
                ->withQueryString(),
        ]);
    }

    public function suspendre(Utilisateur $utilisateur): RedirectResponse
    {
        if ($utilisateur->id === Auth::id()) {
            return back()->withErrors(['utilisateur' => 'Vous ne pouvez pas suspendre votre propre compte.']);
        }

        $utilisateur->update(['est_suspendu' => true]);

        return back()->with('succes', 'Le compte de '.$utilisateur->nom.' a été suspendu.');
    }

    public function retablir(Utilisateur $utilisateur): RedirectResponse
    {
        $utilisateur->update(['est_suspendu' => false]);

        return back()->with('succes', 'Le compte de '.$utilisateur->nom.' a été rétabli.');
    }

    public function supprimer(Utilisateur $utilisateur): RedirectResponse
    {
        if ($utilisateur->id === Auth::id()) {
            return back()->withErrors(['utilisateur' => 'Vous ne pouvez pas supprimer votre propre compte.']);
        }

        $utilisateur->delete();

        return redirect()->route('admin.utilisateurs.index')->with('succes', 'Le compte de '.$utilisateur->nom.' a été supprimé.');
    }
}
