<?php

namespace App\Filament\Resources\Formations\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class FormationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextInput::make('title')
                    ->label('Titre')
                    ->required()
                    ->maxLength(255),

                Textarea::make('description')
                    ->label('Description')
                    ->rows(4)
                    ->columnSpanFull(),

                TextInput::make('price')
                    ->label('Prix (FCFA)')
                    ->numeric()
                    ->required()
                    ->default(0)
                    ->prefix('FCFA'),

            ]);
    }
}