<?php

namespace App\Filament\Resources\Pages\Tables;

use App\Models\Page;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ExportAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Support\Colors\Color;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class PagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('#')
                    ->badge()
                    ->color(Color::Cyan)
                    ->searchable(),
                TextColumn::make('title')
                    ->label(__('pages.table.columns.title'))
                    ->searchable(),
                TextColumn::make('key')
                    ->label(__('pages.table.columns.key'))
                    ->copyable()
                    ->badge()
                    ->color(Color::Purple)
                    ->searchable(),
                TextColumn::make('sections_count')
                    ->label(__('pages.table.columns.sections_count'))
                    ->counts('sections')
                    ->badge()
                    ->color(fn($record) => $record->sections_count > 0 ? Color::Cyan : Color::Gray)
                    ->searchable(),
                TextColumn::make('order')
                    ->label(__('pages.table.columns.order'))
                    ->badge()
                    ->color(Color::Cyan)
                    ->numeric()
                    ->sortable(),
                IconColumn::make('is_published')
                    ->label(__('pages.table.columns.is_published'))
                    ->boolean(),
                TextColumn::make('published_at')
                    ->label(__('pages.table.columns.published_at'))
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label(__('pages.table.columns.created_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label(__('pages.table.columns.updated_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_at')
                    ->label(__('pages.table.columns.deleted_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TrashedFilter::make()
                    ->label(__('pages.table.filters.trashed_filter')),
            ])
            ->recordActions([
                ViewAction::make()
                    ->hiddenLabel(),
                EditAction::make()
                    ->hiddenLabel(),
                // DeleteAction::make()
                //     ->hiddenLabel(),
                // Change published status
                Action::make('change_published_status')
                    ->icon(fn($record) => $record->is_published ? 'heroicon-o-check-circle' : 'heroicon-o-x-circle')
                    ->color(fn($record) => $record->is_published ? 'success' : 'danger')
                    ->hiddenLabel()
                    ->action(function (Page $record) {
                        $record->is_published = !$record->is_published;
                        $record->save();
                    }),
            ])
            ->headerActions([])
            ->toolbarActions([
                ExportAction::make()
                    ->exporter(\App\Filament\Exports\PageExporter::class),
                // BulkActionGroup::make([
                //     DeleteBulkAction::make()
                //         ->disabled(),
                //     ForceDeleteBulkAction::make(),
                //     RestoreBulkAction::make()
                // ]),
            ]);
    }
}
