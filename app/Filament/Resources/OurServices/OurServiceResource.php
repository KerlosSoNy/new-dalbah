<?php

namespace App\Filament\Resources\OurServices;

use App\Filament\Resources\OurServices\Pages\CreateOurService;
use App\Filament\Resources\OurServices\Pages\EditOurService;
use App\Filament\Resources\OurServices\Pages\ListOurServices;
use App\Filament\Resources\OurServices\Pages\ViewOurService;
use App\Filament\Resources\OurServices\Schemas\OurServiceForm;
use App\Filament\Resources\OurServices\Schemas\OurServiceInfolist;
use App\Filament\Resources\OurServices\Tables\OurServicesTable;
use App\Models\OurService;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class OurServiceResource extends Resource
{
    protected static ?string $model = OurService::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'title_en';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return OurServiceForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return OurServiceInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return OurServicesTable::configure($table);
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
            'index' => ListOurServices::route('/'),
            'create' => CreateOurService::route('/create'),
            'view' => ViewOurService::route('/{record}'),
            'edit' => EditOurService::route('/{record}/edit'),
        ];
    }

    public static function getNavigationGroup(): string
    {
        return __('translations.groups.services');
    }

    public static function getNavigationLabel(): string
    {
        return __('translations.labels.our-services');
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
        return __('translations.models.our-service');
    }

    public static function getPluralModelLabel(): string
    {
        return __('translations.plural-models.our-services');
    }
}
