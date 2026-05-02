<?php

namespace App\Filament\Resources\TeamMembers\Tables;

use App\Models\TeamMember;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class TeamMembersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order', 'asc')
            ->columns([
                SpatieMediaLibraryImageColumn::make('profile_image')
                    ->collection('team_members')
                    ->label(__('team_members.table.columns.image'))
                    ->circular()
                    ->imageSize(50)
                    ->defaultImageUrl('https://ui-avatars.com/api/?name=' . urlencode('Team Member') . '&color=7F9CF5&background=EBF4FF')
                    ->grow(false),

                TextColumn::make('name_en')
                    ->label(__('team_members.table.columns.name_en'))
                    ->searchable()
                    ->sortable()
                    ->formatStateUsing(fn(string $state, $record): string => config('app.locale') === 'ar' ? $record->name_ar : $record->name_en)
                    ->weight('bold')
                    ->description(fn(TeamMember $record): string => $record->position),

                TextColumn::make('department')
                    ->label(__('team_members.table.columns.department'))
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'Management' => 'gray',
                        'Production' => 'blue',
                        'Design' => 'purple',
                        'Sales' => 'green',
                        'Quality Control' => 'orange',
                        default => 'gray',
                    })
                    ->placeholder('Not specified'),

                TextColumn::make('experience_level')
                    ->label(__('team_members.table.columns.experience_level'))
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'entry' => 'Entry Level',
                        'mid' => 'Mid Level',
                        'senior' => 'Senior Level',
                        'lead' => 'Lead/Principal',
                        default => 'Not specified',
                    })
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'entry' => 'gray',
                        'mid' => 'blue',
                        'senior' => 'green',
                        'lead' => 'purple',
                        default => 'gray',
                    })
                    ->sortable(),

                TextColumn::make('email')
                    ->label(__('team_members.table.columns.email'))
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->copyMessage('Email copied')
                    ->icon('heroicon-m-envelope')
                    ->color('gray'),

                TextColumn::make('phone')
                    ->label(__('team_members.table.columns.phone'))
                    ->searchable()
                    ->copyable()
                    ->copyMessage('Phone copied')
                    ->icon('heroicon-m-phone')
                    ->color('gray'),

                TextColumn::make('sort_order')
                    ->label(__('team_members.table.columns.sort_order'))
                    ->sortable()
                    ->badge()
                    ->color('gray'),

                IconColumn::make('is_active')
                    ->label(__('team_members.table.columns.is_active'))
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->sortable(),

                IconColumn::make('is_featured')
                    ->label(__('team_members.table.columns.is_featured'))
                    ->boolean()
                    ->trueIcon('heroicon-o-star')
                    ->falseIcon('heroicon-o-star')
                    ->trueColor('warning')
                    ->falseColor('gray')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label(__('team_members.table.columns.created_at'))
                    ->dateTime('M j, Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->color('gray'),

                TextColumn::make('updated_at')
                    ->label(__('team_members.table.columns.updated_at'))
                    ->dateTime('M j, Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->color('gray'),
            ])
            ->filters([
                SelectFilter::make('department')
                    ->label(__('team_members.table.columns.department'))
                    ->options([
                        'Management' => 'Management',
                        'Production' => 'Production',
                        'Design' => 'Design',
                        'Sales' => 'Sales',
                        'Quality Control' => 'Quality Control',
                    ])
                    ->multiple()
                    ->placeholder('All Departments'),

                SelectFilter::make('experience_level')
                    ->label(__('team_members.table.columns.experience_level'))
                    ->options([
                        'entry' => 'Entry Level (0-2 years)',
                        'mid' => 'Mid Level (3-5 years)',
                        'senior' => 'Senior Level (6-10 years)',
                        'lead' => 'Lead/Principal (10+ years)',
                    ])
                    ->multiple()
                    ->placeholder('All Experience Levels'),

                TernaryFilter::make('is_active')
                    ->label(__('team_members.table.columns.is_active'))
                    ->placeholder('All Members')
                    ->trueLabel('Active Only')
                    ->falseLabel('Inactive Only'),

                TernaryFilter::make('is_featured')
                    ->label(__('team_members.table.columns.is_featured'))
                    ->placeholder('All Members')
                    ->trueLabel('Featured Only')
                    ->falseLabel('Non-Featured Only'),

                Filter::make('recently_joined')
                    ->label(__('team_members.table.columns.created_at'))
                    ->query(fn(Builder $query): Builder => $query->where('created_at', '>=', now()->subDays(30)))
                    ->toggle(),

                Filter::make('has_social_links')
                    ->label(__('team_members.table.columns.has_social_links'))
                    ->query(fn(Builder $query): Builder => $query->where(function ($q) {
                        $q->whereNotNull('linkedin_url')
                            ->orWhereNotNull('twitter_url')
                            ->orWhereNotNull('website_url');
                    }))
                    ->toggle(),
            ])
            ->recordActions([
                EditAction::make()
                    ->hiddenLabel()
                    ->icon('heroicon-o-pencil'),
                DeleteAction::make()
                    ->hiddenLabel()
                    ->icon('heroicon-o-trash'),

                // Change Featured Status
                Action::make('change_featured_status')
                    ->hiddenLabel()
                    ->icon(fn($record) => $record->is_featured ? 'heroicon-o-star' : 'heroicon-o-star')
                    ->color(fn($record) => $record->is_featured ? 'warning' : 'gray')
                    ->action(function (TeamMember $record) {
                        $record->is_featured = !$record->is_featured;
                        $record->save();
                    }),

                // Change Active Status
                Action::make('change_active_status')
                    ->hiddenLabel()
                    ->icon(fn($record) => $record->is_active ? 'heroicon-o-check-circle' : 'heroicon-o-x-circle')
                    ->color(fn($record) => $record->is_active ? 'success' : 'danger')
                    ->action(function (TeamMember $record) {
                        $record->is_active = !$record->is_active;
                        $record->save();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->icon('heroicon-o-trash')
                        ->requiresConfirmation()
                        ->deselectRecordsAfterCompletion(),
                ]),
            ])
            ->striped()
            ->paginated([10, 25, 50, 100])
            ->defaultPaginationPageOption(25)
            ->searchable()
            ->searchOnBlur()
            ->persistSearchInSession()
            ->persistColumnSearchesInSession()
            ->persistFiltersInSession()
            ->persistSortInSession();
    }
}
