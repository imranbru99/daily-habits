<?php

namespace App\Filament\DeskWidgets;

use App\Models\DailyHabit;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Daily', (string) DailyHabit::query()->count())
                ->description('Dailymark records')
                ->color('primary'),
        ];
    }
}
