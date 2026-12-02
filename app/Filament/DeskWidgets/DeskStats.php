<?php

namespace App\Filament\DeskWidgets;

use App\Models\BaptismRow;
use App\Models\CircleMember;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Baptisms', (string) BaptismRow::query()->count())
                ->description('Fontbook')
                ->color('primary'),
            Stat::make('Households', (string) CircleMember::query()->count())
                ->description('Christianity')
                ->color('success'),
        ];
    }
}
