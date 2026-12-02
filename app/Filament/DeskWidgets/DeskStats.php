<?php

namespace App\Filament\DeskWidgets;

use App\Models\UserRolesFoodRecord;
use App\Models\UserRolesFoodParty;
use App\Models\UserRolesFoodCash;
use App\Models\UserRolesFoodCrew;
use App\Models\UserRolesFoodSupply;
use App\Models\UserRolesFoodDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('User Roles Food', (string) UserRolesFoodRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · User Roles Food', (string) UserRolesFoodParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live party rows')->color('primary'),            Stat::make('Money · Nimbusdesk', (string) UserRolesFoodCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Mumbai', (string) UserRolesFoodCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · User Roles Food', (string) UserRolesFoodSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Nimbusdesk', (string) UserRolesFoodDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live diary rows')->color('primary'),
        ];
    }
}
