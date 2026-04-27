<?php

namespace App\Filament\Resources\Questions\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class QuestionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('quiz_id')
                    ->relationship('quiz', 'title')
                    ->searchable()
                    ->required()
                    ->label('Quiz'),

                Textarea::make('question')
                    ->required()
                    ->label('Question')
                    ->columnSpanFull(),
            ]);
    }
}