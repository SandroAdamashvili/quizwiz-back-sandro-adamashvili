<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Quiz;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        return response()->json([
            'user'             => $request->user(),
            'quizzes_count'    => Quiz::all()->count(),
            'categories_count' => Category::all()->count(),
        ]);
    }
}
