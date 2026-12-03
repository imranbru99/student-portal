<?php

namespace App\Filament\DeskWidgets;

use App\Models\StudentPortalRecord;
use App\Models\StudentPortalParty;
use App\Models\StudentPortalCash;
use App\Models\StudentPortalCrew;
use App\Models\StudentPortalSupply;
use App\Models\StudentPortalDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Student Portal', (string) StudentPortalRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Student Portal', (string) StudentPortalParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live party rows')->color('primary'),            Stat::make('Money · Civicroom', (string) StudentPortalCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Auckland', (string) StudentPortalCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Student Portal', (string) StudentPortalSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Civicroom', (string) StudentPortalDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live diary rows')->color('primary'),
        ];
    }
}
