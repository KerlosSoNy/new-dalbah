<?php

namespace App\Filament\Resources\Products\Tables;

use App\Models\Product;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Colors\Color;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order', 'asc')
            ->columns([
                TextColumn::make('category.name_en')
                    ->label(__('products.table.columns.category_id'))
                    ->formatStateUsing(fn($state) => config('app.locale') === 'en' ? $state->name_en : $state->name_ar)
                    ->numeric()
                    ->badge()
                    ->color(Color::Teal)
                    ->sortable(),
                TextColumn::make('title_en')
                    ->label(__('products.table.columns.title_en'))
                    ->searchable(),
                TextColumn::make('title_ar')
                    ->label(__('products.table.columns.title_ar'))
                    ->searchable(),
                TextColumn::make('views_count')
                    ->label(__('products.table.columns.views_count'))
                    ->badge()
                    ->color(fn($state) => $state > 0 ? Color::Green : Color::Gray)
                    ->numeric()
                    ->sortable(),
                TextColumn::make('items_count')
                    ->label(__('products.table.columns.items_count'))
                    ->counts('items')
                    ->badge()
                    ->color(fn($state) => $state > 0 ? Color::Green : Color::Gray)
                    ->numeric()
                    ->sortable(),
                TextColumn::make('sort_order')
                    ->label(__('products.table.columns.sort_order'))
                    ->badge()
                    ->numeric()
                    ->sortable(),
                IconColumn::make('is_published')
                    ->label(__('products.table.columns.is_published'))
                    ->boolean(),
                IconColumn::make('is_featured')
                    ->label(__('products.table.columns.is_featured'))
                    ->boolean(),
                TextColumn::make('published_at')
                    ->label(__('products.table.columns.published_at'))
                    ->placeholder(__('products.table.not_published'))
                    ->date()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label(__('products.table.columns.created_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label(__('products.table.columns.updated_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make()
                    ->hiddenLabel(),
                EditAction::make()
                    ->hiddenLabel(),
                // Handle publish status
                Action::make('change_publish_status')
                    ->label(__('products.table.actions.change_publish_status'))
                    ->color(fn($record) => !$record->is_published ? Color::Green : Color::Red)
                    ->icon(fn($record) => !$record->is_published ? 'heroicon-o-check-circle' : 'heroicon-o-x-circle')
                    ->hiddenLabel()
                    ->action(function (Product $record) {
                        $record->update([
                            'is_published' => !$record->is_published,
                        ]);
                    }),

                // Handle featured status
                Action::make('change_featured_status')
                    ->label(__('products.table.actions.change_featured_status'))
                    ->color(fn($record) => !$record->is_featured ? Color::Orange : Color::Gray)
                    ->icon(fn($record) => !$record->is_featured ? 'heroicon-o-star' : 'heroicon-o-star')
                    ->hiddenLabel()
                    ->action(function (Product $record) {
                        $record->update([
                            'is_featured' => !$record->is_featured,
                        ]);
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label(__('products.table.actions.bulk_delete')),
                ]),
            ]);
    }
}
