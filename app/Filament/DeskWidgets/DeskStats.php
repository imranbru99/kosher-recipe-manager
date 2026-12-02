<?php

namespace App\Filament\DeskWidgets;

use App\Models\KosherRecipe;
use App\Models\CircleMember;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Recipes', (string) KosherRecipe::query()->count())
                ->description('Kosherpot')
                ->color('primary'),
            Stat::make('Households', (string) CircleMember::query()->count())
                ->description('Judaism')
                ->color('success'),
        ];
    }
}
