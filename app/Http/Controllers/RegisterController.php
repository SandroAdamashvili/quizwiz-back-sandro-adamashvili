<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class RegisterController extends Controller
{
    public function __invoke(RegisterRequest $request)
    {
        $validatedAttributes = $request->validated();

        $user = User::create($validatedAttributes);

        Auth::login($user);

        event(new Registered($user));
        $request->session()->regenerate();

        Log::info('Logged in user ID', ['id' => Auth::id()]);

        return response()->json(['user' => $user]);
    }
}
