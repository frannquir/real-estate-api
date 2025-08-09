<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return response()->json([
        'message' => 'Welcome to Real Estate Agency API',
        'version' => '1.0.0',
        'endpoints' => [
            'GET /api/properties' => 'Get all properties (with filtering)',
            'POST /api/properties' => 'Create new property',
            'GET /api/properties/{id}' => 'Get specific property',
            'PUT/PATCH /api/properties/{id}' => 'Update property',
            'DELETE /api/properties/{id}' => 'Delete property',
            'GET /api/health' => 'Health check'
        ]
    ]);
});