<?php

use App\Http\Controllers\RegisterController;
use App\Http\Controllers\SessionController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'guest'])->group(function () {
    Route::post('signup', RegisterController::class);
    Route::post('login', [SessionController::class, 'login']);
});

Route::middleware('auth:sanctum')->group(function () {
    // Route::get('/')
});

Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $user = $request->user();

    if ($user->hasVerifiedEmail()) {
        return response()->json([
            'message' => 'Email is already verified.',
        ], 409);
    }

    $request->fulfill();
})->middleware(['auth:sanctum', 'signed'])->name('verification.verify');
