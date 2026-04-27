<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;
use Filament\Forms\Components\Select;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),

                TextInput::make('email')
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true),

                TextInput::make('password')
                    ->password()
                    ->required(fn ($record) => $record === null)
                    ->dehydrateStateUsing(fn ($state) => filled($state) ? Hash::make($state) : null)
                    ->dehydrated(fn ($state) => filled($state))
                    ->label('Mot de passe')
                    ->helperText('Laissez vide pour ne pas changer le mot de passe')
                    ->minLength(6),

                Select::make('role')
                    ->label('Rôle')
                    ->options([
                     'admin' => 'Administrateur',
                    'user' => 'Utilisateur',
                    ])
                    ->default('user')
                    ->required(),
            ]);
    }
}