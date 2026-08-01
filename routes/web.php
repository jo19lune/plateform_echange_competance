<?php

use App\Http\Controllers\AccueilController;
use App\Http\Controllers\Admin\AvisController as AdminAvisController;
use App\Http\Controllers\Admin\CategorieController as AdminCategorieController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UtilisateurController as AdminUtilisateurController;
use App\Http\Controllers\AnnuaireController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AvisController;
use App\Http\Controllers\CompetenceController;
use App\Http\Controllers\DemandeEchangeController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\MotDePasseController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfilController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes publiques
|--------------------------------------------------------------------------
*/
Route::get('/', [AccueilController::class, 'index'])->name('accueil');
Route::get('/annuaire', [AnnuaireController::class, 'index'])->name('annuaire.index');
Route::get('/annuaire/categorie/{categorie}', [AnnuaireController::class, 'parCategorie'])->name('annuaire.categorie');
Route::get('/membres/{utilisateur}', [ProfilController::class, 'afficher'])->name('profils.afficher');

/*
|--------------------------------------------------------------------------
| Authentification
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/inscription', [AuthController::class, 'formulaireInscription'])->name('inscription.formulaire');
    Route::post('/inscription', [AuthController::class, 'inscription'])->name('inscription');
    Route::get('/connexion', [AuthController::class, 'formulaireConnexion'])->name('connexion.formulaire');
    Route::post('/connexion', [AuthController::class, 'connexion'])->name('connexion');

    Route::get('/mot-de-passe/oublie', [MotDePasseController::class, 'formulaireDemande'])->name('mot-de-passe.demander');
    Route::post('/mot-de-passe/oublie', [MotDePasseController::class, 'demander'])->name('mot-de-passe.envoyer');
    Route::get('/mot-de-passe/reinitialiser/{token}', [MotDePasseController::class, 'formulaireReinitialisation'])->name('mot-de-passe.reinitialiser');
    Route::post('/mot-de-passe/reinitialiser', [MotDePasseController::class, 'reinitialiser'])->name('mot-de-passe.reinitialiser.envoyer');
});

Route::post('/deconnexion', [AuthController::class, 'deconnexion'])->middleware('auth')->name('deconnexion');

/*
|--------------------------------------------------------------------------
| Routes membres connectés
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/mon-profil', [ProfilController::class, 'modifier'])->name('profils.modifier');
    Route::put('/mon-profil', [ProfilController::class, 'mettreAJour'])->name('profils.mettre-a-jour');

    Route::get('/mes-competences/{type?}', [CompetenceController::class, 'mesCompetences'])->whereIn('type', ['offre', 'besoin'])->name('competences.mes-competences');
    Route::get('/competences/creer', [CompetenceController::class, 'creer'])->name('competences.creer');
    Route::post('/competences', [CompetenceController::class, 'stocker'])->name('competences.stocker');
    Route::get('/competences/{competence}/modifier', [CompetenceController::class, 'modifier'])->name('competences.modifier');
    Route::put('/competences/{competence}', [CompetenceController::class, 'mettreAJour'])->name('competences.mettre-a-jour');
    Route::delete('/competences/{competence}', [CompetenceController::class, 'supprimer'])->name('competences.supprimer');

    Route::get('/demandes-echange', [DemandeEchangeController::class, 'index'])->name('demandes.index');
    Route::post('/demandes-echange', [DemandeEchangeController::class, 'stocker'])->name('demandes.stocker');
    Route::patch('/demandes-echange/{demande}/repondre/{decision}', [DemandeEchangeController::class, 'repondre'])->whereIn('decision', ['accepter', 'refuser'])->name('demandes.repondre');
    Route::patch('/demandes-echange/{demande}/terminer', [DemandeEchangeController::class, 'terminer'])->name('demandes.terminer');

    Route::get('/messagerie', [MessageController::class, 'index'])->name('messages.index');
    Route::get('/messagerie/{demande}', [MessageController::class, 'afficher'])->name('messages.afficher');
    Route::post('/messagerie/{demande}', [MessageController::class, 'envoyer'])->name('messages.envoyer');

    Route::get('/echange/{demande}/avis', [AvisController::class, 'formulaire'])->name('avis.creer');
    Route::post('/avis', [AvisController::class, 'stocker'])->name('avis.stocker');
    Route::patch('/avis/{avis}/signaler', [AvisController::class, 'signaler'])->name('avis.signaler');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/lues', [NotificationController::class, 'marquerLues'])->name('notifications.marquer-lues');
    Route::get('/notifications/{id}', [NotificationController::class, 'marquerLue'])->name('notifications.marquer-lue');
});

/*
|--------------------------------------------------------------------------
| Administration
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'administrateur'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/categories', [AdminCategorieController::class, 'index'])->name('categories.index');
    Route::post('/categories', [AdminCategorieController::class, 'stocker'])->name('categories.stocker');
    Route::put('/categories/{categorie}', [AdminCategorieController::class, 'mettreAJour'])->name('categories.mettre-a-jour');
    Route::delete('/categories/{categorie}', [AdminCategorieController::class, 'supprimer'])->name('categories.supprimer');

    Route::get('/utilisateurs', [AdminUtilisateurController::class, 'index'])->name('utilisateurs.index');
    Route::patch('/utilisateurs/{utilisateur}/suspendre', [AdminUtilisateurController::class, 'suspendre'])->name('utilisateurs.suspendre');
    Route::patch('/utilisateurs/{utilisateur}/retablir', [AdminUtilisateurController::class, 'retablir'])->name('utilisateurs.retablir');
    Route::delete('/utilisateurs/{utilisateur}', [AdminUtilisateurController::class, 'supprimer'])->name('utilisateurs.supprimer');

    Route::get('/avis', [AdminAvisController::class, 'index'])->name('avis.index');
    Route::delete('/avis/{avis}', [AdminAvisController::class, 'masquer'])->name('avis.masquer');
    Route::patch('/avis/{avis}/conserver', [AdminAvisController::class, 'conserver'])->name('avis.conserver');
});
