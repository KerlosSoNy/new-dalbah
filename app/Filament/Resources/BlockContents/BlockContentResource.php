<?php

namespace App\Filament\Resources\BlockContents;

use App\Filament\Resources\BlockContents\Pages\CreateBlockContent;
use App\Filament\Resources\BlockContents\Pages\EditBlockContent;
use App\Filament\Resources\BlockContents\Pages\ListBlockContents;
use App\Filament\Resources\BlockContents\Pages\ViewBlockContent;
use App\Filament\Resources\BlockContents\Schemas\BlockContentForm;
use App\Filament\Resources\BlockContents\Schemas\BlockContentInfolist;
use App\Filament\Resources\BlockContents\Tables\BlockContentsTable;
use App\Models\BlockContent;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class BlockContentResource extends Resource
{
    protected static ?string $model = BlockContent::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?int $navigationSort = 4; // Adjusted sort order for navigation

    public static function form(Schema $schema): Schema
    {
        return BlockContentForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return BlockContentInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BlockContentsTable::configure($table);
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
            'index' => ListBlockContents::route('/'),
            'create' => CreateBlockContent::route('/create'),
            'view' => ViewBlockContent::route('/{record}'),
            'edit' => EditBlockContent::route('/{record}/edit'),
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
        return __('translations.groups.pages');
    }

    public static function getNavigationLabel(): string
    {
        return __('translations.labels.block-contents');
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
        return __('translations.models.block-content');
    }

    public static function getPluralModelLabel(): string
    {
        return __('translations.plural-models.block-content');
    }
}
