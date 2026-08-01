<?php

namespace App\Models;

use Database\Factories\UtilisateurFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Table('utilisateurs')]
#[Fillable(['nom', 'email', 'mot_de_passe', 'bio', 'localisation', 'avatar', 'role', 'est_suspendu'])]
#[Hidden(['mot_de_passe', 'remember_token'])]
class Utilisateur extends Authenticatable
{
    /** @use HasFactory<UtilisateurFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'mot_de_passe' => 'hashed',
            'est_suspendu' => 'boolean',
        ];
    }

    public function getAuthPassword(): string
    {
        return $this->mot_de_passe;
    }

    public function competences(): HasMany
    {
        return $this->hasMany(Competence::class, 'utilisateur_id');
    }

    public function offres(): HasMany
    {
        return $this->hasMany(Competence::class, 'utilisateur_id')->where('type', 'offre');
    }

    public function besoins(): HasMany
    {
        return $this->hasMany(Competence::class, 'utilisateur_id')->where('type', 'besoin');
    }

    public function demandesEnvoyees(): HasMany
    {
        return $this->hasMany(DemandeEchange::class, 'emetteur_id');
    }

    public function demandesRecues(): HasMany
    {
        return $this->hasMany(DemandeEchange::class, 'recepteur_id');
    }

    public function avisRecus(): HasMany
    {
        return $this->hasMany(Avis::class, 'cible_id');
    }

    public function avisEnvoyes(): HasMany
    {
        return $this->hasMany(Avis::class, 'auteur_id');
    }

    public function notificationsRecues(): HasMany
    {
        return $this->hasMany(Notification::class, 'utilisateur_id');
    }

    public function estAdministrateur(): bool
    {
        return $this->role === 'administrateur';
    }

    public function scopeRecherche(Builder $query, ?string $terme): Builder
    {
        if ($terme) {
            $terme = mb_strtolower($terme);
            $query->where(function (Builder $q) use ($terme) {
                $q->whereRaw('LOWER(nom) LIKE ?', ["%{$terme}%"])
                    ->orWhereRaw('LOWER(email) LIKE ?', ["%{$terme}%"])
                    ->orWhereRaw('LOWER(localisation) LIKE ?', ["%{$terme}%"]);
            });
        }

        return $query;
    }

    public function noteMoyenne(): ?float
    {
        if ($this->relationLoaded('avisRecus')) {
            $moyenne = $this->avisRecus->where('est_signale', false)->avg('note');
        } else {
            $moyenne = $this->avisRecus()->where('est_signale', false)->avg('note');
        }

        return $moyenne === null ? null : round((float) $moyenne, 1);
    }

    public function initiales(): string
    {
        $parties = array_filter(explode(' ', trim($this->nom)));

        return mb_strtoupper(mb_substr((string) reset($parties), 0, 1).mb_substr((string) end($parties), 0, 1));
    }
}
