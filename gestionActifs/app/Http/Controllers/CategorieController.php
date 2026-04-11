<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Categorie;

class CategorieController extends Controller
{
    public function creer_categorie()
    {
        return view('categorie/creer');
    }   


    //CREER CATEGORIE
    public function ajouter_categorie_traitement(Request $request)
    {
        $request->validate([
            'libelle' => 'required',
            'description' => 'required',
        ]);

        // Vérifier si une catégorie avec le même libellé existe déjà
    $existingCategorie = Categorie::where('libelle', $request->libelle)->first();
    if ($existingCategorie) {

        return redirect('/creer_categorie')->with('error', 'Une catégorie avec ce libellé existe déjà');
    }

        $categorie = new categorie();
        $categorie->libelle = $request->libelle;
        $categorie->description = $request->description;
        $categorie->save();

        return redirect('/creer_categorie')->with('status', 'Catégorie créée');
    }


    //FONCTION POUR AFFICHER LA LISTE DES CATEGORIES
    public function index(Request $request){
        
        $categories = Categorie::paginate(10); // Paginer les résultats, en affichant 10 éléments par page

        return view('categorie/afficher', compact('categories'));  /*  AFFICHER DONNEES TABLE CATEGORIE */
    }


    //AFFICHER UNE CATEGORIE SPECIFIQUE
    public function details($id){
        $categorie = Categorie::find($id);
        return view('categorie/details', compact('categorie'));
    }


    //MODIFIER LES CATEGORIES
    public function index2($id){
        $categories = Categorie::find($id);
        return view('categorie/modifier', compact('categories'));
    }

    public function modifier_categorie_traitement(Request $request)
    {
        $request->validate([
            'libelle' => 'required',
            'description' => 'required',
        ]);
    
        // Vérifier si une catégorie avec le même libellé existe déjà
        $existingCategorie = Categorie::where('libelle', $request->libelle)
                                    ->where('id', '!=', $request->id)
                                    ->first();
    
        if ($existingCategorie) {
            return redirect('/afficher_categorie')->with('error', 'Cette catégorie existe déjà');
        }
    
        $categorie = Categorie::find($request->id);
        $categorie->libelle = $request->libelle;
        $categorie->description = $request->description;
        $categorie->update();
    
        return redirect('/afficher_categorie')->with('status', 'Catégorie modifiée!');
    }
    

    
    //RECHERCHER
    public function rechercher_categorie(Request $request)
    {
        $query = $request->input('q');

        // Effectuez votre logique de recherche en utilisant le paramètre $query
        // ...

        $categories = Categorie::where('id', 'LIKE', '%'.$query.'%')
                            ->orWhere('libelle', 'LIKE', '%'.$query.'%')
                            ->orWhere('description', 'LIKE', '%'.$query.'%')
                            ->orWhere('created_at', 'LIKE', '%'.$query.'%')
                            ->get();

        // Renvoyer la vue des résultats de la recherche sous forme de HTML partiel
        return view('partials.categories_table', ['categories' => $categories])->render();
    }


    //SUPPRIMER DANS LA LISTE
    public function destroy($id)
    {
        $categorie = Categorie::findOrFail($id);
        $categorie->delete();

        return back()->with('status', 'Catégorie supprimée');
    }


    //SUPPRIMER APRES AVOIR RECHERCHER
    public function destroy_rechercher($id)
    {
        $categorie = Categorie::findOrFail($id);
        $categorie->delete();

        return back()->with('status', 'Catégorie supprimée');
    }

}
