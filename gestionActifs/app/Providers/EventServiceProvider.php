<?php

namespace App\Providers;

use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;

use App\Models\Actif;
use App\Models\Categorie;
use App\Models\Local;
use App\Models\Installation;
use App\Models\Affectation;
use App\Models\Employe;
use App\Models\EntretienActif;
use App\Models\User;

use App\Observers\ActifObserver;
use App\Observers\CategorieObserver;
use App\Observers\LocalObserver;
use App\Observers\InstallationObserver;
use App\Observers\AffectationObserver;
use App\Observers\EmployeObserver;
use App\Observers\EntretienActifObserver;
use App\Observers\UserObserver;


class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
    ];

    public function boot()
    {
        parent::boot();
    
        Actif::observe(ActifObserver::class);
        Categorie::observe(CategorieObserver::class);
        Local::observe(LocalObserver::class);
        Installation::observe(InstallationObserver::class);
        Affectation::observe(AffectationObserver::class);
        Employe::observe(EmployeObserver::class);
        EntretienActif::observe(EntretienActifObserver::class);
        User::observe(UserObserver::class);
    }    

    /**
     * Determine if events and listeners should be automatically discovered.
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}
