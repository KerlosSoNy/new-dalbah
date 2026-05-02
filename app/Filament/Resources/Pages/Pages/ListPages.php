<?php

namespace App\Filament\Resources\Pages\Pages;

use App\Filament\Imports\PageImporter;
use App\Filament\Resources\Pages\PageResource;
use App\Models\Page;
use Filament\Actions\CreateAction;
use Filament\Actions\ImportAction;
use Filament\Resources\Pages\ListRecords;

class ListPages extends ListRecords
{
    protected static string $resource = PageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
            ImportAction::make()
                ->model(Page::class)
                ->importer(PageImporter::class)
                ->label(__('pages.table.actions.import')),
        ];
    }
}
