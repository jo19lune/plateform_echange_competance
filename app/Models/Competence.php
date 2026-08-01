<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('competences')]
#[Fillable(['utilisateur_id', 'categorie_id', 'titre', 'description', 'niveau', 'type'])]
class Competence extends Model
{
    public const NIVEAUX = ['debutant', 'intermediaire', 'avance', 'expert'];

    public const TYPES = ['offre', 'besoin'];

    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'utilisateur_id');
    }

    public function categorie(): BelongsTo
    {
        return $this->belongsTo(Categorie::class, 'categorie_id');
    }

    public function demandesEchange(): HasMany
    {
        return $this->hasMany(DemandeEchange::class, 'competence_id');
    }

    public function scopePubliques(Builder $query): Builder
    {
        return $query->whereHas('utilisateur', fn (Builder $q) => $q->where('est_suspendu', false));
    }

    public function scopeRecherche(Builder $query, ?string $terme): Builder
    {
        if ($terme) {
            $terme = mb_strtolower($terme);
            $query->where(function (Builder $q) use ($terme) {
                $q->whereRaw('LOWER(titre) LIKE ?', ["%{$terme}%"])
                    ->orWhereRaw('LOWER(description) LIKE ?', ["%{$terme}%"])
                    ->orWhereHas('utilisateur', fn (Builder $u) => $u->whereRaw('LOWER(nom) LIKE ?', ["%{$terme}%"]));
            });
        }

        return $query;
    }

    public function scopeParNiveau(Builder $query, ?string $niveau): Builder
    {
        return $niveau ? $query->where('niveau', $niveau) : $query;
    }

    public function scopeParCategorie(Builder $query, ?int $categorieId): Builder
    {
        return $categorieId ? $query->where('categorie_id', $categorieId) : $query;
    }

    public function scopeParLocalisation(Builder $query, ?string $localisation): Builder
    {
        if (! $localisation) {
            return $query;
        }

        $localisation = mb_strtolower($localisation);

        return $query->whereHas(
            'utilisateur',
            fn (Builder $u) => $u->whereRaw('LOWER(localisation) LIKE ?', ["%{$localisation}%"])
        );
    }

    public function scopeParType(Builder $query, ?string $type): Builder
    {
        return $type ? $query->where('type', $type) : $query;
    }

    public function libelleNiveau(): string
    {
        return [
            'debutant' => 'Débutant',
            'intermediaire' => 'Intermédiaire',
            'avance' => 'Avancé',
            'expert' => 'Expert',
        ][$this->niveau];
    }
}
