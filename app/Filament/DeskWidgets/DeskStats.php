<?php

namespace App\Filament\DeskWidgets;

use App\Models\QuoteSalonRecord;
use App\Models\QuoteSalonParty;
use App\Models\QuoteSalonCash;
use App\Models\QuoteSalonCrew;
use App\Models\QuoteSalonSupply;
use App\Models\QuoteSalonDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Quote Salon', (string) QuoteSalonRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Quote Salon', (string) QuoteSalonParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Summitloft', (string) QuoteSalonCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Amsterdam', (string) QuoteSalonCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Quote Salon', (string) QuoteSalonSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Summitloft', (string) QuoteSalonDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
