<?php

namespace App\Http\Controllers;

use App\Http\Requests\ConnexionRequete;
use App\Http\Requests\InscriptionRequete;
use App\Models\Utilisateur;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function formulaireInscription(): View
    {
        return view('auth.inscription');
    }

    public function inscription(InscriptionRequete $requete): RedirectResponse
    {
        $donnees = $requete->validated();

        if ($requete->hasFile('avatar')) {
            $donnees['avatar'] = $requete->file('avatar')->store('avatars', 'public');
        }

        $utilisateur = Utilisateur::create([
            'nom' => $donnees['nom'],
            'email' => $donnees['email'],
            'mot_de_passe' => $donnees['mot_de_passe'],
            'bio' => $donnees['bio'] ?? null,
            'localisation' => $donnees['localisation'] ?? null,
            'avatar' => $donnees['avatar'] ?? null,
        ]);

        Auth::login($utilisateur);

        return redirect()->route('accueil')->with('succes', 'Bienvenue sur SkillShare, votre compte a été créé !');
    }

    public function formulaireConnexion(): View
    {
        return view('auth.connexion');
    }

    public function connexion(ConnexionRequete $requete): RedirectResponse
    {
        $donnees = $requete->validated();

        if (Auth::attempt(['email' => $donnees['email'], 'password' => $donnees['mot_de_passe']], $requete->boolean('se_souvenir'))) {
            $requete->session()->regenerate();

            if (Auth::user()->est_suspendu) {
                Auth::logout();
                $requete->session()->invalidate();
                $requete->session()->regenerateToken();

                return back()->withErrors(['email' => 'Votre compte a été suspendu par un administrateur.']);
            }

            return redirect()->intended(route('accueil'))->with('succes', 'Bon retour parmi nous, '.Auth::user()->nom.' !');
        }

        return back()
            ->withErrors(['email' => 'Ces identifiants ne correspondent à aucun compte.'])
            ->onlyInput('email');
    }

    public function deconnexion(Request $requete): RedirectResponse
    {
        Auth::logout();
        $requete->session()->invalidate();
        $requete->session()->regenerateToken();

        return redirect()->route('accueil')->with('succes', 'Vous avez été déconnecté. À bientôt !');
    }
}
