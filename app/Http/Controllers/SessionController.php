<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class SessionController extends Controller
{
    public function login(LoginRequest $request)
    {
        $validatedAttributes = $request->validated();

        if (! Auth::attempt($validatedAttributes)) {
            throw ValidationException::withMessages([
                'email' => "user with these credentials doesn't exist.",
            ]);
        }

        $request->session()->regenerate();
    }

    public function logout(Request $request) {
        auth('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }
}
