<?php

namespace App\Http\Controllers;

use App\Http\Requests\DemandeEchangeRequete;
use App\Models\Competence;
use App\Models\DemandeEchange;
use App\Models\Notification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DemandeEchangeController extends Controller
{
    public function index(): View
    {
        $demandesEnvoyees = Auth::user()->demandesEnvoyees()->with(['recepteur', 'competence.categorie', 'avis'])->latest()->get();
        $demandesRecues = Auth::user()->demandesRecues()->with(['emetteur', 'competence.categorie', 'avis'])->latest()->get();

        return view('demandes.index', compact('demandesEnvoyees', 'demandesRecues'));
    }

    public function stocker(DemandeEchangeRequete $requete): RedirectResponse
    {
        $donnees = $requete->validated();
        $competence = Competence::with('utilisateur')->findOrFail($donnees['competence_id']);

        if ($competence->utilisateur_id === Auth::id()) {
            return back()->withErrors(['message' => 'Vous ne pouvez pas envoyer une demande concernant votre propre compétence.']);
        }

        if ($competence->utilisateur->est_suspendu) {
            return back()->withErrors(['message' => 'Ce membre est temporairement indisponible : sa compétence n\'est plus accessible.']);
        }

        $dejaEnvoyee = DemandeEchange::where('emetteur_id', Auth::id())
            ->where('competence_id', $competence->id)
            ->whereIn('statut', ['en_attente', 'acceptee'])
            ->exists();

        if ($dejaEnvoyee) {
            return back()->withErrors(['message' => 'Une demande est déjà en attente ou acceptée pour cette compétence.']);
        }

        $demande = DemandeEchange::create([
            'emetteur_id' => Auth::id(),
            'recepteur_id' => $competence->utilisateur_id,
            'competence_id' => $competence->id,
            'message' => $donnees['message'],
        ]);

        Notification::create([
            'utilisateur_id' => $competence->utilisateur_id,
            'type' => 'demande_echange',
            'contenu' => Auth::user()->nom.' vous a envoyé une demande d\'échange à propos de « '.$competence->titre.' ».',
            'lien' => route('demandes.index'),
        ]);

        return redirect()->route('demandes.index')->with('succes', 'Votre demande d\'échange a été envoyée à '.$competence->utilisateur->nom.'.');
    }

    public function repondre(DemandeEchange $demande, string $decision): RedirectResponse
    {
        abort_unless($demande->recepteur_id === Auth::id(), 403);
        abort_unless($demande->statut === 'en_attente', 403, 'Cette demande a déjà été traitée.');

        $demande->update(['statut' => $decision === 'accepter' ? 'acceptee' : 'refusee']);

        Notification::create([
            'utilisateur_id' => $demande->emetteur_id,
            'type' => $decision === 'accepter' ? 'demande_acceptee' : 'demande_refusee',
            'contenu' => $decision === 'accepter'
                ? Auth::user()->nom.' a accepté votre demande d\'échange. Vous pouvez maintenant discuter.'
                : Auth::user()->nom.' a refusé votre demande d\'échange.',
            'lien' => route('demandes.index'),
        ]);

        $message = $decision === 'accepter'
            ? 'La demande d\'échange a été acceptée. La messagerie est désormais ouverte.'
            : 'La demande d\'échange a été refusée.';

        return redirect()->route('demandes.index')->with('succes', $message);
    }

    public function terminer(DemandeEchange $demande): RedirectResponse
    {
        abort_unless($demande->estParticipant(Auth::id()), 403);
        abort_unless($demande->statut === 'acceptee', 403, 'Seul un échange accepté peut être terminé.');

        $demande->update(['statut' => 'terminee']);

        return redirect()->route('demandes.index')->with('succes', 'L\'échange est terminé. N\'oubliez pas de laisser une évaluation !');
    }
}
