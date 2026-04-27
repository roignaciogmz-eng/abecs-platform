<?php

namespace App\Filament\Resources\Opportunities\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;

class OpportunitiesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->label('Titre'),

                TextColumn::make('type')
                    ->badge()
                    ->colors([
                        'primary' => 'Job',
                    ])
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'Job' => 'Emploi',
                        default => $state,
                    })
                    ->label('Type'),

                TextColumn::make('deadline')
                    ->date()
                    ->sortable()
                    ->label('Date limite'),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])

            ->filters([
                SelectFilter::make('type')
                    ->options([
                        'Job' => 'Emploi',
                    ]),

                Filter::make('deadline')
                    ->form([
                        \Filament\Forms\Components\DatePicker::make('from'),
                        \Filament\Forms\Components\DatePicker::make('until'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['from'], fn ($q) => $q->whereDate('deadline', '>=', $data['from']))
                            ->when($data['until'], fn ($q) => $q->whereDate('deadline', '<=', $data['until']));
                    }),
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