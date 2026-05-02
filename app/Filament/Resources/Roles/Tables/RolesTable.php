<?php

namespace App\Filament\Resources\Roles\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class RolesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                //
                TextColumn::make('name')
                    ->label(__('roles.table.columns.name'))
                    ->weight(FontWeight::Bold)
                    ->searchable()
                    ->sortable()
                    ->description(fn($record) => $record->description ?? __('roles.table.descriptions.no_description'))
                    ->wrap(),

                TextColumn::make('guard_name')
                    ->label(__('roles.table.columns.type'))
                    ->icon('heroicon-s-finger-print')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'web' => 'info',
                        'api' => 'warning',
                        default => 'gray'
                    })
                    ->formatStateUsing(fn($state): string => match ($state) {
                        'web' => __('roles.table.badges.guard_types.web'),
                        'api' => __('roles.table.badges.guard_types.api'),
                        default => ucfirst($state)
                    })
                    ->sortable(),

                TextColumn::make('permissions_count')
                    ->label(__('roles.table.columns.permissions'))
                    ->counts('permissions')
                    ->icon('heroicon-s-shield-check')
                    ->badge()
                    ->color(fn(int $state): string => match (true) {
                        $state === 0 => 'gray',
                        $state <= 5 => 'warning',
                        $state <= 15 => 'success',
                        default => 'primary'
                    })
                    ->sortable()
                    ->tooltip(fn($record) => __('roles.table.tooltips.permissions', [
                        'count' => $record->permissions_count ?? 0
                    ])),

                TextColumn::make('users_count')
                    ->label(__('roles.table.columns.assigned_users'))
                    ->icon('heroicon-s-users')
                    ->counts('users')
                    ->badge()
                    ->color(fn(int $state): string => match (true) {
                        $state === 0 => 'gray',
                        $state <= 3 => 'info',
                        $state <= 10 => 'success',
                        default => 'warning'
                    })
                    ->sortable()
                    ->tooltip(fn($record) => __('roles.table.tooltips.users', [
                        'count' => $record->users_count ?? 0
                    ])),

                TextColumn::make('created_at')
                    ->label(__('roles.table.columns.created_at'))
                    ->dateTime('M j, Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->tooltip(fn($record) => $record->created_at?->format('F j, Y g:i A')),

                TextColumn::make('updated_at')
                    ->label(__('roles.table.columns.updated_at'))
                    ->dateTime('M j, Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->since()
                    ->tooltip(fn($record) => $record->updated_at?->format('F j, Y g:i A')),

                TextColumn::make('creator.name')
                    ->label(__('roles.table.columns.created_by'))
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->placeholder(__('roles.table.descriptions.system_created'))
                    ->description(fn($record) => $record->creator?->email),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make()->hiddenLabel(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
