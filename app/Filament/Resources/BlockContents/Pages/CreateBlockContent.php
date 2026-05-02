<?php

namespace App\Filament\Resources\BlockContents\Pages;

use App\Filament\Resources\BlockContents\BlockContentResource;
use App\Jobs\BlockContentTransformationJob;
use Filament\Resources\Pages\CreateRecord;

class CreateBlockContent extends CreateRecord
{
    protected static string $resource = BlockContentResource::class;

    protected function afterCreate(): void
    {
        // Create a structured array for details
        BlockContentTransformationJob::dispatch($this->record);
    }
}
