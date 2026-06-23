<?php

use App\Http\Controllers\Api\CafeApiController;
use Illuminate\Support\Facades\Route;

Route::get('/cafes/recommendations', [CafeApiController::class, 'recommendations']);
Route::get('/cafes/search', [CafeApiController::class, 'search']);
Route::get('/cafes/{id}', [CafeApiController::class, 'show']);

Route::post('/auth/logout', function () {
    return response()->json([
        'message' => 'Token tidak ditemukan atau tidak valid'
    ], 401);
});
