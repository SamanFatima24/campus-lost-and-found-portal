<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClaimController;

Route::get('/', function () {
    return view('welcome');
});

// Temporary frontend-only preview routes (remove when backend controllers are integrated)
require __DIR__.'/frontend_preview.php';

/*
 * Schema-independent Claims backend preparation routes.
 * These are capability-gated and do not alter or replace the preview routes.
 * Database-backed behavior is intentionally implemented only after Claims,
 * Items, User, and role schemas are confirmed.
 */
Route::middleware('auth')->prefix('backend/claims')->group(function () {
    Route::post('/items/{item}', [ClaimController::class, 'store'])
        ->middleware('can:createClaim')
        ->name('backend.claims.store');

    Route::middleware('can:viewClaims')->group(function () {
        Route::get('/', [ClaimController::class, 'index'])
            ->name('backend.claims.index');
    });

    Route::get('/{claim}', [ClaimController::class, 'show'])
        ->middleware('can:viewClaim')
        ->name('backend.claims.show');

    Route::middleware('can:reviewClaims')->group(function () {
        Route::patch('/{claim}/status', [ClaimController::class, 'updateStatus'])
            ->name('backend.claims.status.update');

        Route::post('/{claim}/decision', [ClaimController::class, 'recordDecision'])
            ->name('backend.claims.decision');
    });

    Route::get('/{claim}/proof/{proof}', [ClaimController::class, 'proof'])
        ->middleware('can:viewClaim')
        ->name('backend.claims.proof');
});
