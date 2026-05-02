<?php

namespace App\Filament\Resources\ManufacturingStageGalleries\Pages;

use App\Filament\Resources\ManufacturingStageGalleries\ManufacturingStageGalleryResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditManufacturingStageGallery extends EditRecord
{
    protected static string $resource = ManufacturingStageGalleryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if($data['is_published'] && empty($data['published_at'])) {
            $data['published_at'] = now();
        } else if (!$data['is_published']) {
            $data['published_at'] = null;
        }
        return $data;
    }
}
