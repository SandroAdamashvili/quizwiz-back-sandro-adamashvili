<?php

use App\Http\Controllers\RegisterController;
use App\Http\Controllers\SessionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::post('signup', RegisterController::class);
    Route::post('login', [SessionController::class, 'login']);
});

Route::middleware('auth:sanctum')->group(function () {
    // Route::get('/')
});