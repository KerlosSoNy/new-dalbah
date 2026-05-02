<?php

namespace App\Filament\Resources\Categories\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Colors\Color;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\ColorColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;

class CategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->groups([
                Group::make('type')
                    ->collapsible()
                    ->label(__('categories.table.columns.type'))
                    ->getTitleFromRecordUsing(fn($record) => __('categories.options.type.' . $record->type))
            ])
            ->reorderable('sort_order')
            ->defaultSort('sort_order', 'asc')
            ->columns([
                SpatieMediaLibraryImageColumn::make('image')
                    ->label(__('categories.table.columns.image'))
                    ->collection('category_images')
                    ->circular()
                    ->defaultImageUrl(fn($record) => 'https://ui-avatars.com/api/?name=' . urlencode($record->name_en) . '&color=7F9CF5&background=EBF4FF')
                    ->imageSize(50),
                TextColumn::make('name_en')
                    ->label(__('categories.table.columns.name_en'))
                    ->searchable()
                    ->sortable()
                    ->limit(40)
                    ->tooltip(fn($record) => $record->name_en),
                TextColumn::make('name_ar')
                    ->label(__('categories.table.columns.name_ar'))
                    ->searchable()
                    ->sortable()
                    ->limit(40)
                    ->tooltip(fn($record) => $record->name_ar),
                TextColumn::make('slug')
                    ->label(__('categories.table.columns.slug'))
                    ->searchable()
                    ->sortable()
                    ->limit(40)
                    ->tooltip(fn($record) => $record->slug)
                    ->badge()
                    ->color(Color::Indigo),
                TextColumn::make('type')
                    ->label(__('categories.table.columns.type'))
                    ->searchable()
                    ->formatStateUsing(fn($state) => __('categories.options.type.' . $state))
                    ->sortable()
                    ->limit(40)
                    ->tooltip(fn($record) => $record->type)
                    ->badge()
                    ->color(Color::Teal),
                TextColumn::make('sort_order')
                    ->label(__('categories.table.columns.sort_order'))
                    ->sortable()
                    ->badge()
                    ->color(Color::Teal),
                TextColumn::make('description')
                    ->label(__('categories.table.columns.description'))
                    ->limit(40)
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->tooltip(fn($record) => $record->description),
                ColorColumn::make('color')
                    ->label(__('categories.table.columns.color'))
                    ->toggleable(isToggledHiddenByDefault: true),
                ToggleColumn::make('is_active')
                    ->label(__('categories.table.columns.is_active'))
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label(__('categories.table.columns.created_at'))
                    ->dateTime('Y-m-d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label(__('categories.table.columns.updated_at'))
                    ->dateTime('Y-m-d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                // Add professional filters if needed, e.g. is_active, color, etc.
                // Filter by type
                SelectFilter::make('type')
                    ->options([
                        'faq' => __('categories.options.type.faq'),
                        'article' => __('categories.options.type.article'),
                        'gallery' => __('categories.options.type.gallery'),
                        'product' => __('categories.options.type.product'),
                    ])
                    ->native()
                    ->searchable()
                    ->preload()
                    ->placeholder(__('categories.table.filters.type.all')),
            ])
            ->recordActions([
                ViewAction::make()
                    ->hiddenLabel(),
                EditAction::make()
                    ->hiddenLabel(),
                DeleteAction::make()
                    ->hiddenLabel(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
