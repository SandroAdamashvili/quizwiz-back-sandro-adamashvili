<?php

namespace App\Providers;

use Carbon\Carbon;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        VerifyEmail::createUrlUsing(function ($notifiable) {
            return URL::temporarySignedRoute(
                'verification.verify',
                Carbon::now()->addMinutes(120),
                [
                    'id'   => $notifiable->getKey(),
                    'hash' => sha1($notifiable->getEmailForVerification()),
                ]
            );
        });

        VerifyEmail::toMailUsing(function (object $notifiable, string $url) {

            $parsed = parse_url($url);
            $pathSegments = explode('/', $parsed['path']);
            $id = $pathSegments[4] ?? null;
            $hash = $pathSegments[5] ?? null;

            $query = $parsed['query'] ?? '';
            $customUrl = config('app.frontend_url') . "/verify-email?id={$id}&hash={$hash}&{$query}";

            return (new MailMessage)
                ->view('mail', [
                    'user' => $notifiable->username,
                    'url'  => $customUrl,
                    'text' => "You're almost there! To complete your sign up, please verify your email address.",
                ]);
        });

        ResetPassword::createUrlUsing(function ($user, string $token) {
            return config('app.frontend_url') . '/reset-password?token=' . $token . '&email=' . urlencode($user->email);
        });

        ResetPassword::toMailUsing(function ($notifiable, string $token) {
            $url = config('app.frontend_url') . '/reset-password?token=' . $token . '&email=' . urlencode($notifiable->email);

            return (new MailMessage)
                ->view('mail', [
                    'user' => $notifiable->username,
                    'url'  => $url,
                    'text' => "You're almost there! To reset your password, please verify your email address.",
                ]);
        });
    }
}
