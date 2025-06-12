<?php

use App\Http\Controllers\RegisterController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\VerifyEmailController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'guest'])->group(function () {
    Route::post('signup', RegisterController::class);
    Route::post('login', [SessionController::class, 'login']);
});

Route::middleware('auth:sanctum')->group(function () {
    // Route::get('/')
});

Route::get('/email/verify/{id}/{hash}', VerifyEmailController::class)
    ->middleware(['auth:sanctum', 'signed'])
    ->name('verification.verify');
