<?php

namespace App\Observers;

use App\Models\Installation;
use App\Models\Log;

class InstallationObserver
{
    /**
     * Handle the Installation "created" event.
     */
    public function created(Installation $installation): void
    {
         // Enregistrer une entrée dans la table des journaux
    $message = 'Création';
    $user = auth()->user()->name;
    $table = 'installations';

    Log::create([
        'message' => $message,
        'user' => $user,
        'table' => $table,
    ]);
    }

    /**
     * Handle the Installation "updated" event.
     */
    public function updated(Installation $installation): void
    {
        $message = 'Modification';
        $user = auth()->user()->name;
        $table = 'installations';
    
        Log::create([
            'message' => $message,
            'user' => $user,
            'table' => $table,
        ]);
    }

    /**
     * Handle the Installation "deleted" event.
     */
    public function deleted(Installation $installation): void
    {
        $message = 'Suppression';
        $user = auth()->user()->name;
        $table = 'installations';
    
        Log::create([
            'message' => $message,
            'user' => $user,
            'table' => $table,
        ]);
    }

    /**
     * Handle the Installation "restored" event.
     */
    public function restored(Installation $installation): void
    {
        //
    }

    /**
     * Handle the Installation "force deleted" event.
     */
    public function forceDeleted(Installation $installation): void
    {
        //
    }
}
