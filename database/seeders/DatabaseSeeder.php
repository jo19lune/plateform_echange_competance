<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Lance les données de démonstration de la plateforme SkillShare.
     */
    public function run(): void
    {
        $this->call([
            CategorieSeeder::class,
            UtilisateurSeeder::class,
            CompetenceSeeder::class,
            EchangeSeeder::class,
        ]);
    }
}
