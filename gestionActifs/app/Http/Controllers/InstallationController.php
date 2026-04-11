<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Actif;
use App\Models\Local;
use App\Models\Installation;

class InstallationController extends Controller
{
    public function creer_installation()
    {
        $actifs = Actif::all(); // Récupérer toutes les catégories depuis le modèle actif
        $locals = Local::all(); // Récupérer tous les fournisseurs depuis le modèle local
        
        return view('installation/creer', compact('actifs', 'locals'));
    }
    
        //CREER installation
        public function ajouter_installation_traitement(Request $request)
        {
            $request->validate([
                'date_instale' => 'required',
                'date_desinstale' => 'required',
                'id_actif' => 'required',
                'id_local' => 'required'
    
            ]);

            $id_actif = $request->id_actif;
    $id_local = $request->id_local;

    // Vérifier si le local a déjà une installation pour cet actif
    $existingInstallation = Installation::where('id_local', $id_local)->where('id_actif', $id_actif)->first();
    if ($existingInstallation) {
        return redirect('/creer_installation')->with('error', 'Cet actif est déjà installé dans ce local');
    }

    // Vérifier si l'actif est déjà installé à un autre local
    $existingInstallation = Installation::where('id_actif', $id_actif)->first();
    if ($existingInstallation) {
        return redirect('/creer_installation')->with('error', 'Actif déjà installé dans un autre local');
    }
    
            $installation = new installation();
            $installation->date_instale = $request->date_instale;
            $installation->date_desinstale = $request->date_desinstale;
            $installation->id_actif = $request->id_actif;
            $installation->id_local = $request->id_local;
            $installation->save();
    
            return redirect('/creer_installation')->with('status', 'Installation créée');
        }
    
    
        //FONCTION POUR AFFICHER LA LISTE DES installationS
        public function index(Request $request){
            
            $installations = installation::paginate(10); // Paginer les résultats, en affichant 10 éléments par page
    
            return view('installation/afficher', compact('installations'));  /*  AFFICHER DONNEES TABLE installation */
        }
    
    
        //AFFICHER UNE installation SPECIFIQUE
        public function details($id){
            $installation = installation::find($id);
            return view('installation/details', compact('installation'));
        }
    
    
        //MODIFIER LES installationS
        public function index2($id)
    {
        $installations = installation::find($id);
        $actifs = Actif::all();
        $locals = Local::all(); 
    
        return view('installation/modifier', compact('installations', 'locals', 'actifs'));
    }
    
        public function modifier_installation_traitement(Request $request){
            $request->validate([
                'date_instale' => 'required',
                'date_desinstale' => 'required',
                'id_actif' => 'required',
                'id_local' => 'required'
            ]);

    //         $id_actif = $request->id_actif;
    // $id_local = $request->id_local;

    // // Vérifier si le local a déjà une installation pour cet actif
    // $existingInstallation = Installation::where('id_local', $id_local)->where('id_actif', $id_actif)->first();
    // if ($existingInstallation) {
    //     return redirect('/creer_installation')->with('error', 'Cet actif est déjà installé dans ce local');
    // }

    // // Vérifier si l'actif est déjà installé à un autre local
    // $existingInstallation = Installation::where('id_actif', $id_actif)->first();
    // if ($existingInstallation) {
    //     return redirect('/creer_installation')->with('error', 'Actif déjà installé dans un autre local');
    // }
    
            $installation = installation::find($request->id);
            $installation->date_instale = $request->date_instale;
            $installation->date_desinstale = $request->date_desinstale;
            $installation->id_actif = $request->id_actif;
            $installation->id_local = $request->id_local;
            $installation->update();
    
            return redirect('/afficher_installation')->with('status', 'Installation modifiée');
        }
    
    
        public function rechercher_installation(Request $request)
    {
        $query = $request->input('q');
        // Effectuez votre logique de recherche en utilisant le paramètre $query
        // ...
    
        $installations = installation::where('id', 'LIKE', '%'.$query.'%')
                                ->orWhere('date_instale', 'LIKE', '%'.$query.'%')
                                ->orWhere('date_desinstale', 'LIKE', '%'.$query.'%')
                                ->orWhere('id_actif', 'LIKE', '%'.$query.'%')
                                ->orWhere('id_local', 'LIKE', '%'.$query.'%')
                                ->orWhere('created_at', 'LIKE', '%'.$query.'%')
                                ->get();
    
        // Renvoyer la vue des résultats de la recherche sous forme de HTML partiel
        return view('partials.installations_table', ['installations' => $installations])->render();
    }
    
    
        //SUPPRIMER DANS LA LISTE
        public function destroy($id)
        {
            $installation = installation::findOrFail($id);
            $installation->delete();
    
            return back()->with('status', 'Installation supprimée');
        }
    
        
        //SUPPRIMER APRES AVOIR RECHERCHER
        public function destroy_rechercher($id)
        {
            $installation = installation::findOrFail($id);
            $installation->delete();
    
            return back()->with('status', 'Installation supprimée');
        }
      
    }
    