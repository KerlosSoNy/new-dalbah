<?php

namespace App\Filament\Resources\SettingLevels;

use App\Filament\Resources\SettingLevels\Pages\CreateSettingLevel;
use App\Filament\Resources\SettingLevels\Pages\EditSettingLevel;
use App\Filament\Resources\SettingLevels\Pages\ListSettingLevels;
use App\Filament\Resources\SettingLevels\Schemas\SettingLevelForm;
use App\Filament\Resources\SettingLevels\Tables\SettingLevelsTable;
use App\Models\SettingLevel;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SettingLevelResource extends Resource
{
    protected static ?string $model = SettingLevel::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return SettingLevelForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SettingLevelsTable::configure($table);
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
            'index' => ListSettingLevels::route('/'),
            'create' => CreateSettingLevel::route('/create'),
            'edit' => EditSettingLevel::route('/{record}/edit'),
        ];
    }

    // public static function getEloquentQuery(): Builder
    // {
    //     return parent::getEloquentQuery()
    //         ->withoutGlobalScopes([
    //             SoftDeletingScope::class,
    //         ]);
    // }

    public static function getNavigationGroup(): string
    {
        return __('translations.groups.system-management');
    }

    public static function getNavigationLabel(): string
    {
        return __('translations.labels.setting-levels');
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
        return __('translations.models.setting-level');
    }

    public static function getPluralModelLabel(): string
    {
        return __('translations.plural-models.setting-levels');
    }
}
