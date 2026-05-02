<?php

namespace App\Filament\Resources\BlockContents\Tables;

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
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;

class BlockContentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->reorderable('position')
            ->modifyQueryUsing(function ($query) {
                return $query->orderBy('position', 'asc');
            })
            ->groups([
                Group::make('page.title')
                    ->collapsible()
                    ->label(__('block_contents.table.columns.page_title'))
                    ->getTitleFromRecordUsing(fn($record) => $record->page->title)
            ])
            ->columns([
                TextColumn::make('page.title')
                    ->label(__('block_contents.table.columns.page_id'))
                    ->color(Color::Teal)
                    ->badge()
                    ->searchable()
                    ->sortable(),
                TextColumn::make('section.title')
                    ->label(__('block_contents.table.columns.section_id'))
                    ->color(Color::Rose)
                    ->badge()
                    ->searchable()
                    ->sortable(),
                TextColumn::make('block.title')
                    ->label(__('block_contents.table.columns.block_id'))
                    ->color(Color::Purple)
                    ->badge()
                    ->searchable()
                    ->sortable(),
                TextColumn::make('language.name')
                    ->label(__('block_contents.table.columns.language_id'))
                    ->badge()
                    ->color(fn($record) => $record->language->is_rtl ? Color::Indigo : Color::Cyan)
                    ->sortable(),
                IconColumn::make('active')
                    ->label(__('block_contents.table.columns.active'))
                    ->boolean(),
                TextColumn::make('created_at')
                    ->label(__('block_contents.table.columns.created_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label(__('block_contents.table.columns.updated_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_at')
                    ->label(__('block_contents.table.columns.deleted_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TrashedFilter::make()
                    ->label(__('block_contents.table.filters.trashed')),
            ])
            ->recordActions([
                ViewAction::make()
                    ->hiddenLabel(),
                EditAction::make()
                    ->hiddenLabel(),
                // DeleteAction::make()
                //     ->hiddenLabel(),
                // Change active status
                // Action::make('change_active_status')
                //     ->hiddenLabel()
                //     ->icon(fn($record) => !$record->active ? 'heroicon-o-check-circle' : 'heroicon-o-x-circle')
                //     ->color(fn($record) => !$record->active ? Color::Green : Color::Red)
                //     ->action(function ($record) {
                //         $record->active = !$record->active;
                //         $record->save();
                //     }),
            ])
            ->toolbarActions([
                ExportAction::make()
                    ->exporter(\App\Filament\Exports\BlockContentExporter::class),
                // BulkActionGroup::make([
                //     DeleteBulkAction::make(),
                //     ForceDeleteBulkAction::make(),
                //     RestoreBulkAction::make(),
                // ]),
            ]);
    }
}
