<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('categories')]
#[Fillable(['nom', 'description'])]
class Categorie extends Model
{
    public function competences(): HasMany
    {
        return $this->hasMany(Competence::class, 'categorie_id');
    }
}
