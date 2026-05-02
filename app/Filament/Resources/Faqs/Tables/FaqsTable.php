<?php

namespace App\Filament\Resources\Faqs\Tables;

use App\Models\Faq;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Colors\Color;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;

class FaqsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->groups([
                Group::make('category.name_en')
                    ->collapsible()
                    ->label(__('faq.table.columns.category'))
                    ->getTitleFromRecordUsing(fn($record) => $record->category->name_en)
            ])
            ->columns([
                TextColumn::make('question_en')
                    ->label(__('faq.table.columns.question_en'))
                    ->searchable()
                    ->sortable()
                    ->limit(60)
                    ->tooltip(fn($record) => $record->answer_en)
                    ->visible(fn() => app()->getLocale() === 'en'),

                TextColumn::make('question_ar')
                    ->label(__('faq.table.columns.question_ar'))
                    ->searchable()
                    ->sortable()
                    ->limit(60)
                    ->tooltip(fn($record) => $record->answer_ar)
                    ->visible(fn() => app()->getLocale() === 'ar'),

                TextColumn::make('category.name_en')
                    ->label(__('faq.table.columns.category'))
                    ->sortable()
                    ->searchable()
                    ->limit(40)
                    ->badge()
                    ->color(Color::Purple)
                    ->tooltip(fn($record) => optional($record->category)->name_en)
                    ->visible(fn() => app()->getLocale() === 'en'),

                TextColumn::make('category.name_ar')
                    ->label(__('faq.table.columns.category'))
                    ->sortable()
                    ->searchable()
                    ->limit(40)
                    ->badge()
                    ->color(Color::Purple)
                    ->tooltip(fn($record) => optional($record->category)->name_ar)
                    ->visible(fn() => app()->getLocale() === 'ar'),

                // Service in case of faq
                TextColumn::make('service.title_en')
                    ->label(__('faq.table.columns.service'))
                    ->sortable()
                    ->searchable()
                    ->limit(40)
                    ->placeholder(__('faq.table.placeholders.none'))
                    ->badge()
                    ->color(Color::Teal)
                    ->tooltip(fn($record) => optional($record->service)->title_en)
                    ->visible(fn() => app()->getLocale() === 'en'),

                TextColumn::make('service.title_ar')
                    ->label(__('faq.table.columns.service'))
                    ->sortable()
                    ->searchable()
                    ->placeholder(__('faq.table.placeholders.none'))
                    ->limit(40)
                    ->badge()
                    ->color(Color::Teal)
                    ->tooltip(fn($record) => optional($record->service)->title_ar)
                    ->visible(fn() => app()->getLocale() === 'ar'),

                TextColumn::make('tags')
                    ->label(__('faq.table.columns.tags'))
                    ->formatStateUsing(fn($state) => is_array($state) ? implode(', ', $state) : $state)
                    ->badge()
                    ->color(Color::Indigo)
                    ->limit(30)
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->tooltip(fn($record) => is_array($record->tags) ? implode(', ', $record->tags) : $record->tags),

                TextColumn::make('sort_order')
                    ->label(__('faq.table.columns.sort_order'))
                    ->numeric()
                    ->sortable()
                    ->badge()
                    ->color(Color::Teal)
                    ->alignCenter()
                    ->color(Color::Gray),

                IconColumn::make('is_active')
                    ->label(__('faq.table.columns.is_active'))
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->color(fn($state) => $state ? 'success' : 'danger')
                    ->sortable(),

                IconColumn::make('is_featured')
                    ->label(__('faq.table.columns.is_featured'))
                    ->boolean()
                    ->trueIcon('heroicon-o-star')
                    ->falseIcon('heroicon-o-star')
                    ->color(fn($state) => $state ? 'warning' : 'gray')
                    ->sortable(),

                TextColumn::make('views')
                    ->label(__('faq.table.columns.views'))
                    ->numeric()
                    ->sortable()
                    ->badge()
                    ->alignCenter()
                    ->color(Color::Amber),

                TextColumn::make('created_at')
                    ->label(__('faq.table.columns.created_at'))
                    ->dateTime('Y-m-d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label(__('faq.table.columns.updated_at'))
                    ->dateTime('Y-m-d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                // Add professional filters if needed, e.g. is_active, is_featured, category, etc.
            ])
            ->recordActions([
                ViewAction::make()
                    ->label(__('faq.table.actions.view'))
                    ->hiddenLabel()
                    ->icon('heroicon-o-eye'),
                EditAction::make()
                    ->label(__('faq.table.actions.edit'))
                    ->hiddenLabel()
                    ->icon('heroicon-o-pencil-square'),
                // Change featured status
                Action::make('change_featured_status')
                    ->icon(fn($record) => $record->is_featured ? 'heroicon-o-star' : 'heroicon-o-star')
                    ->color(fn($record) => $record->is_featured ? 'warning' : 'gray')
                    ->hiddenLabel()
                    ->action(function (Faq $record) {
                        $record->is_featured = !$record->is_featured;
                        $record->save();
                    }),
                // Change active status
                Action::make('change_active_status')
                    ->icon(fn($record) => $record->is_active ? 'heroicon-o-check-circle' : 'heroicon-o-x-circle')
                    ->color(fn($record) => $record->is_active ? 'success' : 'danger')
                    ->hiddenLabel()
                    ->action(function (Faq $record) {
                        $record->is_active = !$record->is_active;
                        $record->save();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label(__('faq.table.actions.delete_selected'))
                        ->color('danger'),
                ]),
            ]);
    }
}
