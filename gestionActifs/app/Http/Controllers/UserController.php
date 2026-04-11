<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

use App\Models\User;
use App\Models\Message;

class UserController extends Controller
{
     // Afficher la liste des utilisateurs
     public function index()
     {
         $users = User::all();
 
         return view('users.index', compact('users'));
     }
 
     // Afficher le formulaire de création d'un nouvel utilisateur
     public function create()
     {
         return view('users.create');
     }
 
     // Enregistrer un nouvel utilisateur dans la base de données
     public function store(Request $request)

     {
         $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users', // Vérifier que l'e-mail est unique dans la table "users"
            'role' => 'required',
            'password' => 'required'

        ]);

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;
        $user->password = Hash::make($request->password); // Crypter le mot de passe
        $user->save();
     
         // Rediriger l'utilisateur vers la liste des utilisateurs avec un message de succès
         return redirect('/users')->with('status', 'Utilisateur créé avec succès');
     }
     
 
     // Afficher les détails d'un utilisateur spécifique
     public function show(User $user)
     {
         return view('users.show', compact('user'));
     }
 
     // Afficher le formulaire d'édition d'un utilisateur spécifique
     public function edit($user)
     {
         $user = User::findOrFail($user);
         return view('users.edit', compact('user'));
     }
     
 
 
 
     // Mettre à jour les informations d'un utilisateur spécifique dans la base de données
     public function update(Request $request)
     {
         $request->validate([
            
             'name' => 'required',
             'role' => 'required',
             'email' => 'required|email|unique:users,email,' . $request->id
         ]);
     
         $user = User::find($request->id);
         $user->name = $request->name;
         $user->role = $request->role;
         $user->email = $request->email;
         $user->update();
     
         return redirect('/users')->with('status', 'Utilisateur mis à jour avec succès.');
     }
     
 
     // Supprimer un utilisateur spécifique de la base de données
     public function destroy($id)
     {
        $user = User::findOrFail($id);
        $user->delete();

        return back()->with('status', 'Utilisateur supprimé avec succès');
     }


     // CONFIRMATION DE LECTURE MESSAGES
     public function confirmation_lecture($messageId)
{
    // Récupérer le message à partir de l'ID
    $message = Message::findOrFail($messageId);

    // Marquer le message comme lu
    $message->lu = true;
    $message->save();

    // RELATION EXPEDITEUR MESSAGE DANS LE MODELE MESSAGE
    $employe = $message->expediteur;
    // Envoyez la confirmation à l'employé

    // Rediriger vers la page des messages
    return redirect()->back()->with('status', 'Lu');
}


}
