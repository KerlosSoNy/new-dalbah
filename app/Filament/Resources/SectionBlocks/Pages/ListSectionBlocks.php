<?php

namespace App\Filament\Resources\SectionBlocks\Pages;

use App\Filament\Imports\SectionBlockImporter;
use App\Filament\Resources\SectionBlocks\SectionBlockResource;
use App\Models\SectionBlock;
use Filament\Actions\CreateAction;
use Filament\Actions\ImportAction;
use Filament\Resources\Pages\ListRecords;

class ListSectionBlocks extends ListRecords
{
    protected static string $resource = SectionBlockResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
            ImportAction::make()
                ->model(SectionBlock::class)
                ->importer(SectionBlockImporter::class)
                ->label(__('section_blocks.table.actions.import')),
        ];
    }
}
