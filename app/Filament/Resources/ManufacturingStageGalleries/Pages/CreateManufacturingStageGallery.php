<?php

namespace App\Filament\Resources\ManufacturingStageGalleries\Pages;

use App\Filament\Resources\ManufacturingStageGalleries\ManufacturingStageGalleryResource;
use Filament\Resources\Pages\CreateRecord;

class CreateManufacturingStageGallery extends CreateRecord
{
    protected static string $resource = ManufacturingStageGalleryResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if($data['is_published'] && empty($data['published_at'])) {
            $data['published_at'] = now();
        }
        if (!$data['is_published']) {
            $data['published_at'] = null;
        }
        return $data;
    }
}
