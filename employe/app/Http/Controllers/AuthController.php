<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Http\Response;

use App\Models\Employe;
use App\Models\Local;

class AuthController extends Controller
{
    public function login()
    {
        return view('login');
    }


    public function loginTraitement(Request $request)
{
    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {
        // L'authentification a réussi
    
        // Récupérer l'employé connecté
        $employe = Employe::with('local')->where('email', $credentials['email'])->first();
    
        // Accéder aux informations de l'employé
        $employeId = $employe->id;
        $employeName = $employe->nom;
        $employePrenom = $employe->prenom;
        $employeEmail = $employe->email;
        $employeTel = $employe->tel;
        $employeAdresse = $employe->adresse;
        $employeService = $employe->local->libelle;
        
        // Enregistrer les informations dans la session
        session(['employe_id' => $employeId]);
        session(['employe_name' => $employeName]);
        session(['employe_prenom' => $employePrenom]);
        session(['employe_email' => $employeEmail]);
        session(['employe_tel' => $employeTel]);
        session(['employe_adresse' => $employeAdresse]);
        session(['employe_service_libelle' => $employeService]);

        return redirect()->intended('/accueil');
    } else {
        // L'authentification a échoué
        return redirect()->back()->with('error', 'Identifiants incorrects');
    }
}

        public function deconnexion()
        {
            // Supprimer les données de session pour l'employé
        session()->forget('employe_id');
        session()->forget('employe_name');
        session()->forget('employe_prenom');
        session()->forget('employe_email');
        session()->forget('employe_tel');
        session()->forget('employe_adresse');
        session()->forget('employe_service_libelle');

// Déconnecter l'employé
        Auth::logout();

// Rediriger l'employé vers la page de connexion
        return redirect()->route('login')->with('status', 'Vous avez été déconnecté.');
     
    }
}
