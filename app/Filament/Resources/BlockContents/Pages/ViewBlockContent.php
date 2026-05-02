<?php

namespace App\Filament\Resources\BlockContents\Pages;

use App\Filament\Resources\BlockContents\BlockContentResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewBlockContent extends ViewRecord
{
    protected static string $resource = BlockContentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
