<?php

namespace Database\Seeders;

use App\Models\Utilisateur;
use Illuminate\Database\Seeder;

class UtilisateurSeeder extends Seeder
{
    public function run(): void
    {
        Utilisateur::create([
            'nom' => 'Administratrice SkillShare',
            'email' => 'admin@skillshare.fr',
            'mot_de_passe' => 'motdepasse',
            'bio' => 'Administratrice de la plateforme SkillShare.',
            'localisation' => 'Lyon, France',
            'role' => 'administrateur',
        ]);

        Utilisateur::create([
            'nom' => 'Emma Dubois',
            'email' => 'emma@skillshare.fr',
            'mot_de_passe' => 'motdepasse',
            'bio' => 'Développeuse web passionnée, j\'aime partager ce que j\'apprends.',
            'localisation' => 'Paris, France',
        ]);

        Utilisateur::create([
            'nom' => 'Lucas Martin',
            'email' => 'lucas@skillshare.fr',
            'mot_de_passe' => 'motdepasse',
            'bio' => 'Étudiant en licence informatique, j\'apprends le développement et la musique.',
            'localisation' => 'Lyon, France',
        ]);

        Utilisateur::create([
            'nom' => 'Sarah Benali',
            'email' => 'sarah@skillshare.fr',
            'mot_de_passe' => 'motdepasse',
            'bio' => 'Professeure d\'anglais le jour, pâtissière le week-end.',
            'localisation' => 'Bruxelles, Belgique',
        ]);

        Utilisateur::create([
            'nom' => 'Thomas Petit',
            'email' => 'thomas@skillshare.fr',
            'mot_de_passe' => 'motdepasse',
            'bio' => 'Menuisier de métier, curieux du numérique.',
            'localisation' => 'Toulouse, France',
        ]);

        Utilisateur::create([
            'nom' => 'Léa Rousseau',
            'email' => 'lea@skillshare.fr',
            'mot_de_passe' => 'motdepasse',
            'bio' => 'Photographe amateur et grande voyageuse.',
            'localisation' => 'Nantes, France',
        ]);

        Utilisateur::create([
            'nom' => 'Hugo Lefèvre',
            'email' => 'hugo@skillshare.fr',
            'mot_de_passe' => 'motdepasse',
            'bio' => 'Coach sportif certifié, adepte du jardinage urbain.',
            'localisation' => 'Bordeaux, France',
        ]);
    }
}
