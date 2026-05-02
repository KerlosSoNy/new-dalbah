<?php

namespace App\Filament\Resources\SectionBlocks\Pages;

use App\Filament\Resources\SectionBlocks\SectionBlockResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewSectionBlock extends ViewRecord
{
    protected static string $resource = SectionBlockResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
