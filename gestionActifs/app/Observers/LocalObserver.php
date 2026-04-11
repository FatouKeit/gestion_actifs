<?php

namespace App\Observers;

use App\Models\Local;
use App\Models\Log;

class LocalObserver
{
    /**
     * Handle the Local "created" event.
     */
    public function created(Local $local): void
    {
        $message = 'Création';
        $user = auth()->user()->name;
        $table = 'locals';
    
        Log::create([
            'message' => $message,
            'user' => $user,
            'table' => $table,
        ]);
    }

    /**
     * Handle the Local "updated" event.
     */
    public function updated(Local $local): void
    {
        $message = 'Modification';
        $user = auth()->user()->name;
        $table = 'locals';
    
        Log::create([
            'message' => $message,
            'user' => $user,
            'table' => $table,
        ]);
    }

    /**
     * Handle the Local "deleted" event.
     */
    public function deleted(Local $local): void
    {
        $message = 'Suppression';
        $user = auth()->user()->name;
        $table = 'locals';
    
        Log::create([
            'message' => $message,
            'user' => $user,
            'table' => $table,
        ]);
    }

    /**
     * Handle the Local "restored" event.
     */
    public function restored(Local $local): void
    {
        //
    }

    /**
     * Handle the Local "force deleted" event.
     */
    public function forceDeleted(Local $local): void
    {
        //
    }
}
