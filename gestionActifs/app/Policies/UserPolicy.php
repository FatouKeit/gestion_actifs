<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;

class UserPolicy
{

    public function viewAny(User $user)
    {
        return $user->isSuperAdmin();
    }
    
    public function create(User $user)
    {
        return $user->isSuperAdmin();
    }
    
    public function update(User $user)
    {
        return $user->isSuperAdmin();
    }
    
    public function delete(User $user)
    {
        return $user->isSuperAdmin();
    }
}