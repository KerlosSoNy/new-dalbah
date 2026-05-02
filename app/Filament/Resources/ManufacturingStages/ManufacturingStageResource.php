<?php

namespace App\Filament\Resources\ManufacturingStages;

use App\Filament\Resources\ManufacturingStages\Pages\CreateManufacturingStage;
use App\Filament\Resources\ManufacturingStages\Pages\EditManufacturingStage;
use App\Filament\Resources\ManufacturingStages\Pages\ListManufacturingStages;
use App\Filament\Resources\ManufacturingStages\Pages\ViewManufacturingStage;
use App\Filament\Resources\ManufacturingStages\Schemas\ManufacturingStageForm;
use App\Filament\Resources\ManufacturingStages\Schemas\ManufacturingStageInfolist;
use App\Filament\Resources\ManufacturingStages\Tables\ManufacturingStagesTable;
use App\Models\ManufacturingStage;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ManufacturingStageResource extends Resource
{
    protected static ?string $model = ManufacturingStage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'title_en';

    protected static ?int $navigationSort = 6;

    public static function form(Schema $schema): Schema
    {
        return ManufacturingStageForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ManufacturingStageInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ManufacturingStagesTable::configure($table);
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
            'index' => ListManufacturingStages::route('/'),
            'create' => CreateManufacturingStage::route('/create'),
            'edit' => EditManufacturingStage::route('/{record}/edit'),
            'view' => ViewManufacturingStage::route('/{record}'),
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
        return __('translations.labels.manufacturing-stages');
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
        return __('translations.models.manufacturing-stage');
    }

    public static function getPluralModelLabel(): string
    {
        return __('translations.plural-models.manufacturing-stages');
    }
}
