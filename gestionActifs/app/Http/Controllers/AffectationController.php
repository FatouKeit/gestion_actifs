<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Actif;
use App\Models\Employe;
use App\Models\Affectation;

class AffectationController extends Controller
{
    public function creer_affectation()
{
    $actifs = Actif::whereDoesntHave('affectation')->get();
    $employes = Employe::all();
    
    return view('affectation/creer', compact('actifs', 'employes'));
}

    
        //CREER affectation
        public function ajouter_affectation_traitement(Request $request)
        {
            $request->validate([
                'date_retour' => 'required',
                'id_actif' => 'required',
                'id_employe' => 'required'
    
            ]);
    
            $affectation = new Affectation();
            $affectation->date_retour = $request->date_retour;
            $affectation->id_actif = $request->id_actif;
            $affectation->id_employe = $request->id_employe;
            $affectation->save();

    
            return redirect('/creer_affectation')->with('status', 'Affectation créée');
        }
    
    
        //FONCTION POUR AFFICHER LA LISTE DES affectationS
        public function index(Request $request){
            
            $affectations = affectation::paginate(10); // Paginer les résultats, en affichant 10 éléments par page
    
            return view('affectation/afficher', compact('affectations'));  /*  AFFICHER DONNEES TABLE affectation */
        }
    
    
        //AFFICHER UNE affectation SPECIFIQUE
        public function details($id){
            $affectation = affectation::find($id);
            return view('affectation/details', compact('affectation'));
        }
    
    
        //MODIFIER LES affectationS
        public function index2($id)
    {
        $affectations = affectation::find($id);
        $actifs = Actif::all();
        $employes = Employe::all(); 
    
        return view('affectation/modifier', compact('affectations', 'employes', 'actifs'));
    }
    
        public function modifier_affectation_traitement(Request $request){
            $request->validate([
                'date_retour' => 'required',
                'id_actif' => 'required',
                'id_employe' => 'required'
            ]);

            $id_actif = $request->id_actif;
            $id_employe = $request->id_employe;
        
            // Vérifier si l'employé a déjà une affectation pour cet actif
            $existingAffectation = Affectation::where('id_employe', $id_employe)->where('id_actif', $id_actif)->first();
            if ($existingAffectation) {
                return redirect('/creer_affectation')->with('error', 'Cet employé a déjà une affectation pour cet actif');
            }
        
            // Vérifier si l'actif est déjà affecté à un autre employé
            $existingAffectation = Affectation::where('id_actif', $id_actif)->first();
            if ($existingAffectation) {
                return redirect('/creer_affectation')->with('error', 'Actif déjà affecté à un autre employé');
            }
    
            $affectation = affectation::find($request->id);
            $affectation->date_retour = $request->date_retour;
            $affectation->id_actif = $request->id_actif;
            $affectation->id_employe = $request->id_employe;
            $affectation->update();
    
            return redirect('/afficher_affectation')->with('status', 'Affectation modifiée');
        }
    
    
        public function rechercher_affectation(Request $request)
    {
        $query = $request->input('q');
        // Effectuez votre logique de recherche en utilisant le paramètre $query
        // ...
    
        $affectations = affectation::where('id', 'LIKE', '%'.$query.'%')
                                ->orWhere('date_retour', 'LIKE', '%'.$query.'%')
                                ->orWhere('id_actif', 'LIKE', '%'.$query.'%')
                                ->orWhere('id_employe', 'LIKE', '%'.$query.'%')
                                ->orWhere('created_at', 'LIKE', '%'.$query.'%')
                                ->get();
    
        // Renvoyer la vue des résultats de la recherche sous forme de HTML partiel
        return view('partials.affectations_table', ['affectations' => $affectations])->render();
    }
    
    
        //SUPPRIMER DANS LA LISTE
        public function destroy($id)
        {
            $affectation = affectation::findOrFail($id);
            $affectation->delete();
    
            return back()->with('status', 'Affectation supprimée');
        }
    
        
        //SUPPRIMER APRES AVOIR RECHERCHER
        public function destroy_rechercher($id)
        {
            $affectation = affectation::findOrFail($id);
            $affectation->delete();
    
            return back()->with('status', 'Affectation supprimée');
        }
      
    }
    