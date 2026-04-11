<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Validator;

use Illuminate\Http\Request;
use App\Models\Actif;
use App\Models\Categorie;
use App\Models\Local;
use App\Models\Employe;
use App\Models\Affectation;

class ActifController extends Controller
{

    public function creer_actif()
{
    $categories = Categorie::all(); // Récupérer toutes les catégories depuis le modèle Categorie
    
    return view('actif/creer', compact('categories'));
}

    //CREER actif
    public function ajouter_actif_traitement(Request $request)
    {
        $request->validate([
            'libelle' => 'required',
            'fabricant' => 'required',
            'modele' => 'required',
            'qte' => 'required',
            'prix' => 'required',
            'etat' => 'required',
            'fournisseur' => 'required',
            'id_categorie' => 'required',

        ]);

        $actif = new actif();
        $actif->libelle = $request->libelle;
        $actif->fabricant = $request->fabricant;
        $actif->modele = $request->modele;
        $actif->qte = $request->qte;
        $actif->prix = $request->prix;
        $actif->etat = $request->etat;
        $actif->fournisseur = $request->fournisseur;
        $actif->id_categorie = $request->id_categorie;
        $actif->save();

        return redirect('/creer_actif')->with('status', 'Actif créé');
    }


    //FONCTION POUR AFFICHER LA LISTE DES actifS
    public function index(Request $request){
        
        $actifs = actif::paginate(10); // Paginer les résultats, en affichant 10 éléments par page

        return view('actif/afficher', compact('actifs'));  /*  AFFICHER DONNEES TABLE actif */
    }


    //AFFICHER UNE actif SPECIFIQUE
    public function details($id){
        $actif = Actif::find($id);
        $logs = $actif->logs;

        return view('actif/details', compact('actif', 'logs'));
    }


    //MODIFIER LES actifS
    public function index2($id)
{
    $actifs = Actif::find($id);
    $categories = Categorie::all();

    return view('actif/modifier', compact('actifs', 'categories'));
}

    public function modifier_actif_traitement(Request $request){
        $request->validate([
            'libelle' => 'required',
            'fabricant' => 'required',
            'modele' => 'required',
            'qte' => 'required',
            'prix' => 'required',
            'etat' => 'required',
            'fournisseur' => 'required',
            'id_categorie' => 'required',
           
        ]);

        $actif = actif::find($request->id);
        $actif->libelle = $request->libelle;
        $actif->fabricant = $request->fabricant;
        $actif->modele = $request->modele;
        $actif->qte = $request->qte;
        $actif->prix = $request->prix;
        $actif->etat = $request->etat;
        $actif->fournisseur = $request->fournisseur;
        $actif->id_categorie = $request->id_categorie;
       
        $actif->update();

        return redirect('/afficher_actif')->with('status', 'Actif modifié');
    }


    public function rechercher_actif(Request $request)
{
    $query = $request->input('q');
    // Effectuez votre logique de recherche en utilisant le paramètre $query
    // ...

    $actifs = actif::where('id', 'LIKE', '%'.$query.'%')
                            ->orWhere('libelle', 'LIKE', '%'.$query.'%')
                            ->orWhere('fabricant', 'LIKE', '%'.$query.'%')
                            ->orWhere('modele', 'LIKE', '%'.$query.'%')
                            ->orWhere('qte', 'LIKE', '%'.$query.'%')
                            ->orWhere('prix', 'LIKE', '%'.$query.'%')
                            ->orWhere('etat', 'LIKE', '%'.$query.'%')
                            ->orWhere('fournisseur', 'LIKE', '%'.$query.'%')
                            ->orWhere('id_categorie', 'LIKE', '%'.$query.'%')
                            
                            ->orWhere('created_at', 'LIKE', '%'.$query.'%')
                            ->get();

    // Renvoyer la vue des résultats de la recherche sous forme de HTML partiel
    return view('partials.actifs_table', ['actifs' => $actifs])->render();
}


    //SUPPRIMER DANS LA LISTE
    public function destroy($id)
    {
        $actif = actif::findOrFail($id);
        $actif->delete();

        return back()->with('status', 'Actif supprimé');
    }

    
    //SUPPRIMER APRES AVOIR RECHERCHER
    public function destroy_rechercher($id)
    {
        $actif = actif::findOrFail($id);
        $actif->delete();

        return back()->with('status', 'Actif supprimé');
    }


    // AFFECTER UN ACTIF
    public function affecter_a($id)
{
    $actif = Actif::findOrFail($id);
    $employes = Employe::all();

    // Vérifier si l'actif est déjà affecté
    $estDejaAffecte = Affectation::where('id_actif', $actif->id)->exists();

    if ($estDejaAffecte) {
        // Actif déjà affecté, afficher un message d'erreur
        return back()->with('error', 'Cet actif est déjà affecté.');
    }

    // Actif non affecté, afficher la vue normalement
    return view('actif.affecter', compact('actif', 'employes'));
}


 // ENTRETENIR UN ACTIF
 public function effectuer_entretien($id)
 {
     $actif = Actif::findOrFail($id);
 
     // Actif non affecté, afficher la vue normalement
     return view('actif.entretien', compact('actif'));
 }
 






// ---------INVENTAIRES----------

    public function start()
    {
        return view('rapport/inventaire/start');
    }

    public function page_une()
    {
        return view('rapport/inventaire/page_une');
    }

    // CALCULE LA VALEUR TOTALE DES ACTIFS
    public function calculerValeurTotale()
{
    $actifs = Actif::all();
    $totalValue = $actifs->sum('prix');

    return view('rapport/inventaire/valeur_totale', compact('totalValue', 'actifs'));
}

// CALCULE LA QUANTITE TOTALE DES ACTIFS
public function calculerQuantiteTotale()
{
    $actifs = Actif::all();
    $totalQte = $actifs->sum('qte');

    return view('rapport/inventaire/quantite_totale', compact('totalQte', 'actifs'));
}

public function quantiteTotale()
{
    $actifs = Actif::all();
    $totalQte = $actifs->sum('qte');

    return view('layouts.index', compact('totalQte'));
}

// Fonction pour afficher les actifs en mauvais état
public function mauvaisEtat()
{
    $actifs = Actif::where('etat', 'Mauvais')->get();
    $mauvaisEtat = $actifs->count();

    return view('rapport.inventaire.mauvais_etat', compact('actifs', 'mauvaisEtat'));
}

// Fonction pour afficher les actifs perdu
public function perdu()
{
    $actifs = Actif::where('etat', 'Perdu')->get();
    $perdu = $actifs->count();

    return view('rapport.inventaire.perdu', compact('actifs', 'perdu'));
}

// Fonction pour afficher les actifs obsolète
public function obsolete()
{
    $actifs = Actif::where('etat', 'Obsolète')->get();
    $obsolete = $actifs->count();

    return view('rapport.inventaire.obsolete', compact('actifs', 'obsolete'));
}

//Fonction pour afficher les actifs affectés
public function affecter()
{
    // Récupérer le nombre d'actifs affectés
    $nombreActifsAffectes = Affectation::count();

    // Récupérer les données des affectations avec les relations vers les employés et les actifs
    $affectations = Affectation::with('employe', 'actif')->get();

    // Passer les données à la vue
    return view('rapport.inventaire.affecter')
        ->with('nombreActifsAffectes', $nombreActifsAffectes)
        ->with('affectations', $affectations);
}


    
}
