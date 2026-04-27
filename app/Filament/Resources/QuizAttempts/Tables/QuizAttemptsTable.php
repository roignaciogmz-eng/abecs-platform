<?php

namespace App\Filament\Resources\QuizAttempts\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class QuizAttemptsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                // 👤 NOM
                TextColumn::make('name')
                    ->label('👤 Nom')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                // 📧 EMAIL
                TextColumn::make('email')
                    ->label('📧 Email')
                    ->searchable()
                    ->copyable(),

                // 🧠 QUIZ
                TextColumn::make('quiz.title')
                    ->label('🧠 Quiz')
                    ->searchable()
                    ->sortable(),

                // 🎯 SCORE (BADGE COULEUR)
                TextColumn::make('score')
                    ->label('🎯 Score')
                    ->badge()
                    ->color(fn ($record) => match (true) {
                        $record->score == $record->total => 'success',
                        $record->score >= ($record->total / 2) => 'warning',
                        default => 'danger',
                    })
                    ->sortable(),

                // 📊 POURCENTAGE
                TextColumn::make('percentage')
                    ->label('📊 Résultat')
                    ->badge()
                    ->color(fn ($record) => match (true) {
                        $record->total > 0 && ($record->score / $record->total) >= 0.8 => 'success',
                        $record->total > 0 && ($record->score / $record->total) >= 0.5 => 'warning',
                        default => 'danger',
                    })
                    ->getStateUsing(fn ($record) =>
                        $record->total > 0
                            ? round(($record->score / $record->total) * 100) . '%'
                            : '0%'
                    ),

                // 📅 DATE
                TextColumn::make('created_at')
                    ->label('📅 Date')
                    ->since() // 🔥 super UX (ex: "il y a 2 min")
                    ->sortable(),

            ])

            ->defaultSort('created_at', 'desc')

            ->filters([
                //
            ])

            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}