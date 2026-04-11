<?php

namespace App\Observers;

use App\Models\EntretienActif;
use App\Models\Log;

class EntretienActifObserver
{
    /**
     * Handle the EntretienActif "created" event.
     */
    public function created(EntretienActif $entretienActif): void
    {
         // Enregistrer une entrée dans la table des journaux
    $message = 'Création';
    $user = auth()->user()->name;
    $table = 'entretiens';

    Log::create([
        'message' => $message,
        'user' => $user,
        'table' => $table,
    ]);
    }

    /**
     * Handle the EntretienActif "updated" event.
     */
    public function updated(EntretienActif $entretienActif): void
    {
        $message = 'Modification';
    $user = auth()->user()->name;
    $table = 'entretiens';

    Log::create([
        'message' => $message,
        'user' => $user,
        'table' => $table,
    ]);
    }

    /**
     * Handle the EntretienActif "deleted" event.
     */
    public function deleted(EntretienActif $entretienActif): void
    {
        $message = 'Suppression';
    $user = auth()->user()->name;
    $table = 'entretiens';

    Log::create([
        'message' => $message,
        'user' => $user,
        'table' => $table,
    ]);
    }

    /**
     * Handle the EntretienActif "restored" event.
     */
    public function restored(EntretienActif $entretienActif): void
    {
        //
    }

    /**
     * Handle the EntretienActif "force deleted" event.
     */
    public function forceDeleted(EntretienActif $entretienActif): void
    {
        //
    }
}
