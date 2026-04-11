<?php

namespace App\Http\Controllers;
use Illuminate\Validation\Rule;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

use App\Models\Employe;
use App\Models\Local;
use App\Models\Message;
use App\Models\User;


class EmployeController extends Controller
{
    public function creer_employe()
{
    
    
    return view('/');
}

public function profil()
{
    
    
    return view('profil');
}




// ------- MESSAGERIE--------------
public function message()
{
    // Récupérer les messages envoyés par l'employé
    $messages = auth()->user()->messagesSent;

    // Récupérer les destinataires disponibles
    $destinataires = User::all(['id', 'name']);

    return view('message', compact('messages', 'destinataires'));
}



public function create()
{
    return view('employes.create');
}


public function store_message(Request $request)
{
    $employeId = session('employe_id');

   // Valider les données du formulaire
   $request->validate([
       'destinataire_id' => 'required',
       'contenu' => 'required',
   ]);

   // Créer le message
   Message::create([
       'expediteur_id' => $employeId,
       'destinataire_id' => $request->destinataire_id,
       'contenu' => $request->contenu,
   ]);

   // Rediriger avec un message de succès
   return redirect()->back();
}



}