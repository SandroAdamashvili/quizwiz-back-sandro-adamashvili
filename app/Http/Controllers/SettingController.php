<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke()
    {
        $settings = Setting::all()->pluck('value', 'key');

        return response()->json([
            'contact' => [
                'email' => $settings['contact_email'] ?? null,
                'phone' => $settings['contact_phone'] ?? null,
            ],
            'social' => [
                'facebook' => $settings['facebook_url'] ?? null,
                'linkedin' => $settings['linkedin_url'] ?? null,
            ],
        ]);
    }
}
