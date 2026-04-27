<?php

namespace App\Filament\Resources\Resources\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ResourceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
           ->schema([
            TextInput::make('title')
                ->label('Titre')
                ->required(),

            Textarea::make('description')
                ->label('Description'),

            FileUpload::make('file')
                ->label('Fichier')
                ->directory('resources')
                ->disk('public'),
        ]);
    }
}
