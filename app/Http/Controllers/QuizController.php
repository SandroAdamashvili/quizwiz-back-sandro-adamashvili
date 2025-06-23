<?php

namespace App\Http\Controllers;

use App\Http\Filters\CategoryFilter;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\LevelResource;
use App\Http\Resources\QuizResource;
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

        $levels = LevelResource::collection(Level::all());
        $categories = CategoryResource::collection(Category::all());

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

        $quizzesObj = QuizResource::collection($quizQuery->getCollection());

        return response()->json([
            'data'           => $quizzesObj,
            'current_page'   => $quizQuery->currentPage(),
            'has_more_pages' => $quizQuery->hasMorePages(),
            'levels'         => $levels,
            'categories'     => $categories,
        ]);
    }
}
