<?php

namespace App\Providers;

use App\Models\Travel;
use App\Observers\TravelObserver;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;



class EventServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @var array<class-string, array<int, class-string>>
     */


    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
    
    public function ShouldDiscoverEvents(): bool
    {
       return false;
    }

}
