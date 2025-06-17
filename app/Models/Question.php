<?php

namespace App\Models;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Question extends Model
{
    protected $fillable = [
        'quiz_id',
        'question_text',
        'points',
        'multiple_answers',
    ];

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(Answer::class);
    }

    public static function getForm($quizId = null): array
    {
        return [
            Select::make('quiz_id')
                ->hidden(function () use ($quizId) {
                    return $quizId !== null;
                })
                ->relationship('quiz', 'title')
                ->label('Quiz')
                ->searchable()
                ->preload()
                ->required(),
            Textarea::make('question_text')
                ->label('Question Text')
                ->required()
                ->maxLength(500)
                ->columnSpanFull(),
        ];
    }
}
