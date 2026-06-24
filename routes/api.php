<?php

use App\Http\Controllers\Api\CafeApiController;
use Illuminate\Support\Facades\Route;

// FR-003: Rekomendasi kafe hanya untuk user yang sudah login (proteksi di controller)
Route::get('/cafes/recommendations', [CafeApiController::class, 'recommendations']);

Route::get('/cafes/search', [CafeApiController::class, 'search']);
Route::get('/cafes/{id}', [CafeApiController::class, 'show']);
