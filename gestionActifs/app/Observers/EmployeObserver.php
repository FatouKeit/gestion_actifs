<?php

namespace App\Observers;

use App\Models\Employe;
use App\Models\Log;

class EmployeObserver
{
    /**
     * Handle the Employe "created" event.
     */
    public function created(Employe $employe): void
    {
                        // Enregistrer une entrée dans la table des journaux
    $message = 'Création';
    $user = auth()->user()->name;
    $table = 'employes';

    Log::create([
        'message' => $message,
        'user' => $user,
        'table' => $table,
    ]);
    }

    /**
     * Handle the Employe "updated" event.
     */
    public function updated(Employe $employe): void
    {
        $message = 'Modification';
    $user = auth()->user()->name;
    $table = 'employes';

    Log::create([
        'message' => $message,
        'user' => $user,
        'table' => $table,
    ]);
    }

    /**
     * Handle the Employe "deleted" event.
     */
    public function deleted(Employe $employe): void
    {
        $message = 'Suppression';
    $user = auth()->user()->name;
    $table = 'employes';

    Log::create([
        'message' => $message,
        'user' => $user,
        'table' => $table,
    ]);
    }

    /**
     * Handle the Employe "restored" event.
     */
    public function restored(Employe $employe): void
    {
        //
    }

    /**
     * Handle the Employe "force deleted" event.
     */
    public function forceDeleted(Employe $employe): void
    {
        //
    }
}
