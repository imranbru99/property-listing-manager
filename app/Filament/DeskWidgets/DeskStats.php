<?php

namespace App\Filament\DeskWidgets;

use App\Models\PropertyListingManagerRecord;
use App\Models\PropertyListingManagerParty;
use App\Models\PropertyListingManagerCash;
use App\Models\PropertyListingManagerCrew;
use App\Models\PropertyListingManagerSupply;
use App\Models\PropertyListingManagerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Property Listing Manager', (string) PropertyListingManagerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Property Listing Manager', (string) PropertyListingManagerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live party rows')->color('primary'),            Stat::make('Money · Northtable', (string) PropertyListingManagerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Johannesburg', (string) PropertyListingManagerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Property Listing Manager', (string) PropertyListingManagerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Northtable', (string) PropertyListingManagerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live diary rows')->color('primary'),
        ];
    }
}
