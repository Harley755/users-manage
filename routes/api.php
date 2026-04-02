<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\Auth\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::prefix('auth')->group(function () {
    // Public routes
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login'])->name('login');
    
    // Protected routes
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('logout', [AuthController::class, 'logout']);
        Route::post('logout-all', [AuthController::class, 'logoutAll']);
    });
});


Route::middleware('auth:sanctum')->group(function () {
    // User profile
    Route::get('profile', [UserController::class, 'me']);
    Route::put('profile', [UserController::class, 'updateProfile']);
    
    // Users CRUD (protected by auth only)
    Route::apiResource('users', UserController::class);
    
    Route::prefix('users')->group(function () {
        Route::post('{id}/restore', [UserController::class, 'restore']);
        Route::delete('{id}/force-delete', [UserController::class, 'forceDelete']);
    });
});

/*
|--------------------------------------------------------------------------
| Legacy Route (for backward compatibility)
|--------------------------------------------------------------------------
*/
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
