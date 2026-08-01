<?php

namespace App\Http\Controllers;

use App\Http\Requests\MessageRequete;
use App\Models\DemandeEchange;
use App\Models\Message;
use App\Models\Notification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function index(): View
    {
        $utilisateurId = Auth::id();

        $conversations = DemandeEchange::where('statut', '!=', 'refusee')
            ->where(function ($query) use ($utilisateurId) {
                $query->where('emetteur_id', $utilisateurId)->orWhere('recepteur_id', $utilisateurId);
            })
            ->with(['competence.categorie', 'emetteur', 'recepteur'])
            ->latest()
            ->get();

        return view('messages.index', compact('conversations'));
    }

    public function afficher(DemandeEchange $demande): View|RedirectResponse
    {
        abort_unless($demande->estParticipant(Auth::id()), 403);

        if (! $demande->chatActif()) {
            return redirect()->route('demandes.index')->withErrors(['message' => 'La messagerie n\'est ouverte qu\'après acceptation de l\'échange.']);
        }

        $demande->messages()->where('expediteur_id', '!=', Auth::id())->where('est_lu', false)->update(['est_lu' => true]);

        return view('messages.afficher', [
            'demande' => $demande->load(['messages.expediteur', 'competence.categorie', 'emetteur', 'recepteur']),
            'interlocuteur' => $demande->interlocuteur(Auth::id()),
        ]);
    }

    public function envoyer(MessageRequete $requete, DemandeEchange $demande): RedirectResponse
    {
        abort_unless($demande->estParticipant(Auth::id()), 403);
        abort_unless($demande->chatActif(), 403, 'La messagerie est fermée pour cet échange.');

        $message = Message::create([
            'demande_echange_id' => $demande->id,
            'expediteur_id' => Auth::id(),
            'contenu' => $requete->validated()['contenu'],
        ]);

        $destinataireId = $demande->interlocuteur(Auth::id())->id;

        Notification::create([
            'utilisateur_id' => $destinataireId,
            'type' => 'message',
            'contenu' => Auth::user()->nom.' vous a envoyé un message dans votre échange « '.$demande->competence->titre.' ».',
            'lien' => route('messages.afficher', $demande),
        ]);

        return redirect()->route('messages.afficher', $demande);
    }
}
