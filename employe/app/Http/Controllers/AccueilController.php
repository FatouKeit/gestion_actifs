<?php

namespace App\Http\Controllers;
use App\Models\Actif;
use App\Models\Employe;
use App\Models\EntretienActif;
use App\Models\Affectation;
use App\Models\Categorie;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class AccueilController extends Controller
{


    public function index()
{
    // Récupérer l'id de l'employé connecté
    $employeId = session('employe_id');

    // Récupérer les actifs affectés à l'employé avec leurs catégories
    $actifs = Affectation::with('actif.categorie')
        ->where('id_employe', $employeId)
        ->get();

    // Récupérer le nombre total d'actifs
    $totalActifs = $actifs->count();

    // Récupérer le nombre total d'entretiens prévus pour tous les actifs de l'employé
    $totalEntretiens = EntretienActif::whereIn('id_actif', $actifs->pluck('id_actif'))
        ->count();

    // Passer les données à la vue
    return view('layouts.index', compact('actifs', 'totalActifs', 'totalEntretiens'));
}


public function details($id)
{
    // Récupérer l'actif en fonction de l'ID
    $actif = Affectation::findOrFail($id)->actif;

    // Passer les données à la vue
    return view('layouts.details', compact('actif'));
}


}

