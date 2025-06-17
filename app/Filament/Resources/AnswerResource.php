<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AnswerResource\Pages;
use App\Models\Answer;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AnswerResource extends Resource
{
    protected static ?string $model = Answer::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('question_id')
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
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('question.question_text')
                    ->label('Question')
                    ->sortable()
                    ->searchable()
                    ->limit(50),
                TextColumn::make('answer_text')
                    ->label('Answer Text')
                    ->sortable()
                    ->searchable()
                    ->limit(50),
                IconColumn::make('is_correct')
                    ->label('Is Correct')
                    ->boolean(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageAnswers::route('/'),
        ];
    }
}
