<?php

namespace App\Http\Controllers;

use App\Http\Requests\AvisRequete;
use App\Models\Avis;
use App\Models\DemandeEchange;
use App\Models\Notification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AvisController extends Controller
{
    public function formulaire(DemandeEchange $demande): View|RedirectResponse
    {
        abort_unless($demande->estParticipant(Auth::id()), 403);
        abort_unless($demande->statut === 'terminee', 403, 'Seuls les échanges terminés peuvent être évalués.');

        if ($demande->avis()->where('auteur_id', Auth::id())->exists()) {
            return redirect()->route('demandes.index')->withErrors(['message' => 'Vous avez déjà évalué cet échange.']);
        }

        return view('avis.creer', [
            'demande' => $demande->load('competence'),
            'cible' => $demande->interlocuteur(Auth::id()),
        ]);
    }

    public function stocker(AvisRequete $requete): RedirectResponse
    {
        $donnees = $requete->validated();
        $demande = DemandeEchange::findOrFail($donnees['demande_echange_id']);

        abort_unless($demande->estParticipant(Auth::id()), 403);
        abort_unless($demande->statut === 'terminee', 403, 'Seuls les échanges terminés peuvent être évalués.');

        $existant = $demande->avis()->where('auteur_id', Auth::id())->exists();

        if ($existant) {
            return back()->withErrors(['note' => 'Vous avez déjà évalué cet échange.']);
        }

        $avis = Avis::create([
            'demande_echange_id' => $demande->id,
            'auteur_id' => Auth::id(),
            'cible_id' => $demande->interlocuteur(Auth::id())->id,
            'note' => $donnees['note'],
            'commentaire' => $donnees['commentaire'] ?? null,
        ]);

        Notification::create([
            'utilisateur_id' => $avis->cible_id,
            'type' => 'avis',
            'contenu' => Auth::user()->nom.' vous a attribué une note de '.$avis->note.'/5.',
            'lien' => route('profils.afficher', $avis->cible),
        ]);

        return redirect()->route('profils.afficher', $avis->cible)->with('succes', 'Merci pour votre évaluation !');
    }

    public function signaler(Avis $avis): RedirectResponse
    {
        abort_unless($avis->cible_id === Auth::id() || Auth::user()->estAdministrateur(), 403);

        $avis->update(['est_signale' => true]);

        return back()->with('succes', 'L\'avis a été signalé. Un administrateur va l\'examiner.');
    }
}
