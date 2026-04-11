<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Models\User;
use App\Mail\ResetPasswordMail;


class AuthController extends Controller
{
    public function login(){
        return view('auth.login');
    }

    public function dologin(Request $request)
{
    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {
        // L'authentification a réussi

        // Récupérer l'utilisateur connecté
        $user = Auth::user();

        // Accéder aux informations de l'utilisateur
        $userId = $user->id;
        $userName = $user->name;
        $userEmail = $user->email;
        $userRole = $user->role;
        
        // Enregistrer les informations dans la session
        session(['user_id' => $userId]);
        session(['user_name' => $userName]);
        session(['user_email' => $userEmail]);
        session(['user_role' => $userRole]);

        return redirect()->intended('/');
    } else {
        // L'authentification a échoué
        return redirect()->back()->with('error', 'Email ou mot de passe incorrect');
    }
}


public function logout()
{
    session::flush();
    Cache::flush();
    Auth::logout();

    return redirect()->route('auth.login');
}


public function forgot_password(){
    
    return view('auth.forgot-password');
}

public function reset_password(){
    
    return view('auth.reset-password');
}


public function forgot_password_traitement(Request $request)
{
  
        // Récupérer l'adresse e-mail soumise par l'utilisateur
        $email = $request->input('email');
    
        // Vérifier si l'adresse e-mail existe dans la table des utilisateurs
        $user = User::where('email', $email)->first();
    
        if ($user) {
            // Générer un nouveau mot de passe aléatoire
            $newPassword = Str::random(8);
    
            // Mettre à jour le mot de passe de l'utilisateur dans la base de données
            $user->update(['password' => Hash::make($newPassword)]);
    
            // Rediriger l'utilisateur vers la page de réinitialisation du mot de passe avec le nouveau mot de passe
            return redirect()->route('auth.reset-password')->with(['email' => $email, 'newPassword' => $newPassword]);
        } else {
            // L'adresse e-mail n'est pas valide, afficher un message d'erreur
            return redirect()->back()->with('error', "Adresse e-mail invalide");
        }
}
    

    // reset_password_traitement
    public function reset_password_traitement(Request $request)
    {
       // Récupérer les données du formulaire
    $email = $request->input('email');
    $newPassword = $request->input('password');
    $confirmPassword = $request->input('confirm_password');

    // Vérifier si le mot de passe et la confirmation du mot de passe correspondent
    if ($newPassword === $confirmPassword) {
        // Récupérer l'utilisateur avec l'adresse e-mail spécifiée
        $user = User::where('email', $email)->first();

        if ($user) {
            // Mettre à jour le mot de passe de l'utilisateur dans la base de données
            $user->update(['password' => Hash::make($newPassword)]);

            // Rediriger l'utilisateur vers la page de connexion avec un message de succès
            return redirect()->route('auth.login')->with('status', "Mot de passe modifié avec succès");
        } else {
            // L'utilisateur n'existe pas, afficher un message d'erreur
            return redirect()->back()->with('error', "Adresse e-mail invalide");
        }
    } else {
        // Les mots de passe ne correspondent pas, gérer les tentatives
        $attemptCount = $request->session()->get('password_attempt_count', 0);
        $attemptCount++;

        if ($attemptCount >= 3) {
            // Trop de tentatives, rediriger vers la page forgot password avec un message d'erreur
            return redirect()->route('auth.forgot-password')->with('error', "Trop de tentatives, veuillez resoumettre la demande");
        } else {
            // Mettre à jour le compteur de tentatives et rediriger vers la même page avec un message d'erreur
            $request->session()->put('password_attempt_count', $attemptCount);
            return redirect()->back()->with('status', "Les mots de passe ne correspondent pas");
        }
    }
}    


    // MOT DE PASSE CHANGER
    public function changer_mdp(){
    
        return view('auth.changer_mdp');
    }


    // changer de mot de passe
    public function changer_mdp_traitement(Request $request){

    if ($request->password || $request->password_new || $request->password_new_confirmation) {
        // si la saisie entrée pour le champs password correspond avec le mot de passe actuel de l'utilisateur...
        $user = Auth::user();
        // si la saisie entrée pour le champs password correspond avec le mot de passe actuel de l'utilisateur...
        if (Hash::check($request->password, $user->password)) {
            // le nouveau mot de passe de l'utilisateur sera haché et remplacera l'ancien mot de passe
            $user->update(['password' => bcrypt($request->password_new)]);
            //je redirige l'utilisateur sur son compte en lui signalant que son mot de passse a été modifié
            return redirect()->route('auth.login')->with('status', "Votre mot de passe a bien été modifié! Connectez vous.");
        } else {
            //en cas d'erreur, je redirige l'utilisateur sur son compte en lui signalant qu'il y a une erreur
            return redirect()->back()->with('error', "Il y a eu une erreur lors du changement du mot de passe.");
        }
    }
}

}