<?php

namespace App\Filament\Resources\SectionBlocks\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ExportAction;
use Filament\Actions\ViewAction;
use Filament\Support\Colors\Color;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;

class SectionBlocksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->reorderable('position')
            ->modifyQueryUsing(function ($query) {
                return $query->orderBy('position', 'asc');
            })
            ->groups([
                Group::make('section.page.title')
                    ->collapsible()
                    ->label(__('section_blocks.table.columns.page_title'))
                    ->getTitleFromRecordUsing(fn($record) => $record->section->page->title)
            ])
            ->columns([
                TextColumn::make('section.title')
                    ->label(__('section_blocks.table.columns.section_id'))
                    ->numeric()
                    ->sortable(),
                TextColumn::make('title')
                    ->label(__('section_blocks.table.columns.title'))
                    ->sortable()
                    ->searchable(),
                TextColumn::make('key')
                    ->label(__('section_blocks.table.columns.key'))
                    ->badge()
                    ->color(Color::Indigo)
                    ->sortable()
                    ->searchable(),
                TextColumn::make('section.page.title')
                    ->label(__('section_blocks.table.columns.page_title'))
                    ->badge()
                    ->color(Color::Teal)
                    ->sortable()
                    ->searchable(),
                TextColumn::make('position')
                    ->label(__('section_blocks.table.columns.order'))
                    ->badge()
                    ->color(Color::Pink)
                    ->numeric()
                    ->sortable(),
                IconColumn::make('is_active')
                    ->label(__('section_blocks.table.columns.is_active'))
                    ->boolean(),
                TextColumn::make('created_at')
                    ->label(__('section_blocks.table.columns.created_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label(__('section_blocks.table.columns.updated_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                // ViewAction::make()
                //     ->hiddenLabel(),
                EditAction::make()
                    ->hiddenLabel(),
                // DeleteAction::make()
                //     ->hiddenLabel(),

                // Change Active Status
                // Action::make('changeActiveStatus')
                //     ->label(__('section_blocks.table.actions.change_active_status'))
                //     ->icon(fn($record) => $record->is_active ? 'heroicon-o-x-circle' : 'heroicon-o-check-circle')
                //     ->hiddenLabel()
                //     ->color(fn($record) => $record->is_active ? Color::Red : Color::Green)
                //     ->action(function ($record) {
                //         $record->is_active = !$record->is_active;
                //         $record->save();
                //     }),
            ])
            ->toolbarActions([
                ExportAction::make()
                    ->exporter(\App\Filament\Exports\SectionBlockExporter::class),
                // BulkActionGroup::make([
                //     DeleteBulkAction::make(),
                // ]),
            ]);
    }
}
