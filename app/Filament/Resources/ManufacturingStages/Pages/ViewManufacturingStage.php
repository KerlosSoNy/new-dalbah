<?php

namespace App\Filament\Resources\ManufacturingStages\Pages;

use App\Filament\Resources\ManufacturingStages\ManufacturingStageResource;
use App\Filament\Resources\ManufacturingStages\RelationManagers\ManufacturingStageGalleriesRelationManager;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewManufacturingStage extends ViewRecord
{
    protected static string $resource = ManufacturingStageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }

    // Relation Managers
    public function getRelationManagers(): array
    {
        return [
            ManufacturingStageGalleriesRelationManager::make(),
        ];
    }
}
