<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EntretienActif;
use App\Models\Actif;

class EntretienActifController extends Controller
{
    public function creer_entretienactif()
    {
        $actifs = Actif::all(); // Récupérer toutes les catégories depuis le modèle Actif
    
        return view('entretienactif/creer', compact('actifs'));
    }

    // CREER entretienactif
public function ajouter_entretienactif_traitement(Request $request)
{
    $request->validate([
        'date_debut' => ['required', 'date', 'after_or_equal:today'],
        'date_fin' => ['required', 'date', 'after_or_equal:date_debut'],
        'type' => 'required',
        'tache' => 'required',
        'prix' => 'required',
        'id_actif' => 'required'
    ]);

    $entretienactif = new EntretienActif();
    $entretienactif->date_debut = $request->date_debut;
    $entretienactif->date_fin = $request->date_fin;
    $entretienactif->type = $request->type;
    $entretienactif->tache = $request->tache;
    $entretienactif->prix = $request->prix;
    $entretienactif->id_actif = $request->id_actif;
    $entretienactif->save();

    return redirect('/creer_entretienactif')->with('status', 'Entretien créé');

}



    //FONCTION POUR AFFICHER LA LISTE DES entretienactifS
    public function index(Request $request)
    {
        $entretienactifs = EntretienActif::paginate(10); // Paginer les résultats, en affichant 10 éléments par page

        return view('entretienactif/afficher', compact('entretienactifs'));  /*  AFFICHER DONNEES TABLE entretienactif */
    }


    //AFFICHER UNE entretienactif SPECIFIQUE
    public function details($id)
    {
        $entretienactif = EntretienActif::find($id);
        return view('entretienactif/details', compact('entretienactif'));
    }


    //MODIFIER LES entretienactifS
    public function index2($id)
    {
        $entretienactifs = EntretienActif::find($id);
        $actifs = Actif::all();
        return view('entretienactif/modifier', compact('entretienactifs', 'actifs'));
    }

    public function modifier_entretienactif_traitement(Request $request)
    {
        $request->validate([
            'date_debut' => 'required',
            'date_fin' => 'required',
            'type' => 'required',
            'tache' => 'required',
            'prix' => 'required',
            'id_actif' => 'required'
        ]);

        $entretienactif = EntretienActif::find($request->id);
        $entretienactif->date_debut = $request->date_debut;
        $entretienactif->date_fin = $request->date_fin;
        $entretienactif->type = $request->type;
        $entretienactif->tache = $request->tache;
        $entretienactif->prix = $request->prix;
        $entretienactif->id_actif = $request->id_actif;
        $entretienactif->update();

        return redirect('/afficher_entretienactif')->with('status', 'Entretien modifié');
    }


    public function rechercher_entretienactif(Request $request)
    {
        $query = $request->input('q');
        // Effectuez votre logique de recherche en utilisant le paramètre $query
        // ...

        $entretienactifs = EntretienActif::where('id', 'LIKE', '%'.$query.'%')
            ->orWhere('date_debut', 'LIKE', '%'.$query.'%')
            ->orWhere('date_fin', 'LIKE', '%'.$query.'%')
            ->orWhere('type', 'LIKE', '%'.$query.'%')
            ->orWhere('tache', 'LIKE', '%'.$query.'%')
            ->orWhere('prix', 'LIKE', '%'.$query.'%')
            ->orWhere('id_actif', 'LIKE', '%'.$query.'%')
            ->orWhere('created_at', 'LIKE', '%'.$query.'%')
            ->get();

        // Renvoyer la vue des résultats de la recherche sous forme de HTML partiel
        return view('partials.entretienactifs_table', ['entretienactifs' => $entretienactifs])->render();
    }


    //SUPPRIMER DANS LA LISTE
    public function destroy($id)
    {
        $entretienactif = EntretienActif::findOrFail($id);
        $entretienactif->delete();

        return back()->with('status', 'Entretien supprimé');
    }


    //SUPPRIMER APRES AVOIR RECHERCHER
    public function destroy_rechercher($id)
    {
        $entretienactif = EntretienActif::findOrFail($id);
        $entretienactif->delete();

        return back()->with('status', 'Entretien supprimé');
    }

    // RAPPORT ENTRETIENS
    public function entretien()
{
    $entretienactifs = EntretienActif::orderBy('date_debut')->get();

    return view('rapport.inventaire.entretien', compact('entretienactifs'));
}

}
