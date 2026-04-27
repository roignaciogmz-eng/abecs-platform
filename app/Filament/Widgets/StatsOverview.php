<?php

namespace App\Filament\Widgets;

use App\Models\Event;
use App\Models\User;
use App\Models\EventRegistration;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Événements', Event::count())
                ->description('Nombre total d\'événements')
                ->icon('heroicon-o-calendar'),

            Stat::make('Utilisateurs', User::count())
                ->description('Nombre total d\'utilisateurs')
                ->color('success')
                ->icon('heroicon-o-users'),

            Stat::make('Inscriptions', EventRegistration::count())
                ->description('Nombre total d\'inscriptions')
                ->icon('heroicon-o-ticket'),
        ];
    }
}