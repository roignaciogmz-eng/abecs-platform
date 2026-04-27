<?php

namespace App\Filament\Resources\Events\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class EventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                   ->required()
                   ->maxLength(255),

                Textarea::make('description')
            ->columnSpanFull(),

                DatePicker::make('date')
            ->required(),

               TextInput::make('location'),

               TextInput::make('price')
               ->required()
                ->numeric()
                ->default(0)
                ->prefix('$'),
            ]);
    }
}
