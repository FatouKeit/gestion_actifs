<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;



use App\Models\Log;

class LogController extends Controller
{
    public function index()
    {
        // $logPath = storage_path('logs/laravel.log'); // Chemin vers le fichier de logs
        // $logs = File::get($logPath); // Lire le contenu du fichier de logs

        $logs = Log::all();

        return view('rapport.historique.historique', compact('logs'));
    }

}
