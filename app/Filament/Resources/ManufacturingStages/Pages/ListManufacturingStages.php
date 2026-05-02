<?php

namespace App\Filament\Resources\ManufacturingStages\Pages;

use App\Filament\Resources\ManufacturingStages\ManufacturingStageResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListManufacturingStages extends ListRecords
{
    protected static string $resource = ManufacturingStageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
