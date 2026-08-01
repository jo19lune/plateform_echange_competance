<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfilRequete;
use App\Models\Utilisateur;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function afficher(Utilisateur $utilisateur): View
    {
        // Les avis signalés sont masqués au public tant que la modération n'a pas statué.
        $avis = $utilisateur->avisRecus()
            ->where('est_signale', false)
            ->with('auteur')
            ->latest()
            ->get();

        $utilisateur->setRelation('avisRecus', $avis);

        return view('profils.afficher', [
            'utilisateur' => $utilisateur,
            'offres' => $utilisateur->offres()->with('categorie')->latest()->get(),
            'besoins' => $utilisateur->besoins()->with('categorie')->latest()->get(),
            'avis' => $avis,
            'noteMoyenne' => $utilisateur->noteMoyenne(),
        ]);
    }

    public function modifier(): View
    {
        return view('profils.modifier', ['utilisateur' => Auth::user()]);
    }

    public function mettreAJour(ProfilRequete $requete): RedirectResponse
    {
        $utilisateur = Auth::user();
        $donnees = $requete->validated();

        if ($requete->hasFile('avatar')) {
            $donnees['avatar'] = $requete->file('avatar')->store('avatars', 'public');
        }

        if (! empty($donnees['nouveau_mot_de_passe'])) {
            $donnees['mot_de_passe'] = $donnees['nouveau_mot_de_passe'];
        }

        $utilisateur->update([
            'nom' => $donnees['nom'],
            'bio' => $donnees['bio'] ?? null,
            'localisation' => $donnees['localisation'] ?? null,
            'avatar' => $donnees['avatar'] ?? $utilisateur->avatar,
            'mot_de_passe' => $donnees['mot_de_passe'] ?? $utilisateur->mot_de_passe,
        ]);

        return redirect()->route('profils.afficher', $utilisateur)->with('succes', 'Votre profil a été mis à jour.');
    }
}
