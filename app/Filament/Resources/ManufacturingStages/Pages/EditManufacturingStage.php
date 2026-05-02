<?php

namespace App\Filament\Resources\ManufacturingStages\Pages;

use App\Filament\Resources\ManufacturingStages\ManufacturingStageResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Str;

class EditManufacturingStage extends EditRecord
{
    protected static string $resource = ManufacturingStageResource::class;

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
        $data['slug'] = Str::slug($data['title_en']);
        return $data;
    }
}
