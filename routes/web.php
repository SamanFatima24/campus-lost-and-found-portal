<?php

use App\Http\Controllers\ClaimController;
use Illuminate\Support\Facades\Route;

// Portal routes are kept in the legacy frontend route file while controllers are integrated.
require __DIR__.'/frontend_preview.php';

/*
 * Claim submission and review endpoints use the existing database schema,
 * workflow services, and authorization Gates.
 */
Route::middleware('auth')->prefix('backend/claims')->group(function () {
    Route::post('/items/{item}', [ClaimController::class, 'store'])
        ->middleware(['can:createClaim', 'email.verified.when.required', 'throttle:claim-submissions'])
        ->name('backend.claims.store');

    Route::middleware('can:viewClaims')->group(function () {
        Route::get('/', [ClaimController::class, 'index'])
            ->middleware('email.verified.when.required')
            ->name('backend.claims.index');
    });

    Route::get('/{claim}', [ClaimController::class, 'show'])
        ->middleware(['can:viewClaim', 'email.verified.when.required'])
        ->name('backend.claims.show');

    Route::middleware('can:reviewClaims')->group(function () {
        Route::patch('/{claim}/status', [ClaimController::class, 'updateStatus'])
            ->middleware('email.verified.when.required')
            ->name('backend.claims.status.update');

        Route::post('/{claim}/decision', [ClaimController::class, 'recordDecision'])
            ->middleware('email.verified.when.required')
            ->name('backend.claims.decision');

        Route::post('/{claim}/handover', [ClaimController::class, 'completeHandover'])
            ->middleware('email.verified.when.required')
            ->name('backend.claims.handover');
    });

    Route::get('/{claim}/proof/{proof}', [ClaimController::class, 'proof'])
        ->middleware(['can:viewClaim', 'email.verified.when.required'])
        ->name('backend.claims.proof');
});
