<?php

use App\Http\Controllers\QuizController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ResetPasswordController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\VerifyEmailController;
use App\Models\Category;
use App\Models\Quiz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['guest'])->group(function () {
    Route::post('signup', RegisterController::class);
    Route::post('login', [SessionController::class, 'login']);

    Route::post('/forgot-password', [ResetPasswordController::class, 'sendResetLink']);
    Route::post('/reset-password', [ResetPasswordController::class, 'resetPassword']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [SessionController::class, 'logout']);
});

Route::get('/user', function (Request $request) {
    return response()->json([
        'user' => $request->user(),
        'quizzes_count' => Quiz::all()->count(),
        'categories_count' => Category::all()->count(),
    ]);
});

Route::get('/quizzes', [QuizController::class, 'index']);

Route::get('/settings', SettingController::class);

Route::get('/email/verify/{id}/{hash}', VerifyEmailController::class)
    ->middleware(['auth:sanctum', 'signed'])
    ->name('verification.verify');
