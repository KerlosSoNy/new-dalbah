<?php

namespace App\Filament\Resources\PageSections\Tables;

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

class PageSectionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->reorderable('order')
            ->modifyQueryUsing(function ($query) {
                return $query->orderBy('page_id', 'asc')
                    ->orderBy('order', 'asc');
            })
            ->groups([
                Group::make('page.title')
                    ->label(__('pages.table.columns.page'))
                    ->collapsible(),
            ])
            ->columns([
                TextColumn::make('id')
                    ->label('#')
                    ->badge()
                    ->color(Color::Cyan)
                    ->sortable(),
                TextColumn::make('page.title')
                    ->label(__('pages.table.columns.page'))
                    ->searchable()
                    ->badge()
                    ->color(Color::Cyan)
                    ->sortable(),
                TextColumn::make('title')
                    ->label(__('pages.table.columns.title'))
                    ->badge()
                    ->color(Color::Teal)
                    ->searchable(),
                TextColumn::make('key')
                    ->label(__('pages.table.columns.key'))
                    ->badge()
                    ->color(Color::Emerald)
                    ->searchable(),
                TextColumn::make('order')
                    ->label(__('pages.table.columns.order'))
                    ->numeric()
                    ->badge()
                    ->color(Color::Purple)
                    ->sortable(),
                TextColumn::make('blocks_count')
                    ->label(__('pages.table.columns.sections_count'))
                    ->counts('blocks')
                    ->badge()
                    ->color(Color::Orange)
                    ->sortable(),
                IconColumn::make('is_active')
                    ->label(__('pages.table.columns.is_active'))
                    ->boolean(),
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
                    ->label(__('pages.table.columns.trashed_filter')),
            ])
            ->recordActions([
                ViewAction::make()
                    ->hiddenLabel(),
                EditAction::make()
                    ->hiddenLabel(),
                // DeleteAction::make()
                //     ->hiddenLabel(),
                // Change Active Status
                Action::make('changeActiveStatus')
                    ->icon(fn($record) => $record->is_active ? 'heroicon-o-x-circle' : 'heroicon-o-check-circle')
                    ->hiddenLabel()
                    ->color(fn($record) => $record->is_active ? Color::Red : Color::Green)
                    ->action(function ($record) {
                        $record->is_active = !$record->is_active;
                        $record->save();
                    }),
            ])
            ->toolbarActions([
                ExportAction::make()
                    ->exporter(\App\Filament\Exports\PageSectionExporter::class),
                // BulkActionGroup::make([
                //     DeleteBulkAction::make(),
                //     ForceDeleteBulkAction::make(),
                //     RestoreBulkAction::make(),
                // ]),
            ]);
    }
}
