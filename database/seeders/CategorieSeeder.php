<?php

namespace Database\Seeders;

use App\Models\Categorie;
use Illuminate\Database\Seeder;

class CategorieSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['nom' => 'Informatique', 'description' => 'Programmation, systèmes, réseaux, données…'],
            ['nom' => 'Langues', 'description' => 'Langues étrangères, conversation, traduction…'],
            ['nom' => 'Musique', 'description' => 'Instruments, solfège, composition…'],
            ['nom' => 'Bricolage', 'description' => 'Travaux manuels, petit mobilier, réparation…'],
            ['nom' => 'Cuisine', 'description' => 'Cuisine du monde, pâtisserie, techniques…'],
            ['nom' => 'Arts et créativité', 'description' => 'Dessin, peinture, photographie, artisanat…'],
            ['nom' => 'Sport', 'description' => 'Sports collectifs, fitness, techniques d\'entraînement…'],
            ['nom' => 'Jardinage', 'description' => 'Cultures, potager, entretien des espaces verts…'],
            ['nom' => 'Mathématiques', 'description' => 'Calcul, algèbre, statistiques, aide aux études…'],
            ['nom' => 'Bien-être', 'description' => 'Méditation, sophrologie, développement personnel…'],
        ];

        foreach ($categories as $categorie) {
            Categorie::create($categorie);
        }
    }
}
