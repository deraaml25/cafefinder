<?php

use App\Http\Controllers\Api\CafeApiController;
use Illuminate\Support\Facades\Route;

Route::get('/cafes/recommendations', [CafeApiController::class, 'recommendations']);
Route::get('/cafes/search', [CafeApiController::class, 'search']);
Route::get('/cafes/{id}', [CafeApiController::class, 'show']);
