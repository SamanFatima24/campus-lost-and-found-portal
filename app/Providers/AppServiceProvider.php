<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('createClaim', fn ($user) => $user !== null);
        Gate::define('viewClaim', fn ($user) => $user !== null);

        // The project has no verified staff/admin role or permission mechanism.
        // Keep staff-only queue and review capabilities fail-closed.
        Gate::define('viewClaims', fn () => false);
        Gate::define('reviewClaims', fn () => false);
    }
}
