<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Middleware\PreventBackHistoryMiddleware;
use Illuminate\Auth\Middleware\Authenticate;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\AccueilController;
use App\Http\Controllers\ActifController;
use App\Http\Controllers\EmployeController;
use App\Http\Controllers\EntretienActifController;

/*  ------------------------------------  */

// Route::get('/reset', function () {
//     return view('auth.reset-password');
// });

// //------------------------------------------------------------------------------


//----- LOGIN ---------
Route::get('/', [AuthController::class, 'login'])->name('login');
Route::post('/login_traitement', [AuthController::class, 'loginTraitement']);
// //----- FORGOT PASSWORD ------
// Route::get('/forgot_password', [AuthController::class, 'forgot_password'])->name('auth.forgot-password');



Route::middleware(['auth'])->group(function () {

//------ LOG OUT ------
Route::post('/deconnexion', [AuthController::class, 'deconnexion'])->name('deconnexion');

// ---  ACCUEIL  ---
Route::get('/accueil', [AccueilController::class, 'index'])->name('layouts.index');
Route::get('/details/{id}', [AccueilController::class, 'details'])->name('actif.details');
Route::get('/entretien', [EntretienActifController::class, 'entretien'])->name('entretien');
Route::get('/profil', [EmployeController::class, 'profil'])->name('profil');
Route::get('/message', [EmployeController::class, 'message'])->name('message');
Route::post('/store_message', [EmployeController::class, 'store_message'])->name('store_message');

});

