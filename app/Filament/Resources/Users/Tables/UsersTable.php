<?php

namespace App\Filament\Resources\Users\Tables;

use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label(__('users.fields.name'))
                    ->searchable(),
                TextColumn::make('email')
                    ->label(__('users.fields.email'))
                    ->searchable(),
                TextColumn::make('email_verified_at')
                    ->label(__('users.fields.email_verified_at'))
                    ->color(fn(User $record) => $record->email_verified_at ? 'success' : 'danger')
                    ->badge()
                    ->formatStateUsing(fn(User $record) => $record->email_verified_at ? __('users.table.columns.email_verified') : __('users.table.columns.email_unverified'))
                    ->dateTime()
                    ->sortable(),
                IconColumn::make('is_active')
                    ->label(__('users.fields.is_active'))
                    ->boolean(),
                IconColumn::make('has_email_authentication')
                    ->label(__('users.fields.has_email_authentication'))
                    ->boolean(),
                TextColumn::make('created_at')
                    ->label(__('users.fields.created_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label(__('users.fields.updated_at'))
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
                // Make email verified
                Action::make('make_email_verified')
                    ->label(__('users.table.actions.make_email_verified'))
                    ->hiddenLabel()
                    ->visible(fn(User $record) => $record->email_verified_at === null)
                    ->color('success')
                    ->icon('heroicon-o-envelope')
                    ->action(function (User $record) {
                        $record->email_verified_at = now();
                        $record->save();
                    }),

                // Deactivate User
                Action::make('deactivate_user')
                    ->label(__('users.table.actions.deactivate_user'))
                    ->visible(fn(User $record) => $record->is_active && $record->id !== auth()->id())
                    ->color('danger')
                    ->icon('heroicon-o-x-circle')
                    ->action(function (User $record) {
                        $record->is_active = false;
                        $record->save();
                    }),

                // Activate User
                Action::make('activate_user')
                    ->label(__('users.table.actions.activate_user'))
                    ->visible(fn(User $record) => !$record->is_active || !$record->id === auth()->id())
                    ->color('success')
                    ->icon('heroicon-o-check-circle')
                    ->action(function (User $record) {
                        $record->is_active = true;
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
