<?php

namespace App\Http\Controllers;

use App\Http\Requests\ResetPasswordRequest;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class ResetPasswordController extends Controller
{
    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => ['required', 'email']]);

        $user = User::where('email', $request->email)->first();
        if (! $user) {
            return response()->json(['message' => "User with this email doesn't exist"], 404);
        }

        $status = Password::sendResetLink($request->only('email'));

        return $status === Password::ResetLinkSent
            ? response()->json(['message' => 'Reset link sent successfully!'])
            : response()->json(['message' => __($status)], 422);
    }

    private function updateUserPassword(User $user, string $password)
    {
        if (Hash::check($password, $user->password)) {
            return response()->json(['message' => 'New password must be different from the current one.'], 422);
        }

        $user->forceFill([
            'password' => Hash::make($password),
        ])->setRememberToken(Str::random(60));

        $user->save();

        event(new PasswordReset($user));

        return null;
    }

    public function resetPassword(ResetPasswordRequest $request)
    {
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                return $this->updateUserPassword($user, $password);
            }
        );

        return $status === Password::PasswordReset
            ? response()->json(['message' => 'Password reset successfull!'])
            : response()->json(['message' => __($status)], 422);
    }
}
