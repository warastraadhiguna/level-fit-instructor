<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DashboardStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Message Baru', User::count())
                ->icon('heroicon-o-envelope')
                // ->url(route('filament.admin.resources.messages.index')),
        ];
    }
}