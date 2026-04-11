<?php

namespace App\Http\Controllers;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

use Illuminate\Http\Request;
use App\Models\Actif;
use App\Models\EntretienActif;
use App\Models\Employe;
use App\Models\User;
use App\Models\Message;

class AccueilController extends Controller
{
    public function index()
    {

        $totalActifs = Actif::sum('qte');
        $totalEntretiens = EntretienActif::count();
        $totalEmployes = Employe::count();
        $entretiens = EntretienActif::where('date_debut', '>', Carbon::now())->orderBy('date_debut')->take(5)->get();

        // Récupérer l'utilisateur connecté
        $user = auth()->user();
        $messages = auth()->user()->messagesReceived;
        $totalMessages = $messages->count();

        return view('layouts.index', compact('totalActifs', 'totalEntretiens', 'totalEmployes', 'entretiens', 'messages', 'user', 'totalMessages'));
    }

    public function profil()
    {
        if (auth()->check()) {
            $user = auth()->user();
        $user = session('user'); // Récupération des informations de l'utilisateur depuis la session
        $totalEntretiens = EntretienActif::count();
        $entretiens = EntretienActif::where('date_debut', '>', Carbon::now())->orderBy('date_debut')->take(3)->get();
    
        return view('partials.header', compact('user', 'totalEntretiens', 'entretiens'));
    }
}
}
