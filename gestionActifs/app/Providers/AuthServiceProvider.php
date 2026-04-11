<?php

namespace App\Providers;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use App\Policies\UserPolicy;

// use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{

    protected $policies = [
        User::class => UserPolicy::class,
    ];


    public function boot()
    {
        $this->registerPolicies();
    
        Gate::define('viewAny', [UserPolicy::class, 'viewAny']);
        Gate::define('create', [UserPolicy::class, 'create']);
        Gate::define('update', [UserPolicy::class, 'update']);
        Gate::define('delete', [UserPolicy::class, 'delete']);
    }
}
