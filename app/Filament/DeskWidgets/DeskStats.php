<?php

namespace App\Filament\DeskWidgets;

use App\Models\InvoiceSalonRecord;
use App\Models\InvoiceSalonParty;
use App\Models\InvoiceSalonCash;
use App\Models\InvoiceSalonCrew;
use App\Models\InvoiceSalonSupply;
use App\Models\InvoiceSalonDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Invoice Salon', (string) InvoiceSalonRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Invoice Salon', (string) InvoiceSalonParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live party rows')->color('primary'),            Stat::make('Money · Marrowfield', (string) InvoiceSalonCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Sydney', (string) InvoiceSalonCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Invoice Salon', (string) InvoiceSalonSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Marrowfield', (string) InvoiceSalonDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live diary rows')->color('primary'),
        ];
    }
}
