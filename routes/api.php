<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PropertyController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('api')->group(function () {
    // Properties CRUD routes
    Route::apiResource('properties', PropertyController::class);
    
    // Additional useful routes
    Route::get('/properties/search/{term}', [PropertyController::class, 'search']);
});

// Health check route
Route::get('/health', function () {
    return response()->json([
        'status' => 'success',
        'message' => 'Real Estate API is running',
        'timestamp' => now()->toISOString()
    ]);
});