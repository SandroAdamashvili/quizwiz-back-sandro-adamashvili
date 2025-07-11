<?php

namespace App\Http\Controllers;

use App\Http\Filters\CategoryFilter;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\LevelResource;
use App\Http\Resources\QuizResource;
use App\Models\Answer;
use App\Models\Category;
use App\Models\Level;
use App\Models\Quiz;
use App\Models\QuizResult;
use App\Models\User;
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

        $quizQuery = $this->getFilteredQuizzes($user)->paginate(9);
        $quizzesObj = QuizResource::collection($quizQuery->getCollection());

        return response()->json([
            'data'           => $quizzesObj,
            'current_page'   => $quizQuery->currentPage(),
            'has_more_pages' => $quizQuery->hasMorePages(),
            'levels'         => $levels,
            'categories'     => $categories,
        ]);
    }

    public function show(Quiz $quiz)
    {
        $user = Auth::user();

        $quiz->load(['questions.answers', 'categories', 'results']);

        $quizCompleted = $user ? $quiz->results()->where('user_id', $user->id)->exists() : false;
        $similarQuizzes = $this->getSimilarQuizzes($quiz);
        $totalScore = $this->calculateTotalScore($quiz);

        return response()->json([
            'quiz' => [
                'id'              => $quiz->id,
                'title'           => $quiz->title,
                'description'     => $quiz->description,
                'image'           => asset('storage/' . $quiz->image),
                'categories'      => $quiz->categories?->pluck('name') ?? [],
                'questions_count' => $quiz->questions->count(),
                'total_score'     => $totalScore,
                'total_attempts'  => $quiz->total_attempts,
                'max_time'        => $quiz->max_time,
                'completed'       => $quizCompleted,
                'instructions'    => $quiz->instructions,
            ],
            'similar' => QuizResource::collection($similarQuizzes),
        ]);
    }

    public function start(Quiz $quiz)
    {
        $user = Auth::user();

        if ($user && $quiz->results()->where('user_id', $user->id)->exists()) {
            return response()->json([
                'message' => 'You have already completed this quiz.',
            ], 403);
        }

        $quiz->load('questions.answers');

        return response()->json([
            'id'              => $quiz->id,
            'title'           => $quiz->title,
            'categories'      => $quiz->categories?->pluck('name') ?? [],
            'questions_count' => $quiz->questions->count(),
            'total_attempts'  => $quiz->total_attempts,
            'max_time'        => $quiz->max_time,
            'completed'       => $user && $quiz->results()->where('user_id', $user->id)->exists(),
            'total_score'     => $this->calculateTotalScore($quiz),
            'questions'       => $quiz->questions->map(function ($question) {
                return [
                    'id'                    => $question->id,
                    'question_text'         => $question->question_text,
                    'correct_answers_count' => $question->answers->where('is_correct', true)->count(),
                    'answers'               => $question->answers->map(function ($answer) {
                        return [
                            'id'          => $answer->id,
                            'answer_text' => $answer->answer_text,
                        ];
                    }),
                ];
            }),
        ]);
    }

    public function submit(Request $request, Quiz $quiz)
    {
        $user = Auth::user();

        if ($user && $quiz->results()->where('user_id', $user->id)->exists()) {
            return response()->json([
                'message' => 'You have already completed this quiz.',
            ], 403);
        }

        $quiz->increment('total_attempts');

        $score = $this->calculateUserScore($quiz, $request->answers);
        $totalScore = $this->calculateTotalScore($quiz);

        $this->createQuizResult($user, $quiz, $score, $request->time_taken);

        return response()->json([
            'title'      => $quiz->title,
            'score'      => $score,
            'mistakes'   => $totalScore - $score,
            'time_taken' => $request->time_taken,
            'level'      => [
                'name'  => $quiz->level->name,
                'color' => $quiz->level->color,
            ],
        ]);
    }

    private function getFilteredQuizzes($user)
    {
        return QueryBuilder::for(Quiz::with('questions.answers', 'level', 'categories')->whereHas('questions.answers', fn ($q) => $q->where('is_correct', true)))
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
            ->allowedSorts(['title', 'created_at', 'total_attempts']);
    }

    private function getSimilarQuizzes(Quiz $quiz)
    {
        $user = Auth::user();

        $query = Quiz::whereHas('categories', function ($q) use ($quiz) {
            $q->whereIn('categories.id', $quiz->categories->pluck('id'));
        })
            ->where('id', '!=', $quiz->id)
            ->with('categories');

        if ($user) {
            $query->whereDoesntHave('results', fn ($q) => $q->where('user_id', $user->id));
        }

        return $query->limit(3)->get();
    }

    private function calculateTotalScore(Quiz $quiz): int
    {
        return Answer::whereHas('question', function ($query) use ($quiz) {
            $query->where('quiz_id', $quiz->id);
        })->where('is_correct', true)->count();
    }

    private function calculateUserScore(Quiz $quiz, array $submittedAnswers): int
    {
        $score = 0;

        foreach ($quiz->questions as $question) {
            $correctAnswers = $question->answers()->where('is_correct', true)->pluck('id')->all();

            $submitted = collect($submittedAnswers)
                ->firstWhere('question_id', $question->id)['selected_answers'] ?? [];

            $correctSelectedCount = collect($submitted)
                ->filter(fn ($id) => in_array($id, $correctAnswers))
                ->count();

            $score += $correctSelectedCount;
        }

        return $score;
    }

    private function createQuizResult(?User $user, Quiz $quiz, int $score, int $timeTaken)
    {
        if ($user && $user->hasVerifiedEmail()) {
            QuizResult::create([
                'user_id'    => $user->id,
                'quiz_id'    => $quiz->id,
                'score'      => $score,
                'time_taken' => $timeTaken,
            ]);
        }
    }
}
