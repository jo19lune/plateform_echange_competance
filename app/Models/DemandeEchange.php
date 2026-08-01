<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('demandes_echange')]
#[Fillable(['emetteur_id', 'recepteur_id', 'competence_id', 'statut', 'message'])]
class DemandeEchange extends Model
{
    public const STATUTS = ['en_attente', 'acceptee', 'refusee', 'terminee'];

    public function emetteur(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'emetteur_id');
    }

    public function recepteur(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'recepteur_id');
    }

    public function competence(): BelongsTo
    {
        return $this->belongsTo(Competence::class, 'competence_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class, 'demande_echange_id')->latest();
    }

    public function avis(): HasMany
    {
        return $this->hasMany(Avis::class, 'demande_echange_id');
    }

    public function interlocuteur(int $moiId): Utilisateur
    {
        return $this->emetteur_id === $moiId ? $this->recepteur : $this->emetteur;
    }

    public function estParticipant(int $utilisateurId): bool
    {
        return $this->emetteur_id === $utilisateurId || $this->recepteur_id === $utilisateurId;
    }

    public function chatActif(): bool
    {
        return in_array($this->statut, ['acceptee', 'terminee'], true);
    }

    public function libelleStatut(): string
    {
        return [
            'en_attente' => 'En attente',
            'acceptee' => 'Acceptée',
            'refusee' => 'Refusée',
            'terminee' => 'Terminée',
        ][$this->statut];
    }
}
