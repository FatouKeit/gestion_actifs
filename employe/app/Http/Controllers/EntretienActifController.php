<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EntretienActif;
use App\Models\Actif;
use App\Models\Affectation;

class EntretienActifController extends Controller
{
   
    public function entretien()
{
    // Récupérer l'id de l'employé connecté depuis la session
    $employeId = session('employe_id');

    // Vérifier si l'employé a des actifs affectés
    $actifs = Affectation::where('id_employe', $employeId)->pluck('id_actif');

    // Récupérer les entretiens prévus pour les actifs de l'employé connecté, triés par date de début décroissante
    $entretiens = EntretienActif::whereIn('id_actif', $actifs)
        ->orderBy('date_debut', 'asc')
        ->get();

    // Vérifier s'il y a des entretiens
    $hasEntretiens = $entretiens->isNotEmpty();

    // Passer les données à la vue
    return view('entretien', compact('entretiens', 'hasEntretiens'));
}

}
