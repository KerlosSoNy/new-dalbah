<?php

namespace App\Filament\Resources\BlockContents\Pages;

use App\Filament\Imports\BlockContentImporter;
use App\Filament\Resources\BlockContents\BlockContentResource;
use App\Models\BlockContent;
use Filament\Actions\CreateAction;
use Filament\Actions\ImportAction;
use Filament\Resources\Pages\ListRecords;

class ListBlockContents extends ListRecords
{
    protected static string $resource = BlockContentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
            ImportAction::make()
                ->model(BlockContent::class)
                ->importer(BlockContentImporter::class)
                ->label(__('block_contents.table.actions.import')),
        ];
    }
}
