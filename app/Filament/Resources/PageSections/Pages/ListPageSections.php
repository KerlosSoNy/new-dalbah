<?php

namespace App\Filament\Resources\PageSections\Pages;

use App\Filament\Imports\PageSectionImporter;
use App\Filament\Resources\PageSections\PageSectionResource;
use App\Models\PageSection;
use Filament\Actions\CreateAction;
use Filament\Actions\ImportAction;
use Filament\Resources\Pages\ListRecords;

class ListPageSections extends ListRecords
{
    protected static string $resource = PageSectionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
            ImportAction::make()
                ->model(PageSection::class)
                ->importer(PageSectionImporter::class)
                ->label(__('page_sections.table.actions.import')),
        ];
    }
}
