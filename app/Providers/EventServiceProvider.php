<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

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
