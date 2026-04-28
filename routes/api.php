<?php

use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\MappingController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Base URL: /api
*/

/**
 * =========================
 * PUBLIC ROUTES
 * =========================
 */
Route::prefix('auth')->group(function () {

    Route::post('/login', [LoginController::class, 'login']);
});


/**
 * =========================
 * PROTECTED ROUTES
 * =========================
 */
Route::middleware('auth:sanctum')->group(function () {

    /**
     * USER
     */
    Route::prefix('users')->group(function () {

        Route::get('/', [UserController::class, 'index']);
        Route::post('/', [UserController::class, 'store']);
        Route::get('/{id}', [UserController::class, 'show']);
        Route::put('/{id}', [UserController::class, 'update']);
        Route::delete('/{id}', [UserController::class, 'destroy']);
    });

    /**
     * MODULE
     */
    Route::prefix('modules')->group(function () {

        Route::get('/', [ModuleController::class, 'index']);
        Route::post('/', [ModuleController::class, 'store']);
        Route::get('/{id}', [ModuleController::class, 'show']);
        Route::put('/{id}', [ModuleController::class, 'update']);
        Route::delete('/{id}', [ModuleController::class, 'destroy']);
    });

    /**
     * MAPPING (User ↔ Module)
     */
    Route::prefix('mapping')->group(function () {

        Route::post('/assign', [MappingController::class, 'assignModuleToUser']);
        Route::post('/revoke', [MappingController::class, 'revokeModuleFromUser']);
        Route::get('/user/{user_id}', [MappingController::class, 'getUserModules']);
    });
});
