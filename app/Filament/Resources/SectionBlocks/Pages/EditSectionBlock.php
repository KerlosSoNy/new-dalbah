<?php

namespace App\Filament\Resources\SectionBlocks\Pages;

use App\Filament\Resources\SectionBlocks\SectionBlockResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditSectionBlock extends EditRecord
{
    protected static string $resource = SectionBlockResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
