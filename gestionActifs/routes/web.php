<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use Illuminate\Auth\Middleware\Authenticate;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\AccueilController;
use App\Http\Controllers\ActifController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\EmployeController;
use App\Http\Controllers\LocalController;
use App\Http\Controllers\EntretienActifController;
use App\Http\Controllers\AffectationController;
use App\Http\Controllers\InstallationController;

//------------------------------------------------------------------------------


//----- LOGIN ---------
Route::get('/login', [AuthController::class, 'login'])->name('auth.login');
Route::post('/login/traitement', [AuthController::class, 'dologin']);
//----- FORGOT PASSWORD ------
Route::get('/forgot_password', [AuthController::class, 'forgot_password'])->name('auth.forgot-password');
Route::post('/forgot_password/traitement', [AuthController::class, 'forgot_password_traitement'])->name('forgot_password_traitement');
Route::get('/reset_password', [AuthController::class, 'reset_password'])->name('auth.reset-password');
Route::post('/reset_password/traitement', [AuthController::class, 'reset_password_traitement'])->name('reset_password_traitement');






Route::middleware('auth')->group(function () {

    //------ LOG OUT ------
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/changer_mdp', [AuthController::class, 'changer_mdp'])->name('auth.changer_mdp');
Route::post('/changer_mdp/traitement', [AuthController::class, 'changer_mdp_traitement'])->name('auth.changer_mdp_traitement');

//------ USERS -------
Route::get('/users', [UserController::class, 'index'])->name('users.index');
Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
Route::post('/users/created', [UserController::class, 'store'])->name('users_store');
Route::get('/users/{id}', [UserController::class, 'show'])->name('users.show');
Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
Route::post('/users/update', [UserController::class, 'update'])->name('users.update');
Route::post('/users/delete/{id}', [UserController::class, 'destroy'])->name('users.destroy');
//CONFIRMATION LECTURE MSG
Route::post('/messages/{messageId}/confirmation', [UserController::class, 'confirmation_lecture'])->name('messages.markAsRead');


//----- ACTIVITES LOG ----
Route::get('/historique', [LogController::class, 'index'])->name('rapport.historique.historique');


// ---  ACCUEIL  ---
Route::get('/', [AccueilController::class, 'index'])->name('layouts.index');
Route::get('/profile', [AccueilController::class, 'profil'])->name('partials.header');


// ---  ACTIF  ---
Route::get('/creer_actif', [ActifController::class, 'creer_actif'])->name('actif/creer');
Route::get('/afficher_actif', [ActifController::class, 'index'])->name('actif/afficher');
Route::get('/details_actif/{id}', [ActifController::class, 'details'])->name('actif/details');
Route::get('/modifier_actif/{id}', [ActifController::class, 'index2'])->name('actif/modifier');
Route::get('/rechercher_actif', [ActifController::class, 'rechercher_actif'])->name('actif/rechercher');
Route::post('/supprimer_actif/{id}', [ActifController::class, 'destroy'])->name('actif.destroy');
Route::post('/suppr_actif/{id}', [ActifController::class, 'destroy_rechercher'])->name('actif.destroy_rechercher');
Route::post('/modifier_actif/traitement', [ActifController::class, 'modifier_actif_traitement'])->name('modifier_actif_traitement');
Route::post('/actif/traitement', [ActifController::class, 'ajouter_actif_traitement'])->name('ajouter_actif_traitement');
Route::get('/actif/affectation/{id}', [ActifController::class, 'affecter_a'])->name('actif.affecter');
Route::get('/actif/entretien/{id}', [ActifController::class, 'effectuer_entretien'])->name('actif.entretien');



// ---  INVENTAIRES ACTIF  ---
Route::get('/start', [ActifController::class, 'start'])->name('rapport/inventaire/start');
Route::get('/choisir_Rapport', [ActifController::class, 'page_une'])->name('rapport/inventaire/page_une');
Route::get('/valeur_totale', [ActifController::class, 'calculerValeurTotale'])->name('actif.valeur_totale');
Route::get('/quantite_totale', [ActifController::class, 'calculerQuantiteTotale'])->name('actif.quantite_totale');
Route::get('/actifs/mauvais-etat',  [ActifController::class, 'mauvaisEtat'])->name('actifs.mauvais-etat');
Route::get('/actifs/perdu',  [ActifController::class, 'perdu'])->name('actifs.perdu');
Route::get('/actifs/obsolete',  [ActifController::class, 'obsolete'])->name('actifs.obsolete');
Route::get('/actifs/affecter',  [ActifController::class, 'affecter'])->name('actifs.affecter');
Route::get('/actifs/entretien',  [EntretienActifController::class, 'entretien'])->name('actifs.entretien');


//--- INVENTAIRES LOCAUX ----
Route::get('/start_local', [LocalController::class, 'start_local'])->name('rapport/local/start');
Route::get('/choisir_Rapport_local', [LocalController::class, 'page_une'])->name('rapport/local/page_une');
Route::get('/quantite_totale_local', [LocalController::class, 'calculerQuantiteTotale'])->name('local.qte_totale');
Route::get('/locaux/defectueux',  [LocalController::class, 'defectueux'])->name('local.defectueux');
Route::get('/locaux/maintenance',  [LocalController::class, 'en_maintenance'])->name('local.maintenance');
Route::get('/locaux/repeindre',  [LocalController::class, 'a_repeindre'])->name('local.repeindre');
Route::get('/locaux/hors_service',  [LocalController::class, 'hors_service'])->name('local.hors_service');
Route::get('/locaux/reserve',  [LocalController::class, 'reserve'])->name('local.reserve');


// ---  CATEGORIE  ---
Route::get('/creer_categorie', [CategorieController::class, 'creer_categorie'])->name('categorie/creer');
Route::get('/afficher_categorie', [CategorieController::class, 'index'])->name('categorie/afficher');
Route::get('/details_categorie/{id}', [CategorieController::class, 'details'])->name('categorie/details');
Route::get('/modifier_categorie/{id}', [CategorieController::class, 'index2'])->name('categorie/modifier');
Route::get('/rechercher_categorie', [CategorieController::class, 'rechercher_categorie'])->name('categorie/rechercher');
Route::post('/supprimer_categorie/{id}', [CategorieController::class, 'destroy'])->name('categorie.destroy');
Route::post('/suppr_categorie/{id}', [CategorieController::class, 'destroy_rechercher'])->name('categorie.destroy_rechercher');
Route::post('/modifier_categorie/traitement', [CategorieController::class, 'modifier_categorie_traitement'])->name('modifier_categorie_traitement');
Route::post('/categorie/traitement', [CategorieController::class, 'ajouter_categorie_traitement'])->name('ajouter_categorie_traitement');


// ---  EMPLOYE  ---
Route::get('/creer_employe', [EmployeController::class, 'creer_employe'])->name('employe/creer');
Route::get('/afficher_employe', [EmployeController::class, 'index'])->name('employe/afficher');
Route::get('/details_employe/{id}', [EmployeController::class, 'details'])->name('employe/details');
Route::get('/modifier_employe/{id}', [EmployeController::class, 'index2'])->name('employe/modifier');
Route::get('/rechercher_employe', [EmployeController::class, 'rechercher_employe'])->name('employe/rechercher');
Route::post('/supprimer_employe/{id}', [EmployeController::class, 'destroy'])->name('employe.destroy');
Route::post('/suppr_employe/{id}', [EmployeController::class, 'destroy_rechercher'])->name('employe.destroy_rechercher');
Route::post('/modifier_employe/traitement', [EmployeController::class, 'modifier_employe_traitement'])->name('modifier_employe_traitement');
Route::post('/employe/traitement', [EmployeController::class, 'ajouter_employe_traitement'])->name('ajouter_employe_traitement');
Route::get('/employe/affecter/{id}', [EmployeController::class, 'affecter'])->name('employe.affecter');
Route::get('/employe/message/{id}', [EmployeController::class, 'employe_message'])->name('employe.message');

Route::get('/message',  [EmployeController::class, 'message'])->name('message');


// ---  LOCAL  ---
Route::get('/creer_local', [LocalController::class, 'creer_local'])->name('local/creer');
Route::get('/afficher_local', [LocalController::class, 'index'])->name('local/afficher');
Route::get('/details_local/{id}', [LocalController::class, 'details'])->name('local/details');
Route::get('/modifier_local/{id}', [LocalController::class, 'index2'])->name('local/modifier');
Route::get('/rechercher_local', [LocalController::class, 'rechercher_local'])->name('local/rechercher');
Route::post('/supprimer_local/{id}', [LocalController::class, 'destroy'])->name('local.destroy');
Route::post('/suppr_local/{id}', [LocalController::class, 'destroy_rechercher'])->name('local.destroy_rechercher');
Route::post('/modifier_local/traitement', [LocalController::class, 'modifier_local_traitement'])->name('modifier_local_traitement');
Route::post('/local/traitement', [LocalController::class, 'ajouter_local_traitement'])->name('ajouter_local_traitement');


// ---  ENTRETIEN ACTIF ---
Route::get('/creer_entretienactif', [EntretienActifController::class, 'creer_entretienactif'])->name('entretienactif/creer');
Route::get('/afficher_entretienactif', [EntretienActifController::class, 'index'])->name('entretienactif/afficher');
Route::get('/details_entretienactif/{id}', [EntretienActifController::class, 'details'])->name('entretienactif/details');
Route::get('/modifier_entretienactif/{id}', [EntretienActifController::class, 'index2'])->name('entretienactif/modifier');
Route::get('/rechercher_entretienactif', [EntretienActifController::class, 'rechercher_entretienactif'])->name('entretienactif/rechercher');
Route::post('/supprimer_entretienactif/{id}', [EntretienActifController::class, 'destroy'])->name('entretienactif.destroy');
Route::post('/suppr_entretienactif/{id}', [EntretienActifController::class, 'destroy_rechercher'])->name('entretienactif.destroy_rechercher');
Route::post('/modifier_entretienactif/traitement', [EntretienActifController::class, 'modifier_entretienactif_traitement'])->name('modifier_entretienactif_traitement');
Route::post('/entretienactif/traitement', [EntretienActifController::class, 'ajouter_entretienactif_traitement'])->name('ajouter_entretienactif_traitement');


// ---- AFFECTATION ----
Route::get('/creer_affectation', [AffectationController::class, 'creer_affectation'])->name('affectation/creer');
Route::get('/afficher_affectation', [AffectationController::class, 'index'])->name('affectation/afficher');
Route::get('/details_affectation/{id}', [AffectationController::class, 'details'])->name('affectation/details');
Route::get('/modifier_affectation/{id}', [AffectationController::class, 'index2'])->name('affectation/modifier');
Route::get('/rechercher_affectation', [AffectationController::class, 'rechercher_affectation'])->name('affectation/rechercher');
Route::post('/supprimer_affectation/{id}', [AffectationController::class, 'destroy'])->name('affectation.destroy');
Route::post('/suppr_affectation/{id}', [AffectationController::class, 'destroy_rechercher'])->name('affectation.destroy_rechercher');
Route::post('/modifier_affectation/traitement', [AffectationController::class, 'modifier_affectation_traitement'])->name('modifier_affectation_traitement');
Route::post('/affectation/traitement', [AffectationController::class, 'ajouter_affectation_traitement'])->name('ajouter_affectation_traitement');


//----- INSTALLATION ----
Route::get('/creer_installation', [InstallationController::class, 'creer_installation'])->name('installation/creer');
Route::get('/afficher_installation', [InstallationController::class, 'index'])->name('installation/afficher');
Route::get('/details_installation/{id}', [InstallationController::class, 'details'])->name('installation/details');
Route::get('/modifier_installation/{id}', [InstallationController::class, 'index2'])->name('installation/modifier');
Route::get('/rechercher_installation', [InstallationController::class, 'rechercher_installation'])->name('installation/rechercher');
Route::post('/supprimer_installation/{id}', [InstallationController::class, 'destroy'])->name('installation.destroy');
Route::post('/suppr_installation/{id}', [InstallationController::class, 'destroy_rechercher'])->name('installation.destroy_rechercher');
Route::post('/modifier_installation/traitement', [InstallationController::class, 'modifier_installation_traitement'])->name('modifier_installation_traitement');
Route::post('/installation/traitement', [InstallationController::class, 'ajouter_installation_traitement'])->name('ajouter_installation_traitement');

});