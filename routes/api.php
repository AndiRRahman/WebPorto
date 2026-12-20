<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CertificateController;
use App\Http\Controllers\Api\V1\ExperientController;
use App\Http\Controllers\Api\V1\PortfolioController;
use App\Http\Controllers\Api\V1\SkillController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Authentication
    Route::post('auth/login', [AuthController::class, 'login'])->middleware('throttle:20,1');

    // Public read-only portfolio endpoints
    Route::middleware('throttle:60,1')->group(function () {
        Route::get('portfolio/summary', [PortfolioController::class, 'summary']);
        Route::get('profile', [PortfolioController::class, 'profile']);
        Route::get('experients', [ExperientController::class, 'index']);
        Route::get('experients/{experient}', [ExperientController::class, 'show']);
        Route::get('certificates', [CertificateController::class, 'index']);
        Route::get('skills', [SkillController::class, 'index']);
    });

    // Protected admin endpoints (Bearer token)
    Route::middleware(['api.token', 'throttle:60,1'])->group(function () {
        Route::get('auth/me', [AuthController::class, 'me']);
        Route::post('auth/logout', [AuthController::class, 'logout']);

        Route::prefix('admin')->group(function () {
            Route::post('experients', [ExperientController::class, 'store']);
            Route::put('experients/{experient}', [ExperientController::class, 'update']);
            Route::delete('experients/{experient}', [ExperientController::class, 'destroy']);
            Route::put('experients/{experient}/detail', [ExperientController::class, 'updateBlocks']);

            Route::post('certificates', [CertificateController::class, 'store']);
            Route::put('certificates/{certificate}', [CertificateController::class, 'update']);
            Route::delete('certificates/{certificate}', [CertificateController::class, 'destroy']);

            Route::post('skills', [SkillController::class, 'store']);
            Route::put('skills/{skill}', [SkillController::class, 'update']);
            Route::delete('skills/{skill}', [SkillController::class, 'destroy']);

            Route::put('profile', [PortfolioController::class, 'updateProfile']);
            Route::post('profile/sync-github', [PortfolioController::class, 'syncGithub']);
        });
    });
});
