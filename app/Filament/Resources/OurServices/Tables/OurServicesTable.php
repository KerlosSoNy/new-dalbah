<?php

namespace App\Filament\Resources\OurServices\Tables;

use App\Models\OurService;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Colors\Color;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class OurServicesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('order', 'asc')
            ->reorderable('order')
            ->columns([
                SpatieMediaLibraryImageColumn::make(__('our_services.table.columns.image'))
                    ->collection('first_image')
                    ->imageHeight(50)
                    ->defaultImageUrl(fn(OurService $record) => 'https://ui-avatars.com/api/?name=' . urlencode($record->title_en) . '&color=7F9CF5&background=EBF4FF')
                    ->circular(),
                TextColumn::make('title_en')
                    ->searchable()
                    ->label(__('our_services.table.columns.title_en')),
                TextColumn::make('title_ar')
                    ->searchable()
                    ->label(__('our_services.table.columns.title_ar')),
                TextColumn::make('description_en')
                    ->limit(50)
                    ->color(Color::Gray)
                    ->searchable()
                    ->label(__('our_services.table.columns.description_en')),
                TextColumn::make('description_ar')
                    ->limit(50)
                    ->color(Color::Gray)
                    ->searchable()
                    ->label(__('our_services.table.columns.description_ar')),
                TextColumn::make('faqs_count')
                    ->label(__('our_services.table.columns.faqs_count'))
                    ->badge()
                    ->color(fn(OurService $record) => $record->faqs_count > 0 ? 'success' : 'danger')
                    ->counts('faqs'),
                TextColumn::make('testimonials_count')
                    ->label(__('our_services.table.columns.testimonials_count'))
                    ->badge()
                    ->color(fn(OurService $record) => $record->testimonials_count > 0 ? 'success' : 'danger')
                    ->counts('testimonials'),
                IconColumn::make('active')
                    ->boolean()
                    ->label(__('our_services.table.columns.active')),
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
                // Change Active status
                Action::make('change_active_status')
                    ->hiddenLabel()
                    ->color(fn(OurService $record) => $record->active ? 'danger' : 'success')
                    ->icon(fn(OurService $record) => $record->active ? 'heroicon-o-x-circle' : 'heroicon-o-check-circle')
                    ->action(function (OurService $record) {
                        $record->active = !$record->active;
                        $record->save();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
