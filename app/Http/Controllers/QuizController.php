<?php

namespace App\Http\Controllers;

use App\Http\Filters\CategoryFilter;
use App\Models\Category;
use App\Models\Level;
use App\Models\Quiz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class QuizController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $levels = Level::all()->map(function ($level) {
            return [
                'id'    => $level->id,
                'name'  => $level->name,
                'color' => $level->color,
            ];
        });

        $categories = Category::all()->map(function ($category) {
            return [
                'id'   => $category->id,
                'name' => $category->name,
            ];
        });

        $quizQuery = QueryBuilder::for(Quiz::with('questions.answers', 'level', 'categories'))
            ->allowedFilters([
                AllowedFilter::partial('title'),
                AllowedFilter::custom('category_id', new CategoryFilter),
                AllowedFilter::exact('level_id'),
                AllowedFilter::callback('myQuizzes', function ($query, $value) use ($user) {
                    if ($value && $user) {
                        $query->whereHas('results', fn ($q) => $q->where('user_id', $user->id));
                    }
                }),
                AllowedFilter::callback('notCompleted', function ($query, $value) use ($user) {
                    if ($value && $user) {
                        $query->whereDoesntHave('results', fn ($q) => $q->where('user_id', $user->id));
                    }
                }),
            ])
            ->allowedSorts(['title', 'created_at', 'total_attempts'])
            ->paginate(9);

        $quizzesObj = $quizQuery->getCollection()->map(function ($quiz) use ($user) {
            $quizResult = null;
            $totalScore = $quiz->questions
                ->flatMap(fn ($question) => $question->answers)
                ->where('is_correct', true)
                ->count();

            if ($user) {
                $quizResult = $quiz->results()->where('user_id', $user->id)->first();
            }

            return [
                'id'             => $quiz->id,
                'title'          => $quiz->title,
                'image'          => asset('storage/' . $quiz->image),
                'total_attempts' => $quiz->total_attempts,
                'level'          => [
                    'name'  => $quiz->level->name,
                    'color' => $quiz->level->color,
                ],
                'categories'     => $quiz->categories?->pluck('name') ?? [],
                'total_time'     => $quizResult->time_taken ?? null,
                'completed'      => $quizResult ? true : false,
                'score'          => $quizResult ? $quizResult->score : null,
                'date_completed' => $quizResult ? $quizResult->created_at : null,
                'total_score'    => $totalScore,
            ];
        });

        return response()->json([
            'data'           => $quizzesObj,
            'current_page'   => $quizQuery->currentPage(),
            'has_more_pages' => $quizQuery->hasMorePages(),
            'levels'         => $levels,
            'categories'     => $categories,
        ]);
    }
}
