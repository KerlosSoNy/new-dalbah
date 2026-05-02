<?php

namespace App\Filament\Resources\ManufacturingStages\RelationManagers;

use App\Filament\Resources\ManufacturingStageGalleries\ManufacturingStageGalleryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;

class ManufacturingStageGalleriesRelationManager extends RelationManager
{
    protected static string $relationship = 'galleries';

    protected static ?string $relatedResource = ManufacturingStageGalleryResource::class;

    public function table(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order', 'asc')
            ->headerActions([
                CreateAction::make(),
            ]);
    }
}
