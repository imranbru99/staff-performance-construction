<?php

namespace App\Filament\DeskWidgets;

use App\Models\StaffPerformanceConstructionRecord;
use App\Models\StaffPerformanceConstructionParty;
use App\Models\StaffPerformanceConstructionCash;
use App\Models\StaffPerformanceConstructionCrew;
use App\Models\StaffPerformanceConstructionSupply;
use App\Models\StaffPerformanceConstructionDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Staff Performance Construction', (string) StaffPerformanceConstructionRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Staff Performance Construction', (string) StaffPerformanceConstructionParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live party rows')->color('primary'),            Stat::make('Money · Riveryard', (string) StaffPerformanceConstructionCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Lagos', (string) StaffPerformanceConstructionCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Staff Performance Construction', (string) StaffPerformanceConstructionSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Riveryard', (string) StaffPerformanceConstructionDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live diary rows')->color('primary'),
        ];
    }
}
