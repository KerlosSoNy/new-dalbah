<?php

namespace App\Filament\Resources\SectionBlocks;

use App\Filament\Resources\SectionBlocks\Pages\CreateSectionBlock;
use App\Filament\Resources\SectionBlocks\Pages\EditSectionBlock;
use App\Filament\Resources\SectionBlocks\Pages\ListSectionBlocks;
use App\Filament\Resources\SectionBlocks\Pages\ViewSectionBlock;
use App\Filament\Resources\SectionBlocks\Schemas\SectionBlockForm;
use App\Filament\Resources\SectionBlocks\Schemas\SectionBlockInfolist;
use App\Filament\Resources\SectionBlocks\Tables\SectionBlocksTable;
use App\Models\SectionBlock;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SectionBlockResource extends Resource
{
    protected static ?string $model = SectionBlock::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?int $navigationSort = 3; // Adjusted sort order for navigation

    public static function form(Schema $schema): Schema
    {
        return SectionBlockForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return SectionBlockInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SectionBlocksTable::configure($table);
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
            'index' => ListSectionBlocks::route('/'),
            'create' => CreateSectionBlock::route('/create'),
            // 'view' => ViewSectionBlock::route('/{record}'),
            'edit' => EditSectionBlock::route('/{record}/edit'),
        ];
    }

    public static function getNavigationGroup(): string
    {
        return __('translations.groups.pages');
    }

    public static function getNavigationLabel(): string
    {
        return __('translations.labels.section-blocks');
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
        return __('translations.models.section-block');
    }

    public static function getPluralModelLabel(): string
    {
        return __('translations.plural-models.section-block');
    }
}
