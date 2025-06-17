<?php

namespace App\Filament\Resources\QuestionResource\RelationManagers;

use App\Filament\Resources\AnswerResource;
use App\Models\Answer;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class AnswersRelationManager extends RelationManager
{
    protected static string $relationship = 'answers';

    public function form(Form $form): Form
    {
        return $form
            ->schema(Answer::getForm($this->getOwnerRecord()->id));
    }

    public function table(Table $table): Table
    {
        return AnswerResource::table($table)
            ->recordTitleAttribute('id')
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ]);
    }
}
