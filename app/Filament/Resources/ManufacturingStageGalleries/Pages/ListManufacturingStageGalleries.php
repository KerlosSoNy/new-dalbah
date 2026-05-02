<?php

namespace App\Filament\Resources\ManufacturingStageGalleries\Pages;

use App\Filament\Resources\ManufacturingStageGalleries\ManufacturingStageGalleryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListManufacturingStageGalleries extends ListRecords
{
    protected static string $resource = ManufacturingStageGalleryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
