<?php

namespace Database\Seeders;

use App\Models\Categorie;
use App\Models\Competence;
use App\Models\Utilisateur;
use Illuminate\Database\Seeder;

class CompetenceSeeder extends Seeder
{
    public function run(): void
    {
        $categorieParNom = Categorie::pluck('id', 'nom')->toArray();
        $utilisateurParEmail = Utilisateur::pluck('id', 'email')->toArray();

        $competences = [
            // Offres d'Emma
            ['email' => 'emma@skillshare.fr', 'categorie' => 'Informatique', 'titre' => 'Développement web avec Laravel', 'niveau' => 'expert', 'type' => 'offre', 'description' => 'J\'accompagne les débutants pour créer leurs premières applications web : PHP, Laravel, bases de données.'],
            ['email' => 'emma@skillshare.fr', 'categorie' => 'Informatique', 'titre' => 'Introduction à Git et GitHub', 'niveau' => 'avance', 'type' => 'offre', 'description' => 'Initiation au versioning : commandes essentielles, branches, collaborations.'],
            // Besoins d'Emma
            ['email' => 'emma@skillshare.fr', 'categorie' => 'Langues', 'titre' => 'Perfectionnement en anglais conversationnel', 'niveau' => 'intermediaire', 'type' => 'besoin', 'description' => 'Je souhaite pratiquer l\'anglais à l\'oral pour mes échanges professionnels.'],
            ['email' => 'emma@skillshare.fr', 'categorie' => 'Musique', 'titre' => 'Apprendre la guitare', 'niveau' => 'debutant', 'type' => 'besoin', 'description' => 'Tout juste débutante, je cherche des bases solides.'],
            // Offres de Lucas
            ['email' => 'lucas@skillshare.fr', 'categorie' => 'Musique', 'titre' => 'Bases du piano et solfège', 'niveau' => 'intermediaire', 'type' => 'offre', 'description' => 'Je joue du piano depuis 8 ans et peux enseigner les fondamentaux.'],
            ['email' => 'lucas@skillshare.fr', 'categorie' => 'Mathématiques', 'titre' => 'Aide aux devoirs en mathématiques', 'niveau' => 'avance', 'type' => 'offre', 'description' => 'Soutien scolaire niveau collège et lycée : algèbre, analyse, probabilités.'],
            // Besoins de Lucas
            ['email' => 'lucas@skillshare.fr', 'categorie' => 'Informatique', 'titre' => 'Déploiement d\'applications web', 'niveau' => 'debutant', 'type' => 'besoin', 'description' => 'Je veux apprendre à mettre en ligne mes projets (serveur, domaines, CI).'],
            // Offres de Sarah
            ['email' => 'sarah@skillshare.fr', 'categorie' => 'Langues', 'titre' => 'Anglais conversationnel', 'niveau' => 'expert', 'type' => 'offre', 'description' => 'Professeure d\'anglais : conversation, prononciation, préparation aux examens.'],
            ['email' => 'sarah@skillshare.fr', 'categorie' => 'Cuisine', 'titre' => 'Pâtisserie : les classiques', 'niveau' => 'avance', 'type' => 'offre', 'description' => 'Tartes, choux, entremets : les techniques de base de la pâtisserie française.'],
            // Besoins de Sarah
            ['email' => 'sarah@skillshare.fr', 'categorie' => 'Informatique', 'titre' => 'Création de supports pédagogiques numériques', 'niveau' => 'debutant', 'type' => 'besoin', 'description' => 'Je souhaite créer des exercices interactifs pour mes élèves.'],
            // Offres de Thomas
            ['email' => 'thomas@skillshare.fr', 'categorie' => 'Bricolage', 'titre' => 'Menuiserie et restauration de meubles', 'niveau' => 'expert', 'type' => 'offre', 'description' => '20 ans de métier : assemblage, ponçage, finition, restauration d\'ancien.'],
            ['email' => 'thomas@skillshare.fr', 'categorie' => 'Bricolage', 'titre' => 'Petites réparations électriques', 'niveau' => 'avance', 'type' => 'offre', 'description' => 'Je peux vous aider pour les réparations courantes et les bases de l\'électricité domestique.'],
            // Besoins de Thomas
            ['email' => 'thomas@skillshare.fr', 'categorie' => 'Informatique', 'titre' => 'Modélisation 3D pour l\'ameublement', 'niveau' => 'debutant', 'type' => 'besoin', 'description' => 'Je veux concevoir des meubles en 3D avant de les fabriquer.'],
            // Offres de Léa
            ['email' => 'lea@skillshare.fr', 'categorie' => 'Arts et créativité', 'titre' => 'Photographie numérique', 'niveau' => 'intermediaire', 'type' => 'offre', 'description' => 'Composition, lumière naturelle, retouche avec des outils libres.'],
            ['email' => 'lea@skillshare.fr', 'categorie' => 'Langues', 'titre' => 'Espagnol pour voyager', 'niveau' => 'intermediaire', 'type' => 'offre', 'description' => 'Les bases pour voyager : formules utiles, compréhension orale.'],
            // Besoins de Léa
            ['email' => 'lea@skillshare.fr', 'categorie' => 'Jardinage', 'titre' => 'Créer un potager en ville', 'niveau' => 'debutant', 'type' => 'besoin', 'description' => 'Balcon étroit, zéro expérience : conseils pour démarrer.'],
            // Offres de Hugo
            ['email' => 'hugo@skillshare.fr', 'categorie' => 'Sport', 'titre' => 'Coaching fitness et renforcement', 'niveau' => 'expert', 'type' => 'offre', 'description' => 'Programmes adaptés à votre niveau et à vos objectifs, sans matériel si besoin.'],
            ['email' => 'hugo@skillshare.fr', 'categorie' => 'Jardinage', 'titre' => 'Potager urbain et compost', 'niveau' => 'avance', 'type' => 'offre', 'description' => 'Cultiver sur un balcon ou une petite cour, composter ses déchets.'],
            // Besoins de Hugo
            ['email' => 'hugo@skillshare.fr', 'categorie' => 'Cuisine', 'titre' => 'Cuisine végétarienne équilibrée', 'niveau' => 'debutant', 'type' => 'besoin', 'description' => 'Je cherche des recettes simples et équilibrées, et les bases nutritionnelles.'],
        ];

        foreach ($competences as $donnees) {
            Competence::create([
                'utilisateur_id' => $utilisateurParEmail[$donnees['email']],
                'categorie_id' => $categorieParNom[$donnees['categorie']],
                'titre' => $donnees['titre'],
                'niveau' => $donnees['niveau'],
                'type' => $donnees['type'],
                'description' => $donnees['description'] ?? null,
            ]);
        }
    }
}
