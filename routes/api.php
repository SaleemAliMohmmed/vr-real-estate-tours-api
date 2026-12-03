<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HotspotController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\SceneController;
use Illuminate\Support\Facades\Route;

// Public Authentication
Route::post('/admin/login', [AuthController::class, 'login']);

// Public Catalog & Tour Viewer Endpoints
Route::get('/properties', [PropertyController::class, 'index']);
Route::get('/properties/{slug}', [PropertyController::class, 'show']);

// Protected Admin Routes (Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    // Auth profile & logout
    Route::get('/admin/me', [AuthController::class, 'me']);
    Route::post('/admin/logout', [AuthController::class, 'logout']);

    // Property mutations
    Route::post('/properties', [PropertyController::class, 'store']);
    Route::delete('/properties/{id}', [PropertyController::class, 'destroy']);

    // Scene mutations
    Route::post('/scenes', [SceneController::class, 'store']);
    Route::put('/scenes/{id}/viewpoint', [SceneController::class, 'updateViewpoint']);
    Route::patch('/scenes/{id}', [SceneController::class, 'update']);
    Route::delete('/scenes/{id}', [SceneController::class, 'destroy']);

    // Hotspot mutations
    Route::post('/hotspots', [HotspotController::class, 'store']);
    Route::delete('/hotspots/{id}', [HotspotController::class, 'destroy']);
});
