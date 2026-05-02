<?php

namespace App\Filament\Resources\Testimonials\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Colors\Color;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TestimonialsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                SpatieMediaLibraryImageColumn::make('image')
                    ->collection('testimonial-images')
                    ->circular()
                    ->imageHeight(50)
                    ->conversion('thumb'),
                TextColumn::make('service.title_en')
                    ->label(__('testimonials.table.columns.service'))
                    ->formatStateUsing(fn($record) => config('app.locale') == 'en' ? $record->service->title_en : $record->service->title_ar)
                    ->searchable()
                    ->sortable()
                    ->placeholder(__('testimonials.table.placeholders.general')),
                TextColumn::make('name_en')
                    ->label(__('testimonials.table.columns.name_en'))
                    ->searchable(),
                TextColumn::make('name_ar')
                    ->label(__('testimonials.table.columns.name_ar'))
                    ->searchable(),
                TextColumn::make('rating')
                    ->label(__('testimonials.table.columns.rating'))
                    // 1 is the lowest rating and 5 is the highest rating
                    ->color(fn($state) => match ($state) {
                        1 => Color::Red,
                        2 => Color::Orange,
                        3 => Color::Yellow,
                        4 => Color::Blue,
                        5 => Color::Green,
                    })
                    ->badge()
                    ->numeric()
                    ->sortable(),
                TextColumn::make('position')
                    ->label(__('testimonials.table.columns.position'))
                    ->badge()
                    ->color(Color::Indigo)
                    ->numeric()
                    ->sortable(),
                TextColumn::make('job_title')
                    ->label(__('testimonials.table.columns.job_title'))
                    ->searchable(),
                IconColumn::make('active')
                    ->label(__('testimonials.table.columns.active'))
                    ->boolean(),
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
                ViewAction::make()
                    ->hiddenLabel(),
                EditAction::make()
                    ->hiddenLabel(),
                // Change active status
                Action::make('changeActiveStatus')
                    ->hiddenLabel()
                    ->color(fn($record) => $record->active ? Color::Red : Color::Green)
                    ->icon(fn($record) => $record->active ? 'heroicon-o-x-circle' : 'heroicon-o-check-circle')
                    ->action(fn($record) => $record->update(['active' => !$record->active]))
                    ->hiddenLabel(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
