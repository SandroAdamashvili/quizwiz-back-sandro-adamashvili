<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $quizzes = Quiz::with('questions.answers', 'level', 'categories')->paginate(9);

        $quizzesObj = $quizzes->map(function ($quiz) use ($user) {
            $quizResult = null;
            $totalScore = $quiz->questions
                ->flatMap(fn($question) => $question->answers)
                ->where('is_correct', true)
                ->count();

            if ($user) {
                $quizResult = $quiz->results()->where('user_id', $user->id)->first();
            };

            return [
                'id' => $quiz->id,
                'title' => $quiz->title,
                'image' => asset('storage/' . $quiz->image),
                'total_attempts' => $quiz->total_attempts,
                'level' => [
                    'name' => $quiz->level->name,
                    'color' => $quiz->level->color,
                ],
                'categories' => $quiz->categories?->pluck('name') ?? [],
                'total_time' => $quizResult->time_taken ?? null,
                'completed' => $quizResult ? true : false,
                'score' => $quizResult ? $quizResult->score : null,
                'date_completed' => $quizResult ? $quizResult->created_at : null,
                'total_score' => $totalScore,
            ];
        });

        return response()->json([
            'data' => $quizzesObj,
            'current_page' => $quizzes->currentPage(),
            'has_more_pages' => $quizzes->hasMorePages(),
        ]);
    }
}
