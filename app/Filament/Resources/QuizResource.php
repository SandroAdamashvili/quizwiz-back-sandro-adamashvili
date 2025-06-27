<?php

namespace App\Filament\Resources;

use App\Filament\Resources\QuizResource\Pages;
use App\Filament\Resources\QuizResource\RelationManagers\QuestionsRelationManager;
use App\Models\Quiz;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class QuizResource extends Resource
{
    protected static ?string $model = Quiz::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('title')
                    ->maxLength(255)
                    ->required(),
                Textarea::make('description')
                    ->maxLength(1000)
                    ->required(),
                FileUpload::make('image')
                    ->label('Quiz Image')
                    ->image()
                    ->maxSize(1024 * 1024 * 2)
                    ->required(),
                TextInput::make('max_time')
                    ->numeric()
                    ->label('Estimated time (minutes)')
                    ->required(),

                Select::make('level_id')
                    ->relationship('level', 'name')
                    ->required(),

                Select::make('categories')
                    ->relationship('categories', 'name')
                    ->preload()
                    ->searchable()
                    ->multiple()
                    ->required(),
                Textarea::make('instructions')
                    ->maxLength(1000)
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title'),
                TextColumn::make('description')->limit(30),
                TextColumn::make('max_time'),
                TextColumn::make('level.name'),
                TextColumn::make('categories.name'),
                TextColumn::make('total_attempts')
                    ->label('Attempts'),
                TextColumn::make('instructions')->limit(30),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            QuestionsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListQuizzes::route('/'),
            'create' => Pages\CreateQuiz::route('/create'),
            'edit'   => Pages\EditQuiz::route('/{record}/edit'),
        ];
    }
}
