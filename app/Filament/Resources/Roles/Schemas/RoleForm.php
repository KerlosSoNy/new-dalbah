<?php

namespace App\Filament\Resources\Roles\Schemas;

use App\Models\User;
use Filament\Actions\Action;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class RoleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make()
                    ->columnSpanFull()
                    ->schema([
                        Section::make(__('roles.form.title'))
                            ->description(__('roles.form.description'))
                            ->icon('heroicon-o-shield-check')
                            ->columns(2)
                            ->schema([
                                Select::make('guard_name')
                                    ->label(__('roles.form.fields.guard_name.label'))
                                    ->native(false)
                                    ->live(onBlur: true)
                                    ->options([
                                        'web' => __('roles.form.fields.guard_name.options.web'),
                                    ])
                                    ->placeholder(__('roles.form.fields.guard_name.placeholder'))
                                    ->disabled(fn($operation, Get $get): bool => $operation === 'edit' && count($get('users') ?? []) > 0)
                                    // ->disableOptionWhen(fn(Get $get): bool => count($get('users') ?? []) > 0)
                                    ->helperText(__('roles.form.fields.guard_name.helper_text'))
                                    ->required(),

                                TextInput::make('name')
                                    ->label(__('roles.form.fields.name.label'))
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder(__('roles.form.fields.name.placeholder'))
                                    ->unique('roles', 'name', ignoreRecord: true)
                                    ->rules(['string', 'alpha_dash'])
                                    ->helperText(__('roles.form.fields.name.helper_text')),

                                Textarea::make('description')
                                    ->label(__('roles.form.fields.description.label'))
                                    ->maxLength(500)
                                    ->rows(3)
                                    ->placeholder(__('roles.form.fields.description.placeholder'))
                                    ->helperText(__('roles.form.fields.description.helper_text'))
                                    ->columnSpanFull(),

                                Select::make('users')
                                    ->label(__('roles.form.fields.users.label'))
                                    ->disabled(fn(Get $get): bool => empty($get('guard_name')))
                                    ->searchable(['name', 'email'])
                                    ->live(onBlur: true)
                                    ->relationship('users', 'name')
                                    ->multiple()
                                    ->preload()
                                    ->columnSpanFull()
                                    ->native(false)
                                    ->placeholder(__('roles.form.fields.users.placeholder'))
                                    ->helperText(__('roles.form.fields.users.helper_text'))
                                    ->getSearchResultsUsing(function (string $search, Get $get) {
                                        $guardName = $get('guard_name');
                                        if (!$guardName) {
                                            return [];
                                        }

                                        // Implement proper user filtering based on guard type
                                        return match ($guardName) {
                                            'web' => User::query()
                                                ->where('name', 'like', "%{$search}%")
                                                ->orWhere('email', 'like', "%{$search}%")
                                                ->limit(50)
                                                ->pluck('name', 'id'),
                                            default => []
                                        };
                                    })
                                    ->getOptionLabelsUsing(function (array $values, Get $get): array {
                                        $guardName = $get('guard_name');
                                        if (!$guardName) {
                                            return [];
                                        }

                                        return match ($guardName) {
                                            'web' => User::query()
                                                ->whereIn('id', $values)
                                                ->pluck('name', 'id')
                                                ->toArray(),
                                            default => []
                                        };
                                    }),
                            ]),

                        Section::make(__('roles.form.permissions_title'))
                            ->description(__('roles.form.permissions_description'))
                            ->icon('heroicon-o-key')
                            ->collapsed(fn(string $operation): bool => $operation === 'create')
                            ->schema([
                                CheckboxList::make('permissions')
                                    ->label(__('roles.form.fields.permissions.label'))
                                    ->bulkToggleable()
                                    ->searchable(true)
                                    ->searchPrompt(__('roles.form.fields.permissions.search_placeholder'))
                                    ->noSearchResultsMessage(__('roles.form.fields.permissions.no_results'))
                                    ->columns(3) // Reduced columns for better readability
                                    ->gridDirection('row')
                                    ->selectAllAction(
                                        fn(Action $action) => $action
                                            ->label(__('roles.form.fields.permissions.select_all'))
                                            ->color('success')
                                    )
                                    ->deselectAllAction(
                                        fn(Action $action) => $action
                                            ->label(__('roles.form.fields.permissions.deselect_all'))
                                            ->color('danger')
                                    )
                                    ->relationship(
                                        name: 'permissions',
                                        titleAttribute: 'name',
                                        modifyQueryUsing: function (Builder $query, Get $get) {
                                            $guardName = $get('guard_name');

                                            return $query
                                                ->where('guard_name', '=', $guardName)
                                                ->orderBy('name');
                                        }
                                    )
                                    ->getOptionLabelFromRecordUsing(function ($record) {
                                        $translationKey = 'permissions.' . $record->name;
                                        $translation = __($translationKey);

                                        // Fall back to formatted name if translation doesn't exist
                                        return $translation !== $translationKey
                                            ? $translation
                                            : str($record->name)->title()->replace('_', ' ');
                                    })
                                    ->disabled(fn(Get $get): bool => empty($get('guard_name')))
                                    ->helperText(__('roles.form.fields.permissions.helper_text'))
                                    ->afterStateHydrated(function (CheckboxList $component, $state) {
                                        // Ensure permissions are properly loaded
                                        if (is_array($state)) {
                                            $component->state($state);
                                        }
                                    }),
                            ]),

                        // Optional: Add a summary section for review
                        // Optional: Add a summary section for review
                        Section::make(__('roles.form.summary_title'))
                            ->description(__('roles.form.summary_description'))
                            ->icon('heroicon-o-document-text')
                            ->collapsed()
                            ->visible(fn(string $operation): bool => $operation === 'edit')
                            ->schema([
                                Placeholder::make('summary')
                                    ->label('')
                                    ->hiddenLabel()
                                    ->content(function (Get $get): string {
                                        $name = $get('name') ?? __('roles.form.summary.unnamed_role');
                                        $guardName = $get('guard_name') ?? __('roles.form.summary.no_guard');
                                        $usersCount = count($get('users') ?? []);
                                        $permissionsCount = count($get('permissions') ?? []);

                                        return __('roles.form.summary.content', [
                                            'name' => $name,
                                            'guard' => $guardName,
                                            'users' => $usersCount,
                                            'permissions' => $permissionsCount,
                                        ]);
                                    }),
                            ]),
                    ]),
            ]);
    }
}
