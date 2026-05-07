<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\SiteController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API V1
|--------------------------------------------------------------------------
| Toutes les routes V1 sont préfixées /api/v1.
| Authentification via Sanctum (Bearer token) OU clé API (header X-API-Key).
*/

Route::prefix('v1')->group(function () {

    // Auth (publique)
    Route::post('auth/login', [AuthController::class, 'login']);

    // Endpoints protégés par Sanctum
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('auth/refresh', [AuthController::class, 'refresh']);
        Route::post('auth/logout',  [AuthController::class, 'logout']);
        Route::get('me',            [AuthController::class, 'me']);
    });

    // Endpoints accessibles via Sanctum OU API Key
    Route::middleware(['throttle:api'])->group(function () {

        // Sanctum
        Route::middleware('auth:sanctum')->group(function () {
            Route::get('sites',                [SiteController::class, 'index']);
            Route::get('sites/{site}',         [SiteController::class, 'show']);
            Route::get('sites/{site}/pages',   [SiteController::class, 'pages']);
            Route::get('pages/{page}',         [SiteController::class, 'pageShow']);
            Route::get('pages/{page}/contents',[SiteController::class, 'pageContents']);
            Route::get('contents/{content}',   [SiteController::class, 'contentShow']);
        });

        // API Key (clones serveur-serveur)
        Route::middleware('api.key:read')->prefix('integrations')->group(function () {
            Route::get('sites',                [SiteController::class, 'index']);
            Route::get('sites/{site}',         [SiteController::class, 'show']);
            Route::get('sites/{site}/pages',   [SiteController::class, 'pages']);
            Route::get('pages/{page}/contents',[SiteController::class, 'pageContents']);
        });
    });
});
