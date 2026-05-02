<?php

namespace App\Filament\Resources\ManufacturingStageGalleries\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Support\Colors\Color;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class ManufacturingStageGalleriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('manufacturingStage.title_' . config('app.locale'))
                    ->label(__('manufacturing_stage_galleries.fields.manufacturing_stage_id'))
                    ->searchable(),
                TextColumn::make('title_en')
                    ->label(__('manufacturing_stage_galleries.fields.title'))
                    ->description(fn($record) => $record->title_ar)
                    ->searchable(),
                TextColumn::make('sort_order')
                    ->label(__('manufacturing_stage_galleries.fields.sort_order'))
                    ->numeric()
                    ->badge()
                    ->color(Color::Purple)
                    ->sortable(),
                TextColumn::make('views_count')
                    ->label(__('manufacturing_stage_galleries.fields.views_count'))
                    ->numeric()
                    ->badge()
                    ->color(Color::Blue)
                    ->sortable(),
                IconColumn::make('is_published')
                    ->label(__('manufacturing_stage_galleries.fields.is_published'))
                    ->boolean(),
                IconColumn::make('is_featured')
                    ->label(__('manufacturing_stage_galleries.fields.is_featured'))
                    ->boolean(),
                TextColumn::make('published_at')
                    ->label(__('manufacturing_stage_galleries.fields.published_at'))
                    ->placeholder('N/A')
                    ->dateTime()
                    ->sortable(),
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
                EditAction::make()->hiddenLabel(),
                DeleteAction::make()->hiddenLabel(),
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
