<?php

namespace App\Filament\DeskWidgets;

use App\Models\QuoteGeneratorManufacturingRecord;
use App\Models\QuoteGeneratorManufacturingParty;
use App\Models\QuoteGeneratorManufacturingCash;
use App\Models\QuoteGeneratorManufacturingCrew;
use App\Models\QuoteGeneratorManufacturingSupply;
use App\Models\QuoteGeneratorManufacturingDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Quote Generator Manufacturing', (string) QuoteGeneratorManufacturingRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Quote Generator Manufacturing', (string) QuoteGeneratorManufacturingParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live party rows')->color('primary'),            Stat::make('Money · Keelhouse', (string) QuoteGeneratorManufacturingCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Karachi', (string) QuoteGeneratorManufacturingCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Quote Generator Manufacturing', (string) QuoteGeneratorManufacturingSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Keelhouse', (string) QuoteGeneratorManufacturingDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live diary rows')->color('primary'),
        ];
    }
}
