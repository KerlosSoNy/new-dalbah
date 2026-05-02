<?php

namespace App\Filament\Resources\ManufacturingStageGalleries;

use App\Filament\Resources\ManufacturingStageGalleries\Pages\CreateManufacturingStageGallery;
use App\Filament\Resources\ManufacturingStageGalleries\Pages\EditManufacturingStageGallery;
use App\Filament\Resources\ManufacturingStageGalleries\Pages\ListManufacturingStageGalleries;
use App\Filament\Resources\ManufacturingStageGalleries\Schemas\ManufacturingStageGalleryForm;
use App\Filament\Resources\ManufacturingStageGalleries\Tables\ManufacturingStageGalleriesTable;
use App\Models\ManufacturingStageGallery;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ManufacturingStageGalleryResource extends Resource
{
    protected static ?string $model = ManufacturingStageGallery::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?int $navigationSort = 7;

    protected static ?string $recordTitleAttribute = 'title_en';

    public static function form(Schema $schema): Schema
    {
        return ManufacturingStageGalleryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ManufacturingStageGalleriesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListManufacturingStageGalleries::route('/'),
            'create' => CreateManufacturingStageGallery::route('/create'),
            'edit' => EditManufacturingStageGallery::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }

    public static function getNavigationGroup(): string
    {
        return __('translations.groups.content');
    }

    public static function getNavigationLabel(): string
    {
        return __('translations.labels.manufacturing-stage-galleries');
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return static::getModel()::count() > 10 ? 'warning' : 'primary';
    }

    public static function getModelLabel(): string
    {
        return __('translations.models.manufacturing-stage-gallery');
    }

    public static function getPluralModelLabel(): string
    {
        return __('translations.plural-models.manufacturing-stage-galleries');
    }
}
