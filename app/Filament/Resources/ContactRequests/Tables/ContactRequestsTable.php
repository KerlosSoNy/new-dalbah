<?php

namespace App\Filament\Resources\ContactRequests\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ContactRequestsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label(__('contact-requests.table.columns.name'))
                    ->searchable(),
                TextColumn::make('email')
                    ->label(__('contact-requests.table.columns.email'))
                    ->searchable(),
                TextColumn::make('phone')
                    ->label(__('contact-requests.table.columns.phone'))
                    ->searchable(),
                TextColumn::make('subject')
                    ->label(__('contact-requests.table.columns.subject'))
                    ->description(fn($record): string => $record->message)
                    ->searchable(),
                // TextColumn::make('message')
                //     ->label(__('contact-requests.table.columns.message'))
                //     ->searchable(),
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
                EditAction::make(),
                DeleteAction::make(),
                ViewAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
