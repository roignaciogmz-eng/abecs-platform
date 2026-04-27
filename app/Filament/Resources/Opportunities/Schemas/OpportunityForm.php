<?php

namespace App\Filament\Resources\Opportunities\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Schema;

class OpportunityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255)
                    ->label('Titre')
                    ->placeholder('Ex: Développeur Laravel'),

                Textarea::make('description')
                    ->required()
                    ->label('Description')
                    ->placeholder('Décris l’opportunité...')
                    ->columnSpanFull(),

                Select::make('type')
                    ->options([
                        'emploi' => 'Emploi',
                        'stage' => 'Stage',
                        'formation' => 'Formation',
                        'bourse' => 'Bourse',
                    ])
                    ->required()
                    ->native(false) // 🔥 BONUS DESIGN MODERNE
                    ->searchable() // 🔥 BONUS UX
                    ->label('Type'),

                DatePicker::make('deadline')
                    ->required()
                    ->label('Date limite')
                    ->minDate(now()) // 🔥 empêche dates passées
                    ->native(false), // 🔥 calendrier moderne
            ]);
    }
}