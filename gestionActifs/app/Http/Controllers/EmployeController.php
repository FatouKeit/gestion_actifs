<?php

namespace App\Http\Controllers;
use Illuminate\Validation\Rule;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

use App\Models\Employe;
use App\Models\Local;
use App\Models\User;
use App\Models\Message;
use App\Models\Actif;
use App\Models\Affectation;

class EmployeController extends Controller
{
    public function creer_employe()
{
    $locals = Local::all(); // Récupérer tous les locaux depuis le modèle Local
    
    return view('employe/creer', compact('locals'));
}

    //CREER employe
    public function ajouter_employe_traitement(Request $request)
    {
        $messages = [
            'required' => 'Le champ :attribute est obligatoire.',
            'email' => 'L\'adresse email doit être valide.',
            'unique' => 'Le champ :attribute existe déjà.',
            'numeric' => 'Le champ :attribute doit être numérique.',
            'tel.regex' => 'Le numéro de téléphone doit être un nombre positif sans espaces ni caractères spéciaux.',
            'email.unique' => 'Cet e-mail est déjà utilisé par un autre employé.',
            'tel.unique' => 'Ce numéro de téléphone est déjà utilisé par un autre employé.'
            
        ];
    
        $request->validate([
            'nom' => 'required',
            'prenom' => 'required',
            'password' => 'required|max:8',
            'email' => 'required|email|unique:employes',
            'tel' => [
                'required',
                'regex:/^\+?[0-9]{8}$/',
                'min:8',
                Rule::unique('employes')->where(function ($query) use ($request) {
                    return $query->where('tel', $request->tel)->where('email', '!=', $request->email);
                })
            ],
            'adresse' => 'required',
            'id_local' => 'required'
        ], $messages);

        $employe = new employe();
        $employe->nom = $request->nom;
        $employe->prenom = $request->prenom;
        $employe->email = $request->email;
        $employe->tel = $request->tel;
        $employe->adresse = $request->adresse;
        $employe->password = Hash::make($request->password); // Crypter le mot de passe
        $employe->id_local = $request->id_local;
        $employe->save();

        return redirect('/creer_employe')->with('status', 'Employe créé');
    }


    //FONCTION POUR AFFICHER LA LISTE DES employeS
    public function index(Request $request){
        
        $employes = employe::paginate(10); // Paginer les résultats, en affichant 10 éléments par page

        return view('employe/afficher', compact('employes'));  /*  AFFICHER DONNEES TABLE employe */
    }


    //AFFICHER UN employe SPECIFIQUE
    public function details($id){
        $employe = employe::find($id);
        return view('employe/details', compact('employe'));
    }


    //MODIFIER LES employeS
    public function index2($id)
{
    $employes = employe::find($id);
    $locals = Local::all();

    return view('employe/modifier', compact('employes','locals'));
}

public function modifier_employe_traitement(Request $request)
{
    $messages = [
        'required' => 'Le champ :attribute est obligatoire.',
        'email' => 'L\'adresse email doit être valide.',
        'unique' => 'Le champ :attribute existe déjà.',
        'numeric' => 'Le champ :attribute doit être numérique.',
        'tel.regex' => 'Le numéro de téléphone doit être un nombre positif sans espaces ni caractères spéciaux.',
        'email.unique' => 'Cet e-mail est déjà utilisé par un autre employé.',
        'tel.unique' => 'Ce numéro de téléphone est déjà utilisé par un autre employé.'
    ];

    $request->validate([
        'nom' => 'required',
        'prenom' => 'required',
       
        'email' => 'required|email|unique:employes,email,' . $request->id,
        'tel' => [
            'required',
            'regex:/^\+?[0-9]{8}$/',
            'min:8',
            Rule::unique('employes')->where(function ($query) use ($request) {
                return $query->where('tel', $request->tel)->where('email', '!=', $request->email);
            })->ignore($request->id)
        ],
        'adresse' => 'required',
        'id_local' => 'required'
    ], $messages);

    $employe = employe::find($request->id);

    if ($employe) {
        // Vérifier et mettre à jour les champs modifiés individuellement
        if ($employe->nom !== $request->nom) {
            $employe->nom = $request->nom;
        }

        if ($employe->prenom !== $request->prenom) {
            $employe->prenom = $request->prenom;
        }

        if ($employe->email !== $request->email) {
            $employe->email = $request->email;
        }

        if ($employe->tel !== $request->tel) {
            $employe->tel = $request->tel;
        }

        if ($employe->adresse !== $request->adresse) {
            $employe->adresse = $request->adresse;
        }

        if ($employe->id_local !== $request->id_local) {
            $employe->id_local = $request->id_local;
        }

        $employe->update();

        return redirect('/afficher_employe')->with('status', 'Employé modifié');
    }

    return redirect('/afficher_employe')->with('error', 'Employé non trouvé');
}


    public function rechercher_employe(Request $request)
{
    $query = $request->input('q');
    // Effectuez votre logique de recherche en utilisant le paramètre $query
    // ...

    $employes = employe::where('id', 'LIKE', '%'.$query.'%')
                            ->orWhere('nom', 'LIKE', '%'.$query.'%')
                            ->orWhere('prenom', 'LIKE', '%'.$query.'%')
                            ->orWhere('email', 'LIKE', '%'.$query.'%')
                            ->orWhere('tel', 'LIKE', '%'.$query.'%')
                            ->orWhere('adresse', 'LIKE', '%'.$query.'%')
                            ->orWhere('id_local', 'LIKE', '%'.$query.'%')
                            ->orWhere('created_at', 'LIKE', '%'.$query.'%')
                            ->get();

    // Renvoyer la vue des résultats de la recherche sous forme de HTML partiel
    return view('partials.employes_table', ['employes' => $employes])->render();
}


    //SUPPRIMER DANS LA LISTE
    public function destroy($id)
    {
        $employe = employe::findOrFail($id);
        $employe->delete();

        return back()->with('status', 'Employe supprimé');
    }

    
    //SUPPRIMER APRES AVOIR RECHERCHER
    public function destroy_rechercher($id)
    {
        $employe = employe::findOrFail($id);
        $employe->delete();

        return back()->with('status', 'Employe supprimé');
    }

    // AFFECTER ACTIF
    public function affecter($id)
 {
     $employe = Employe::findOrFail($id);
     $actifs = Actif::whereDoesntHave('affectation')->get();
 
     // Actif non affecté, afficher la vue normalement
     return view('employe.affecter', compact('employe', 'actifs'));
 }


    // MESSAGE CONCERNANT 1 SEUL EMPLOYE
    public function employe_message($id)
    {
        $employe = Employe::findOrFail($id);
        $messages = Message::where('expediteur_id', $id)->get();
    
        $aucunMessage = $messages->isEmpty();
    
        return view('employe.message', compact('employe', 'messages', 'aucunMessage'));
    }
    
 


    // PAGE MESSAGE DES EMPLOYES
    public function message()
{
    // Récupérer l'utilisateur connecté
    $user = auth()->user();

    // Récupérer les messages des employés pour l'utilisateur connecté
    $messages = Message::where('destinataire_id', $user->id)
        ->with('expediteur')
        ->orderBy('created_at', 'desc')
        ->get();

    return view('message', compact('messages'));
}


}
