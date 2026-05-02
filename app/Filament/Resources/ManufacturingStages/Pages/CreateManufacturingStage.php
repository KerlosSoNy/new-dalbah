<?php

namespace App\Filament\Resources\ManufacturingStages\Pages;

use App\Filament\Resources\ManufacturingStages\ManufacturingStageResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Str;

class CreateManufacturingStage extends CreateRecord
{
    protected static string $resource = ManufacturingStageResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['slug'] = Str::slug($data['title_en']);
        return $data;
    }
}
