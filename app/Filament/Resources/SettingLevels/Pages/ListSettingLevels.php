<?php

namespace App\Filament\Resources\SettingLevels\Pages;

use App\Filament\Resources\SettingLevels\SettingLevelResource;
use App\Models\BusinessSetting;
use App\Models\SettingLevel;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Spatie\Ray\Settings\Settings;

class ListSettingLevels extends ListRecords
{
    protected static string $resource = SettingLevelResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->disabled(fn() => SettingLevel::exists()),
        ];
    }
}
