<?php

namespace App\Http\Controllers;

use App\Http\Requests\NouveauMotDePasseRequete;
use App\Http\Requests\ReinitialisationRequete;
use App\Models\Utilisateur;
use App\Notifications\LienReinitialisation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MotDePasseController extends Controller
{
    public function formulaireDemande(): View
    {
        return view('auth.mot-de-passe.demander');
    }

    public function demander(ReinitialisationRequete $requete): RedirectResponse
    {
        $donnees = $requete->validated();
        $utilisateur = Utilisateur::where('email', $donnees['email'])->first();

        if ($utilisateur) {
            $token = Str::random(64);

            DB::table('jetons_reinitialisation')->updateOrInsert(
                ['email' => $utilisateur->email],
                ['token' => Hash::make($token), 'created_at' => now()]
            );

            $utilisateur->notify(new LienReinitialisation($token));
        }

        return back()->with('succes', 'Si cette adresse existe, un e-mail de réinitialisation vient d\'être envoyé.');
    }

    public function formulaireReinitialisation(string $token): View
    {
        return view('auth.mot-de-passe.reinitialiser', ['token' => $token]);
    }

    public function reinitialiser(NouveauMotDePasseRequete $requete): RedirectResponse
    {
        $donnees = $requete->validated();

        $jeton = DB::table('jetons_reinitialisation')->where('email', $donnees['email'])->first();

        if (! $jeton || ! Hash::check($donnees['token'], $jeton->token) || $jeton->created_at->lt(now()->subHour())) {
            return back()->withErrors(['email' => 'Ce lien de réinitialisation est invalide ou a expiré.']);
        }

        $utilisateur = Utilisateur::where('email', $donnees['email'])->first();

        if (! $utilisateur) {
            return back()->withErrors(['email' => 'Aucun compte ne correspond à cette adresse.']);
        }

        $utilisateur->update(['mot_de_passe' => $donnees['mot_de_passe']]);
        DB::table('jetons_reinitialisation')->where('email', $donnees['email'])->delete();

        return redirect()->route('connexion.formulaire')->with('succes', 'Votre mot de passe a été réinitialisé. Vous pouvez vous connecter.');
    }
}
