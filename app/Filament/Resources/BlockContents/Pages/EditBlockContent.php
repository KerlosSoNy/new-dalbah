<?php

namespace App\Filament\Resources\BlockContents\Pages;

use App\Filament\Resources\BlockContents\BlockContentResource;
use App\Jobs\BlockContentTransformationJob;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Storage;

class EditBlockContent extends EditRecord
{
    protected static string $resource = BlockContentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        foreach ($data['details'] as &$item) {
            unset($item['details']);
        }
        return $data;
    }

    protected function afterSave(): void
    {
        // Create a structured array for details
        BlockContentTransformationJob::dispatch($this->record);
    }
}
