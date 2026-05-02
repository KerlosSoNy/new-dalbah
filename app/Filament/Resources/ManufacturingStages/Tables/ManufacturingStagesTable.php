<?php

namespace App\Filament\Resources\ManufacturingStages\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Support\Colors\Color;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class ManufacturingStagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->reorderable('order')
            ->defaultSort('order', 'asc')
            ->columns([
                TextColumn::make('title_en')
                    ->label(__('manufacturing_stages.table.columns.title_en'))
                    ->tooltip(fn($record) => $record->description_en)
                    ->searchable(),
                TextColumn::make('title_ar')
                    ->label(__('manufacturing_stages.table.columns.title_ar'))
                    ->tooltip(fn($record) => $record->description_ar)
                    ->searchable(),
                TextColumn::make('order')
                    ->label(__('manufacturing_stages.table.columns.order'))
                    ->numeric()
                    ->sortable()
                    ->badge()
                    ->color(Color::Purple)
                    ->label(__('manufacturing_stages.table.columns.order')),
                TextColumn::make('galleries_count')
                    ->label(__('manufacturing_stages.table.columns.galleries_count'))
                    ->counts('galleries')
                    ->badge()
                    ->color(Color::Orange)
                    ->sortable(),
                IconColumn::make('is_active')
                    ->label(__('manufacturing_stages.table.columns.is_active'))
                    ->boolean(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                ViewAction::make()->hiddenLabel(),
                EditAction::make()->hiddenLabel(),
                DeleteAction::make()->hiddenLabel()
                    ->hidden(fn($record) => $record->galleries()->count() > 0),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
