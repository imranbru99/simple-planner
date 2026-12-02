<?php

namespace App\Filament\DeskWidgets;

use App\Models\QuietEntry;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Plan', (string) QuietEntry::query()->count())
                ->description('Quietplan records')
                ->color('primary'),
        ];
    }
}
