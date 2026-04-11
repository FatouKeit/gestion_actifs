<?php

namespace App\Observers;

use App\Models\Affectation;
use App\Models\Log;

class AffectationObserver
{
    /**
     * Handle the Affectation "created" event.
     */
    public function created(Affectation $affectation): void
    {
                // Enregistrer une entrée dans la table des journaux
    $message = 'Création';
    $user = auth()->user()->name;
    $table = 'affectations';

    Log::create([
        'message' => $message,
        'user' => $user,
        'table' => $table,
    ]);
    }

    /**
     * Handle the Affectation "updated" event.
     */
    public function updated(Affectation $affectation): void
    {
        $message = 'Modification';
    $user = auth()->user()->name;
    $table = 'affectations';

    Log::create([
        'message' => $message,
        'user' => $user,
        'table' => $table,
    ]);
    }

    /**
     * Handle the Affectation "deleted" event.
     */
    public function deleted(Affectation $affectation): void
    {
        $message = 'Suppression';
    $user = auth()->user()->name;
    $table = 'affectations';

    Log::create([
        'message' => $message,
        'user' => $user,
        'table' => $table,
    ]);
    }

    /**
     * Handle the Affectation "restored" event.
     */
    public function restored(Affectation $affectation): void
    {
        //
    }

    /**
     * Handle the Affectation "force deleted" event.
     */
    public function forceDeleted(Affectation $affectation): void
    {
        //
    }
}
