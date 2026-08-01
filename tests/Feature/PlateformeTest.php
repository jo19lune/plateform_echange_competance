<?php

namespace Tests\Feature;

use App\Models\Avis;
use App\Models\Categorie;
use App\Models\Competence;
use App\Models\DemandeEchange;
use App\Models\Notification;
use App\Models\Utilisateur;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlateformeTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private function membre(array $donnees = []): Utilisateur
    {
        return Utilisateur::create(array_merge([
            'nom' => 'Membre Test',
            'email' => 'membre'.uniqid().'@test.fr',
            'mot_de_passe' => 'motdepasse',
        ], $donnees));
    }

    private function autreMembre(): Utilisateur
    {
        return Utilisateur::create([
            'nom' => 'Autre Membre',
            'email' => 'autre'.uniqid().'@test.fr',
            'mot_de_passe' => 'motdepasse',
        ]);
    }

    public function test_pages_publiques_accessible(): void
    {
        $this->get(route('accueil'))->assertOk();
        $this->get(route('annuaire.index'))->assertOk()->assertSee('Annuaire des compétences');
        $this->get(route('inscription.formulaire'))->assertOk();
        $this->get(route('connexion.formulaire'))->assertOk();

        $categorie = Categorie::firstOrFail();
        $this->get(route('annuaire.categorie', $categorie))->assertOk();
    }

    public function test_inscription_et_connexion(): void
    {
        $this->post(route('inscription'), [
            'nom' => 'Nouveau Membre',
            'email' => 'nouveau@test.fr',
            'mot_de_passe' => 'motdepasse',
            'mot_de_passe_confirmation' => 'motdepasse',
        ])->assertRedirect(route('accueil'));

        $this->assertDatabaseHas('utilisateurs', ['email' => 'nouveau@test.fr', 'role' => 'membre']);

        $this->post(route('deconnexion'));
        $this->get(route('connexion.formulaire'));
        $this->post(route('connexion'), ['email' => 'nouveau@test.fr', 'mot_de_passe' => 'motdepasse'])
            ->assertRedirect(route('accueil'));
    }

    public function test_inscription_validation(): void
    {
        $this->post(route('inscription'), [
            'nom' => '',
            'email' => 'invalide',
            'mot_de_passe' => 'court',
        ])->assertSessionHasErrors(['nom', 'email', 'mot_de_passe']);
    }

    public function test_membre_peut_publier_et_supprimer_competence(): void
    {
        $membre = $this->membre();
        $categorie = Categorie::firstOrFail();

        $this->actingAs($membre)->post(route('competences.stocker'), [
            'titre' => 'Jardinage bio',
            'categorie_id' => $categorie->id,
            'niveau' => 'intermediaire',
            'type' => 'offre',
            'description' => 'Partage de techniques.',
        ])->assertRedirect(route('competences.mes-competences', 'offre'));

        $competence = Competence::where('titre', 'Jardinage bio')->firstOrFail();
        $this->assertEquals($membre->id, $competence->utilisateur_id);

        $this->actingAs($membre)->delete(route('competences.supprimer', $competence))->assertRedirect();
        $this->assertDatabaseMissing('competences', ['id' => $competence->id]);
    }

    public function test_competence_avec_echange_en_cours_ne_peut_pas_etre_supprimee(): void
    {
        $proprietaire = $this->membre();
        $demandeur = $this->autreMembre();
        $categorie = Categorie::firstOrFail();

        $competence = Competence::create([
            'utilisateur_id' => $proprietaire->id,
            'categorie_id' => $categorie->id,
            'titre' => 'Piano',
            'niveau' => 'avance',
            'type' => 'offre',
        ]);

        DemandeEchange::create([
            'emetteur_id' => $demandeur->id,
            'recepteur_id' => $proprietaire->id,
            'competence_id' => $competence->id,
            'statut' => 'acceptee',
            'message' => 'Bonjour, j\'aimerais apprendre le piano.',
        ]);

        $this->actingAs($proprietaire)
            ->delete(route('competences.supprimer', $competence))
            ->assertSessionHasErrors('competence');

        $this->assertDatabaseHas('competences', ['id' => $competence->id]);
    }

    public function test_demande_echange_refusee_si_proprietaire_suspendu(): void
    {
        $proprietaire = $this->membre(['est_suspendu' => true]);
        $demandeur = $this->autreMembre();
        $categorie = Categorie::firstOrFail();

        $competence = Competence::create([
            'utilisateur_id' => $proprietaire->id,
            'categorie_id' => $categorie->id,
            'titre' => 'Espagnol',
            'niveau' => 'intermediaire',
            'type' => 'offre',
        ]);

        $this->actingAs($demandeur)
            ->post(route('demandes.stocker'), [
                'competence_id' => $competence->id,
                'message' => 'Bonjour, je souhaite apprendre l\'espagnol.',
            ])
            ->assertSessionHasErrors('message');

        $this->assertDatabaseMissing('demandes_echange', ['competence_id' => $competence->id]);
    }

    public function test_avis_suspendu_masque_du_profil_et_exclu_de_la_note(): void
    {
        $proprietaire = $this->membre();
        $demandeur = $this->autreMembre();
        $categorie = Categorie::firstOrFail();

        $competence = Competence::create([
            'utilisateur_id' => $proprietaire->id,
            'categorie_id' => $categorie->id,
            'titre' => 'Anglais',
            'niveau' => 'expert',
            'type' => 'offre',
        ]);

        $demande1 = DemandeEchange::create([
            'emetteur_id' => $demandeur->id,
            'recepteur_id' => $proprietaire->id,
            'competence_id' => $competence->id,
            'statut' => 'terminee',
            'message' => 'Premier échange terminé.',
        ]);

        $demande2 = DemandeEchange::create([
            'emetteur_id' => $demandeur->id,
            'recepteur_id' => $proprietaire->id,
            'competence_id' => $competence->id,
            'statut' => 'terminee',
            'message' => 'Second échange terminé.',
        ]);

        Avis::create([
            'demande_echange_id' => $demande1->id,
            'auteur_id' => $demandeur->id,
            'cible_id' => $proprietaire->id,
            'note' => 5,
            'commentaire' => 'Excellent échange !',
        ]);

        Avis::create([
            'demande_echange_id' => $demande2->id,
            'auteur_id' => $demandeur->id,
            'cible_id' => $proprietaire->id,
            'note' => 1,
            'commentaire' => 'Contenu litigieux',
            'est_signale' => true,
        ]);

        // L'avis signalé est masqué du profil public…
        $this->actingAs($demandeur)->get(route('profils.afficher', $proprietaire))
            ->assertOk()
            ->assertSee('Excellent échange !')
            ->assertDontSee('Contenu litigieux');

        // … et n'entre pas dans le calcul de la note moyenne.
        $this->assertEquals(5.0, $proprietaire->fresh()->noteMoyenne());
    }

    public function test_membre_ne_peut_pas_modifier_competence_d_autrui(): void
    {
        $proprietaire = $this->membre();
        $intrus = $this->autreMembre();
        $categorie = Categorie::firstOrFail();

        $competence = Competence::create([
            'utilisateur_id' => $proprietaire->id,
            'categorie_id' => $categorie->id,
            'titre' => 'Guitare',
            'niveau' => 'expert',
            'type' => 'offre',
        ]);

        $this->actingAs($intrus)
            ->get(route('competences.modifier', $competence))
            ->assertForbidden();

        $this->actingAs($intrus)
            ->put(route('competences.mettre-a-jour', $competence), [
                'titre' => 'Tricheur',
                'categorie_id' => $categorie->id,
                'niveau' => 'debutant',
                'type' => 'besoin',
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('competences', ['id' => $competence->id, 'titre' => 'Guitare']);
    }

    public function test_cycle_echange_messagerie_et_avis(): void
    {
        $proprietaire = $this->membre();
        $demandeur = $this->autreMembre();
        $categorie = Categorie::firstOrFail();

        $competence = Competence::create([
            'utilisateur_id' => $proprietaire->id,
            'categorie_id' => $categorie->id,
            'titre' => 'Anglais',
            'niveau' => 'expert',
            'type' => 'offre',
        ]);

        // 1. Demande d'échange + notification
        $this->actingAs($demandeur)->post(route('demandes.stocker'), [
            'competence_id' => $competence->id,
            'message' => 'J\'aimerais apprendre l\'anglais avec vous.',
        ])->assertRedirect(route('demandes.index'));

        $demande = DemandeEchange::where('competence_id', $competence->id)->firstOrFail();
        $this->assertEquals('en_attente', $demande->statut);
        $this->assertDatabaseHas('notifications', ['utilisateur_id' => $proprietaire->id, 'type' => 'demande_echange']);

        // La messagerie est fermée tant que la demande n'est pas acceptée
        $this->actingAs($demandeur)->get(route('messages.afficher', $demande))->assertRedirect(route('demandes.index'));

        // 2. Acceptation par le propriétaire
        $this->actingAs($proprietaire)->patch(route('demandes.repondre', [$demande, 'accepter']))->assertRedirect();
        $this->assertEquals('acceptee', $demande->fresh()->statut);
        $this->assertDatabaseHas('notifications', ['utilisateur_id' => $demandeur->id, 'type' => 'demande_acceptee']);

        // 3. Messagerie ouverte
        $this->actingAs($demandeur)->get(route('messages.afficher', $demande))->assertOk();
        $this->actingAs($demandeur)->post(route('messages.envoyer', $demande), [
            'contenu' => 'Bonjour !',
        ])->assertRedirect(route('messages.afficher', $demande));

        $this->assertDatabaseHas('messages', ['demande_echange_id' => $demande->id, 'contenu' => 'Bonjour !']);
        $this->assertDatabaseHas('notifications', ['utilisateur_id' => $proprietaire->id, 'type' => 'message']);

        // 4. Terminer l'échange puis évaluation
        $this->actingAs($proprietaire)->patch(route('demandes.terminer', $demande))->assertRedirect();
        $this->assertEquals('terminee', $demande->fresh()->statut);

        $this->actingAs($demandeur)->get(route('avis.creer', $demande))->assertOk();
        $this->actingAs($demandeur)->post(route('avis.stocker'), [
            'demande_echange_id' => $demande->id,
            'note' => 5,
            'commentaire' => 'Super échange !',
        ])->assertRedirect(route('profils.afficher', $proprietaire));

        $avis = Avis::where('demande_echange_id', $demande->id)->firstOrFail();
        $this->assertEquals($proprietaire->id, $avis->cible_id);
        $this->assertEquals(5, $proprietaire->fresh()->noteMoyenne());
        $this->assertDatabaseHas('notifications', ['utilisateur_id' => $proprietaire->id, 'type' => 'avis']);

        // Un seul avis par participant
        $this->actingAs($demandeur)->post(route('avis.stocker'), [
            'demande_echange_id' => $demande->id,
            'note' => 3,
        ])->assertRedirect();
        $this->assertEquals(1, $demande->avis()->count());
    }

    public function test_contraintes_demande_echange(): void
    {
        $membre = $this->membre();
        $categorie = Categorie::firstOrFail();

        $competence = Competence::create([
            'utilisateur_id' => $membre->id,
            'categorie_id' => $categorie->id,
            'titre' => 'Cuisine',
            'niveau' => 'avance',
            'type' => 'offre',
        ]);

        // Impossible de demander son propre échange
        $this->actingAs($membre)->post(route('demandes.stocker'), [
            'competence_id' => $competence->id,
            'message' => 'Bonjour.',
        ])->assertRedirect();

        $this->assertEquals(0, $competence->demandesEchange()->count());
    }

    public function test_notifications_lues(): void
    {
        $membre = $this->membre();
        Notification::create([
            'utilisateur_id' => $membre->id,
            'type' => 'test',
            'contenu' => 'Test',
        ]);

        $this->actingAs($membre)->post(route('notifications.marquer-lues'))->assertRedirect();
        $this->assertEquals(0, $membre->notificationsRecues()->where('est_lue', false)->count());
        $this->assertTrue((bool) $membre->notificationsRecues()->first()->est_lue);
    }

    public function test_admin_peut_suspendre_et_moderer(): void
    {
        $admin = $this->membre(['role' => 'administrateur']);
        $membre = $this->membre();

        $this->actingAs($admin)
            ->patch(route('admin.utilisateurs.suspendre', $membre))
            ->assertRedirect();
        $this->assertTrue((bool) $membre->fresh()->est_suspendu);

        $avis = Avis::create([
            'demande_echange_id' => DemandeEchange::firstOrFail()->id,
            'auteur_id' => $admin->id,
            'cible_id' => $membre->id,
            'note' => 1,
            'commentaire' => 'Contenu inapproprié',
            'est_signale' => true,
        ]);

        $this->actingAs($admin)->delete(route('admin.avis.masquer', $avis))->assertRedirect();
        $this->assertDatabaseMissing('avis', ['id' => $avis->id]);
    }

    public function test_membre_banni_de_l_admin(): void
    {
        $membre = $this->membre();

        $this->actingAs($membre)->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_utilisateur_suspendu_ne_peut_plus_se_connecter(): void
    {
        $membre = Utilisateur::create([
            'nom' => 'Suspendu',
            'email' => 'suspendu@test.fr',
            'mot_de_passe' => 'motdepasse',
            'est_suspendu' => true,
        ]);

        $this->post(route('connexion'), ['email' => 'suspendu@test.fr', 'mot_de_passe' => 'motdepasse'])
            ->assertSessionHasErrors('email');
    }

    public function test_signalement_avis(): void
    {
        $admin = $this->membre(['role' => 'administrateur']);
        $membre = $this->membre();
        $autre = $this->autreMembre();

        $demande = DemandeEchange::firstOrFail();

        $avis = Avis::create([
            'demande_echange_id' => $demande->id,
            'auteur_id' => $admin->id,
            'cible_id' => $membre->id,
            'note' => 2,
            'commentaire' => 'Avis à signaler',
        ]);

        $this->actingAs($autre)->patch(route('avis.signaler', $avis))->assertForbidden();
        $this->actingAs($membre)->patch(route('avis.signaler', $avis))->assertRedirect();
        $this->assertTrue((bool) $avis->fresh()->est_signale);
    }
}
