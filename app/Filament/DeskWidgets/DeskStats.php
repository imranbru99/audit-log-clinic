<?php

namespace App\Filament\DeskWidgets;

use App\Models\AuditLogClinicRecord;
use App\Models\AuditLogClinicParty;
use App\Models\AuditLogClinicCash;
use App\Models\AuditLogClinicCrew;
use App\Models\AuditLogClinicSupply;
use App\Models\AuditLogClinicDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Audit Log Clinic', (string) AuditLogClinicRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Audit Log Clinic', (string) AuditLogClinicParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live party rows')->color('primary'),            Stat::make('Money · Kindredandco', (string) AuditLogClinicCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Kathmandu', (string) AuditLogClinicCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Audit Log Clinic', (string) AuditLogClinicSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Kindredandco', (string) AuditLogClinicDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live diary rows')->color('primary'),
        ];
    }
}
