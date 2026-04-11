<?php

namespace App\Observers;

use App\Models\User;
use App\Models\Log;

class UserObserver
{
    /**
     * Handle the User "created" event.
     */
    public function created(User $user): void
    {
        $message = 'Création';
        $user = auth()->user()->name;
        $table = 'utilisateurs';
    
        Log::create([
            'message' => $message,
            'user' => $user,
            'table' => $table,
        ]);
    }

   /**
     * Handle the User "deleted" event.
     */
    public function deleted(User $user): void
    {
        $message = 'Suppression';
        $user = auth()->user()->name;
        $table = 'utilisateurs';
    
        Log::create([
            'message' => $message,
            'user' => $user,
            'table' => $table,
        ]);
    }

    /**
     * Handle the User "restored" event.
     */
    public function restored(User $user): void
    {
        //
    }

    /**
     * Handle the User "force deleted" event.
     */
    public function forceDeleted(User $user): void
    {
        //
    }
}
