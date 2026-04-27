<?php

namespace App\Filament\Resources\Users\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
               TextColumn::make('name')
                  ->label('Nom')
                  ->searchable(),

                TextColumn::make('email')
                  ->searchable(),

                TextColumn::make('created_at')
                  ->dateTime()
                  ->label('Inscription')
                  ->sortable(),

                TextColumn::make('role')
                  ->label('Rôle')
                  ->badge()
                  ->colors([
                     'danger' => 'admin',
                     'success' => 'user',
    ])
                 ->formatStateUsing(fn ($state) => match ($state) {
                     'admin' => 'Administrateur',
                     'user' => 'Utilisateur',
                     default => $state,
    }),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
