<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class QuizResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $user = Auth::user();
        $quizResult = null;
        $totalScore = $this->questions
            ->flatMap(fn ($question) => $question->answers)
            ->where('is_correct', true)
            ->count();

        if ($user) {
            $quizResult = $this->results()->where('user_id', $user->id)->first();
        }

        return [
            'id'             => $this->id,
            'title'          => $this->title,
            'image'          => asset('storage/' . $this->image),
            'total_attempts' => $this->total_attempts,
            'level'          => [
                'name'  => $this->level->name,
                'color' => $this->level->color,
            ],
            'categories'     => $this->categories?->pluck('name') ?? [],
            'total_time'     => $quizResult->time_taken ?? null,
            'completed'      => $quizResult ? true : false,
            'score'          => $quizResult ? $quizResult->score : null,
            'date_completed' => $quizResult ? Carbon::parse($quizResult->created_at)->format('d M, Y') : null,
            'total_score'    => $totalScore,
        ];
    }
}
