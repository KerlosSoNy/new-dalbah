<?php

namespace App\Filament\Resources\NewsSliderContents;

use App\Filament\Resources\NewsSliderContents\Pages\CreateNewsSliderContent;
use App\Filament\Resources\NewsSliderContents\Pages\EditNewsSliderContent;
use App\Filament\Resources\NewsSliderContents\Pages\ListNewsSliderContents;
use App\Filament\Resources\NewsSliderContents\Schemas\NewsSliderContentForm;
use App\Filament\Resources\NewsSliderContents\Tables\NewsSliderContentsTable;
use App\Models\NewsSliderContent;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class NewsSliderContentResource extends Resource
{
    protected static ?string $model = NewsSliderContent::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'title_en';

    protected static ?int $navigationSort = 8;

    public static function form(Schema $schema): Schema
    {
        return NewsSliderContentForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return NewsSliderContentsTable::configure($table);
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
            'index' => ListNewsSliderContents::route('/'),
            'create' => CreateNewsSliderContent::route('/create'),
            'edit' => EditNewsSliderContent::route('/{record}/edit'),
        ];
    }

    public static function getNavigationGroup(): string
    {
        return __('translations.groups.content');
    }

    public static function getNavigationLabel(): string
    {
        return __('translations.labels.news-slider-contents');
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
        return __('translations.models.news-slider-content');
    }

    public static function getPluralModelLabel(): string
    {
        return __('translations.plural-models.news-slider-contents');
    }
}
