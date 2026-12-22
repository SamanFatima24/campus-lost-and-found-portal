<?php

namespace App\Providers;

use App\Models\Claim;
use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as ViewInstance;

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

        RateLimiter::for('item-reports', fn (Request $request): Limit => $this->authenticatedSubmissionLimit(
            $request,
            'item-reports',
            'You have submitted too many item reports. Please wait a minute before trying again.'
        ));
        RateLimiter::for('claim-submissions', fn (Request $request): Limit => $this->authenticatedSubmissionLimit(
            $request,
            'claim-submissions',
            'You have submitted too many claims. Please wait a minute before trying again.'
        ));

        View::composer('layouts.admin', function (ViewInstance $view): void {
            $pendingClaimsCount = data_get($view->getData(), 'stats.pending_claims');

            if ($pendingClaimsCount === null) {
                $pendingClaimsCount = Claim::query()->where('status', 'pending')->count();
            }

            $view->with('pendingClaimsCount', $pendingClaimsCount);
        });

        Gate::define(
            'accessAdmin',
            fn (?User $user): bool => $user !== null && ($user->isAdmin() || $user->isStaff())
        );
        Gate::define('accessUserManagement', fn (?User $user): bool => $user?->isAdmin() ?? false);
        Gate::define('viewClaims', fn (?User $user): bool => $user?->canViewClaims() ?? false);
        Gate::define('reviewClaims', fn (?User $user): bool => $user?->canReviewClaims() ?? false);
    }

    private function authenticatedSubmissionLimit(Request $request, string $key, string $message): Limit
    {
        $userId = $request->user()?->getAuthIdentifier();
        $identifier = $userId !== null ? 'user:'.$userId : 'ip:'.$request->ip();

        return Limit::perMinute(5)
            ->by($key.':'.$identifier)
            ->response(function (Request $request, array $headers) use ($message) {
                return $request->expectsJson()
                    ? response()->json(['message' => $message], 429, $headers)
                    : response($message, 429, $headers);
            });
    }
}
