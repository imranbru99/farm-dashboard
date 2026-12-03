<?php

namespace App\Filament\DeskWidgets;

use App\Models\FarmDashboardRecord;
use App\Models\FarmDashboardParty;
use App\Models\FarmDashboardCash;
use App\Models\FarmDashboardCrew;
use App\Models\FarmDashboardSupply;
use App\Models\FarmDashboardDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Farm Dashboard', (string) FarmDashboardRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Farm Dashboard', (string) FarmDashboardParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live party rows')->color('primary'),            Stat::make('Money · Brightpost', (string) FarmDashboardCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Auckland', (string) FarmDashboardCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Farm Dashboard', (string) FarmDashboardSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Brightpost', (string) FarmDashboardDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live diary rows')->color('primary'),
        ];
    }
}
