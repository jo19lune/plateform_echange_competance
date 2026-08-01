<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('messages')]
#[Fillable(['demande_echange_id', 'expediteur_id', 'contenu', 'est_lu'])]
class Message extends Model
{
    protected function casts(): array
    {
        return [
            'est_lu' => 'boolean',
        ];
    }

    public function demandeEchange(): BelongsTo
    {
        return $this->belongsTo(DemandeEchange::class, 'demande_echange_id');
    }

    public function expediteur(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'expediteur_id');
    }
}
