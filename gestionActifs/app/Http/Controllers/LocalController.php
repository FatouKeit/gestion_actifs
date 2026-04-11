<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Local;

class LocalController extends Controller

    {
        public function creer_local()
    {
        return view('local/creer');
    }   


    //CREER local
    public function ajouter_local_traitement(Request $request)
    {
        $request->validate([
            'libelle' => 'required',
            'description' => 'required',
            'type' => 'required',
            'etat' => 'required',
            'disponibilite' => 'required'
        ]);

        $local = new local();
        $local->libelle = $request->libelle;
        $local->description = $request->description;
        $local->type = $request->type;
        $local->etat = $request->etat;
        $local->disponibilite = $request->disponibilite;
        $local->save();

        return redirect('/creer_local')->with('status', 'local créé');
    }


    //FONCTION POUR AFFICHER LA LISTE DES localS
    public function index(Request $request){
        
        $locals = local::paginate(10); // Paginer les résultats, en affichant 10 éléments par page

        return view('local/afficher', compact('locals'));  /*  AFFICHER DONNEES TABLE local */
    }


    //AFFICHER UNE local SPECIFIQUE
    public function details($id){
        $local = local::find($id);
        return view('local/details', compact('local'));
    }


    //MODIFIER LES localS
    public function index2($id){
        $locals = Local::find($id);
        return view('local/modifier', compact('locals'));
    }

    public function modifier_local_traitement(Request $request){
        $request->validate([
            'libelle' => 'required',
            'description' => 'required',
            'type' => 'required',
            'etat' => 'required',
            'disponibilite' => 'required'
        ]);

        $local = Local::find($request->id);
        $local->libelle = $request->libelle;
        $local->description = $request->description;
        $local->type = $request->type;
        $local->etat = $request->etat;
        $local->disponibilite = $request->disponibilite;
        $local->update();

        return redirect('/afficher_local')->with('status', 'Local modifié');
    }


    public function rechercher_local(Request $request)
{
    $query = $request->input('q');
    // Effectuez votre logique de recherche en utilisant le paramètre $query
    // ...

    $locals = local::where('id', 'LIKE', '%'.$query.'%')
                            ->orWhere('id', 'LIKE', '%'.$query.'%')
                            ->orWhere('libelle', 'LIKE', '%'.$query.'%')
                            ->orWhere('description', 'LIKE', '%'.$query.'%')
                            ->orWhere('type', 'LIKE', '%'.$query.'%')
                            ->orWhere('etat', 'LIKE', '%'.$query.'%')
                            ->orWhere('disponibilite', 'LIKE', '%'.$query.'%')
                            ->orWhere('created_at', 'LIKE', '%'.$query.'%')
                            ->get();

    // Renvoyer la vue des résultats de la recherche sous forme de HTML partiel
    return view('partials.locals_table', ['locals' => $locals])->render();
}


    //SUPPRIMER DANS LA LISTE
    public function destroy($id)
    {
        $local = local::findOrFail($id);
        $local->delete();

        return back()->with('status', 'local supprimé');
    }

    
    //SUPPRIMER APRES AVOIR RECHERCHER
    public function destroy_rechercher($id)
    {
        $local = local::findOrFail($id);
        $local->delete();

        return back()->with('status', 'local supprimé');
    }

    

    // ----------INVENTAIRES -------

    public function start_local()
    {
        return view('rapport/local/start');
    }

    public function page_une()
    {
        return view('rapport/local/page_une');
    }

    // CALCULE LA QUANTITE TOTALE DES LOCAUX
public function calculerQuantiteTotale()
{
    $locals = Local::all();
    $totalQte = Local::count();

    return view('rapport/local/quantite_totale', compact('totalQte', 'locals'));
}

// Fonction pour afficher les locaux defectueux
public function defectueux()
{
    $locals = Local::where('etat', 'Défectueux')->get();
    $defectueux = $locals->count();

    return view('rapport.local.defectueux', compact('locals', 'defectueux'));
}

public function en_maintenance()
{
    $locals = Local::where('etat', 'En maintenance')->get();
    $maintenance = $locals->count();

    return view('rapport.local.en_maintenance', compact('locals', 'maintenance'));
}

public function a_repeindre()
{
    $locals = Local::where('etat', 'A repeindre')->get();
    $apeindre = $locals->count();

    return view('rapport.local.a_peindre', compact('locals', 'apeindre'));
}

public function hors_service()
{
    $locals = Local::where('etat', 'Hors service')->get();
    $horsservice = $locals->count();

    return view('rapport.local.hors_service', compact('locals', 'horsservice'));
}

public function reserve()
{
    $locals = Local::where('disponibilite', 'Reservé')->get();
    $reserve = $locals->count();

    return view('rapport.local.reserve', compact('locals', 'reserve'));
}
}
