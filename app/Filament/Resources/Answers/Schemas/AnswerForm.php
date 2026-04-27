<?php

namespace App\Filament\Resources\Answers\Schemas;

use Filament\Forms\Components\Select;   
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class AnswerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('question_id')
                ->relationship('question', 'question')
                ->searchable()
                ->required()
                ->label('Question'),

            TextInput::make('answer')
                ->required()
                ->label('Réponse'),

            Toggle::make('is_correct')
                ->label('Bonne réponse')
                ->default(false),
            ]);
    }
}
