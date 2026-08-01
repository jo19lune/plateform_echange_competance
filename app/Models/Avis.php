<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('avis')]
#[Fillable(['demande_echange_id', 'auteur_id', 'cible_id', 'note', 'commentaire', 'est_signale'])]
class Avis extends Model
{
    protected function casts(): array
    {
        return [
            'est_signale' => 'boolean',
        ];
    }

    public function demandeEchange(): BelongsTo
    {
        return $this->belongsTo(DemandeEchange::class, 'demande_echange_id');
    }

    public function auteur(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'auteur_id');
    }

    public function cible(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'cible_id');
    }
}
