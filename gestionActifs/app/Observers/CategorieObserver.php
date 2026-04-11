<?php

namespace App\Observers;

use App\Models\Categorie;
use App\Models\Log;

class CategorieObserver
{
    /**
     * Handle the Categorie "created" event.
     */
    public function created(Categorie $categorie): void
    {
                    // Enregistrer une entrée dans la table des journaux
    $message = 'Création';
    $user = auth()->user()->name;
    $table = 'categories';

    Log::create([
        'message' => $message,
        'user' => $user,
        'table' => $table,
    ]);
    }

    /**
     * Handle the Categorie "updated" event.
     */
    public function updated(Categorie $categorie): void
    {
                    // Enregistrer une entrée dans la table des journaux
    $message = 'Modification';
    $user = auth()->user()->name;
    $table = 'categories';

    Log::create([
        'message' => $message,
        'user' => $user,
        'table' => $table,
    ]);
    }

    /**
     * Handle the Categorie "deleted" event.
     */
    public function deleted(Categorie $categorie): void
    {
        $message = 'Suppression';
    $user = auth()->user()->name;
    $table = 'categories';

    Log::create([
        'message' => $message,
        'user' => $user,
        'table' => $table,
    ]);
    }

    /**
     * Handle the Categorie "restored" event.
     */
    public function restored(Categorie $categorie): void
    {
        //
    }

    /**
     * Handle the Categorie "force deleted" event.
     */
    public function forceDeleted(Categorie $categorie): void
    {
        //
    }
}
