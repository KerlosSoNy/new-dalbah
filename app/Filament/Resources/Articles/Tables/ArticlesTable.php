<?php

namespace App\Filament\Resources\Articles\Tables;

use App\Models\Article;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Colors\Color;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class ArticlesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                // Main Image Column
                SpatieMediaLibraryImageColumn::make('main_image')
                    ->label(__('articles.fields.main_image'))
                    ->collection('main_image')
                    ->conversion('thumb')
                    ->circular()
                    ->imageSize(60),

                // Title Columns
                TextColumn::make('title_en')
                    ->label(__('articles.fields.title_en'))
                    ->searchable()
                    ->sortable()
                    ->description(fn($record) => $record->author_en)
                    ->limit(30)
                    ->weight('bold'),

                TextColumn::make('title_ar')
                    ->label(__('articles.fields.title_ar'))
                    ->searchable()
                    ->sortable()
                    ->description(fn($record) => $record->author_ar)
                    ->limit(30)
                    ->weight('bold'),

                // Category Column
                TextColumn::make('category.name_en')
                    ->label(__('articles.fields.category_id'))
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('primary'),

                // Status Columns
                IconColumn::make('is_active')
                    ->label(__('articles.fields.is_active'))
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->sortable(),

                IconColumn::make('is_featured')
                    ->label(__('articles.fields.is_featured'))
                    ->boolean()
                    ->trueIcon('heroicon-o-star')
                    ->falseIcon('heroicon-o-star')
                    ->trueColor('warning')
                    ->falseColor('gray')
                    ->sortable(),

                IconColumn::make('is_popular')
                    ->label(__('articles.fields.is_popular'))
                    ->boolean()
                    ->trueIcon('heroicon-o-fire')
                    ->falseIcon('heroicon-o-fire')
                    ->trueColor('danger')
                    ->falseColor('gray')
                    ->sortable(),

                // Metrics Columns
                TextColumn::make('reading_time')
                    ->label(__('articles.fields.reading_time'))
                    ->numeric()
                    ->badge()
                    ->icon('heroicon-o-clock')
                    ->color(Color::Blue)
                    ->sortable()
                    ->suffix(' ' . __('articles.fields.minutes'))
                    ->alignCenter(),

                TextColumn::make('views')
                    ->label(__('articles.fields.views'))
                    ->badge()
                    ->icon('heroicon-o-eye')
                    ->color(Color::Amber)
                    ->numeric()
                    ->sortable()
                    ->alignCenter(),

                // Date Columns
                TextColumn::make('published_at')
                    ->label(__('articles.fields.published_at'))
                    ->dateTime('Y-m-d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->label(__('articles.fields.created_at'))
                    ->dateTime('Y-m-d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label(__('articles.fields.updated_at'))
                    ->dateTime('Y-m-d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                // Status Filters
                TernaryFilter::make('is_active')
                    ->label(__('articles.fields.is_active'))
                    ->placeholder(__('articles.table.filters.is_active.all'))
                    ->trueLabel(__('articles.table.filters.is_active.active'))
                    ->falseLabel(__('articles.table.filters.is_active.inactive')),

                TernaryFilter::make('is_featured')
                    ->label(__('articles.fields.is_featured'))
                    ->placeholder(__('articles.table.filters.is_featured.all'))
                    ->trueLabel(__('articles.table.filters.is_featured.featured'))
                    ->falseLabel(__('articles.table.filters.is_featured.not_featured')),

                TernaryFilter::make('is_popular')
                    ->label(__('articles.fields.is_popular'))
                    ->placeholder(__('articles.table.filters.is_popular.all'))
                    ->trueLabel(__('articles.table.filters.is_popular.popular'))
                    ->falseLabel(__('articles.table.filters.is_popular.not_popular')),

                // Category Filter
                SelectFilter::make('category_id')
                    ->label(__('articles.fields.category_id'))
                    ->relationship('category', 'name_en')
                    ->searchable()
                    ->preload(),
            ])
            ->recordActions([
                ViewAction::make()
                    ->label(__('articles.table.actions.view'))
                    ->hiddenLabel(),
                EditAction::make()
                    ->label(__('articles.table.actions.edit'))
                    ->hiddenLabel(),
                Action::make('change_feature_status')
                    ->icon(fn($record) => $record->is_featured ? 'heroicon-o-star' : 'heroicon-o-star')
                    ->color(fn($record) => $record->is_featured ? 'warning' : 'gray')
                    ->hiddenLabel()
                    ->action(function (Article $record) {
                        $record->is_featured = !$record->is_featured;
                        $record->save();
                    }),
                Action::make('change_popular_status')
                    ->icon(fn($record) => $record->is_popular ? 'heroicon-o-fire' : 'heroicon-o-fire')
                    ->color(fn($record) => $record->is_popular ? 'danger' : 'gray')
                    ->hiddenLabel()
                    ->action(function (Article $record) {
                        $record->is_popular = !$record->is_popular;
                        $record->save();
                    }),

                // Show On website by url
                Action::make('show_on_website')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->color('success')
                    ->hiddenLabel()
                    ->url(fn($record) => route('articles.show.one', $record->slug))
                    ->openUrlInNewTab(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label(__('articles.table.actions.bulk_delete')),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->striped()
            ->paginated([10, 25, 50, 100]);
    }
}
