<?php

namespace Database\Seeders;

use App\Models\Avis;
use App\Models\DemandeEchange;
use App\Models\Message;
use App\Models\Utilisateur;
use Illuminate\Database\Seeder;

class EchangeSeeder extends Seeder
{
    public function run(): void
    {
        $emma = Utilisateur::where('email', 'emma@skillshare.fr')->first();
        $lucas = Utilisateur::where('email', 'lucas@skillshare.fr')->first();
        $sarah = Utilisateur::where('email', 'sarah@skillshare.fr')->first();
        $thomas = Utilisateur::where('email', 'thomas@skillshare.fr')->first();
        $lea = Utilisateur::where('email', 'lea@skillshare.fr')->first();
        $hugo = Utilisateur::where('email', 'hugo@skillshare.fr')->first();

        $defs = [
            [
                'emetteur' => $lucas, 'recepteur' => $emma, 'competence' => 'Développement web avec Laravel',
                'statut' => 'terminee', 'message' => 'Bonjour Emma, je suis étudiant en informatique et je souhaite progresser en Laravel. Je peux en échange vous apprendre le piano !',
                'messages' => [
                    ['expediteur' => $lucas, 'contenu' => 'Bonjour Emma ! J\'ai vu votre offre sur Laravel, je suis très intéressé.'],
                    ['expediteur' => $emma, 'contenu' => 'Bonjour Lucas, avec plaisir ! Avez-vous déjà une base en PHP ?'],
                    ['expediteur' => $lucas, 'contenu' => 'Oui, j\'ai fait quelques projets simples. J\'aimerais surtout apprendre les migrations et les relations.'],
                    ['expediteur' => $emma, 'contenu' => 'Parfait, on commence par un premier atelier ce week-end si ça vous va ?'],
                ],
                'avis' => [
                    ['auteur' => $lucas, 'cible' => $emma, 'note' => 5, 'commentaire' => 'Excellente pédagogue, très patiente et toujours disponible. Merci Emma !'],
                    ['auteur' => $emma, 'cible' => $lucas, 'note' => 4, 'commentaire' => 'Élève motivé et curieux, de très bonnes bases.'],
                ],
            ],
            [
                'emetteur' => $emma, 'recepteur' => $sarah, 'competence' => 'Anglais conversationnel',
                'statut' => 'acceptee', 'message' => 'Bonjour Sarah, je cherche à pratiquer mon anglais à l\'oral. Je peux vous aider à créer des supports pédagogiques numériques en échange !',
                'messages' => [
                    ['expediteur' => $sarah, 'contenu' => 'Avec plaisir ! J\'accepte volontiers le troc. Quand préférez-vous commencer ?'],
                    ['expediteur' => $emma, 'contenu' => 'Disponible le mardi soir et le week-end. Et vous ?'],
                ],
                'avis' => [],
            ],
            [
                'emetteur' => $lucas, 'recepteur' => $thomas, 'competence' => 'Menuiserie et restauration de meubles',
                'statut' => 'en_attente', 'message' => 'Bonjour Thomas, je voudrais apprendre à restaurer un meuble hérité de mes grands-parents. Je peux vous aider en mathématiques !',
                'messages' => [],
                'avis' => [],
            ],
            [
                'emetteur' => $lea, 'recepteur' => $hugo, 'competence' => 'Potager urbain et compost',
                'statut' => 'refusee', 'message' => 'Bonjour Hugo, intéressée par votre potager urbain ! Je peux vous apprendre la photographie en échange.',
                'messages' => [],
                'avis' => [],
            ],
            [
                'emetteur' => $hugo, 'recepteur' => $emma, 'competence' => 'Développement web avec Laravel',
                'statut' => 'en_attente', 'message' => 'Bonjour Emma, je souhaite créer un site pour mon club de sport. En échange je peux vous coacher !',
                'messages' => [],
                'avis' => [],
            ],
        ];

        foreach ($defs as $def) {
            $demande = DemandeEchange::create([
                'emetteur_id' => $def['emetteur']->id,
                'recepteur_id' => $def['recepteur']->id,
                'competence_id' => $def['recepteur']->competences()->where('titre', $def['competence'])->firstOrFail()->id,
                'statut' => $def['statut'],
                'message' => $def['message'],
                'created_at' => now()->subDays(3),
            ]);

            $date = $demande->created_at->copy()->addHour();

            foreach ($def['messages'] as $message) {
                Message::create([
                    'demande_echange_id' => $demande->id,
                    'expediteur_id' => $message['expediteur']->id,
                    'contenu' => $message['contenu'],
                    'created_at' => $date,
                    'updated_at' => $date,
                ]);
                $date = $date->addMinutes(25);
            }

            foreach ($def['avis'] as $avis) {
                Avis::create([
                    'demande_echange_id' => $demande->id,
                    'auteur_id' => $avis['auteur']->id,
                    'cible_id' => $avis['cible']->id,
                    'note' => $avis['note'],
                    'commentaire' => $avis['commentaire'],
                    'created_at' => $date,
                    'updated_at' => $date,
                ]);
                $date = $date->addDay();
            }
        }
    }
}
