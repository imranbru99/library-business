<?php

namespace App\Filament\DeskWidgets;

use App\Models\LibraryBusinessRecord;
use App\Models\LibraryBusinessParty;
use App\Models\LibraryBusinessCash;
use App\Models\LibraryBusinessCrew;
use App\Models\LibraryBusinessSupply;
use App\Models\LibraryBusinessDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Library Business', (string) LibraryBusinessRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Library Business', (string) LibraryBusinessParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live party rows')->color('primary'),            Stat::make('Money · Nimbusdock', (string) LibraryBusinessCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Santiago', (string) LibraryBusinessCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Library Business', (string) LibraryBusinessSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Nimbusdock', (string) LibraryBusinessDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live diary rows')->color('primary'),
        ];
    }
}
