<?php

namespace App\Filament\Resources\NewsSliderContents\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Colors\Color;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class NewsSliderContentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->reorderable('order')
            ->defaultSort('order', 'asc')
            ->columns([
                TextColumn::make('title_en')
                    ->label(__('news_slider_contents.table.columns.title_en'))
                    ->searchable(),
                TextColumn::make('title_ar')
                    ->label(__('news_slider_contents.table.columns.title_ar'))
                    ->searchable(),
                IconColumn::make('is_active')
                    ->label(__('news_slider_contents.table.columns.is_active'))
                    ->boolean(),
                TextColumn::make('order')
                    ->label(__('news_slider_contents.table.columns.order'))
                    ->badge()
                    ->color(Color::Purple)
                    ->numeric()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make()->hiddenLabel(),
                DeleteAction::make()->hiddenLabel(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
