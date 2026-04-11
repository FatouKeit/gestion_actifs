<?php

namespace App\Observers;

use App\Models\Actif;
use App\Models\Log;

class ActifObserver
{
    public function created(Actif $actif): void
    {
        // Enregistrer une entrée dans la table des journaux
    $message = 'Création';
    $user = auth()->user()->name;
    $table = 'actifs';

    Log::create([
        'message' => $message,
        'user' => $user,
        'table' => $table,
    ]);
    }

   
    public function updated(Actif $actif): void
    {
        $message = 'Modification';
    $user = auth()->user()->name;
    $table = 'actifs';

    Log::create([
        'message' => $message,
        'user' => $user,
        'table' => $table,
    ]);
    }

    
    public function deleted(Actif $actif): void
    {
        $message = 'Suppression';
        $user = auth()->user()->name;
        $table = 'actifs';
    
        Log::create([
            'message' => $message,
            'user' => $user,
            'table' => $table,
        ]);
    }

    /**
     * Handle the Actif "restored" event.
     */
    public function restored(Actif $actif): void
    {
        //
    }

    /**
     * Handle the Actif "force deleted" event.
     */
    public function forceDeleted(Actif $actif): void
    {
        //
    }
}
