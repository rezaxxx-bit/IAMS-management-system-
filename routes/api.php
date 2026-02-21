<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AssetApiController;
use App\Http\Controllers\API\AuthController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Public API Routes
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// Protected API Routes
Route::middleware('auth:sanctum')->group(function () {
    // Asset Routes
    Route::get('/assets', [AssetApiController::class, 'index']);
    Route::get('/assets/{asset}', [AssetApiController::class, 'show']);
    Route::post('/assets/scan', [AssetApiController::class, 'scanQR']);
    
    // Checkout Routes
    Route::post('/checkout', [AssetApiController::class, 'checkout']);
    Route::post('/checkin', [AssetApiController::class, 'checkin']);
    Route::get('/checkouts/history', [AssetApiController::class, 'checkoutHistory']);
    
    // User Routes
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);
});