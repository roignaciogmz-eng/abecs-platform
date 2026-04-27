<?php

namespace App\Filament\Resources\Resources\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ResourcesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                ->label('Titre')
                ->searchable(),

            TextColumn::make('description')
                ->limit(50),

            TextColumn::make('file')
                ->label('Fichier')
                ->formatStateUsing(fn ($state) => $state ? 'Voir fichier' : '—')
                ->url(fn ($record) => $record->file 
                ? asset('storage/' . $record->file) 
                : null
    )
    ->openUrlInNewTab()
     ->icon('heroicon-o-document'),
                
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
