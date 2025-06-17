<?php

namespace App\Filament\Resources\QuizResource\RelationManagers;

use App\Filament\Resources\QuestionResource;
use App\Models\Question;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class QuestionsRelationManager extends RelationManager
{
    protected static string $relationship = 'questions';

    public function form(Form $form): Form
    {
        return $form
            ->schema(Question::getForm($this->getOwnerRecord()->id));
    }

    public function table(Table $table): Table
    {
        return QuestionResource::table($table)
            ->recordTitleAttribute('id')
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ]);
    }
}
