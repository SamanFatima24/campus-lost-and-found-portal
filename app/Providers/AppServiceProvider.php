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
        /*
         * Capability gates for Claims integration. They intentionally deny by
         * default because no role/permission schema is confirmed yet.
         *
         * Authentication and role owners should map these capabilities to the
         * agreed authorization implementation without changing claim fields.
         */
        Gate::define('createClaim', fn () => false);
        Gate::define('viewClaim', fn () => false);
        Gate::define('viewClaims', fn () => false);
        Gate::define('reviewClaims', fn () => false);
    }
}
