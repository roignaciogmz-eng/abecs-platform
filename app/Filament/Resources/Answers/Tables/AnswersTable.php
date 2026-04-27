<?php

namespace App\Filament\Resources\Answers\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AnswersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                 TextColumn::make('question.question')
                   ->label('Question')
                   ->limit(40)
                   ->searchable(),

                TextColumn::make('answer')
                    ->label('Réponse')
                    ->searchable(),

                TextColumn::make('is_correct')
                    ->label('Statut')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state ? 'Correcte' : 'Fausse')
                    ->color(fn ($state) => $state ? 'success' : 'danger'),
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
