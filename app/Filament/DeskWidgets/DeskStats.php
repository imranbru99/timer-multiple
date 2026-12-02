<?php

namespace App\Filament\DeskWidgets;

use App\Models\NamedTimer;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Timers', (string) NamedTimer::query()->count())
                ->description('Multitimer records')
                ->color('primary'),
        ];
    }
}
