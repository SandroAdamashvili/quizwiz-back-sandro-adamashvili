<?php

namespace App\Models;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Answer extends Model
{
    protected $fillable = [
        'question_id',
        'answer_text',
        'is_correct',
    ];

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }

    public static function getForm($questionId = null): array
    {
        return [
            Select::make('question_id')
                ->hidden(function () use ($questionId) {
                    return $questionId !== null;
                })
                ->relationship('question', 'question_text')
                ->label('Question')
                ->searchable()
                ->preload()
                ->required(),
            Textarea::make('answer_text')
                ->label('Answer Text')
                ->required()
                ->maxLength(500)
                ->columnSpanFull(),
            Toggle::make('is_correct')
                ->label('Is Correct')
                ->default(false),
        ];
    }
}
