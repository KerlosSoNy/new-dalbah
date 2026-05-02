<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Section::make(__('users.form.sections.account_information_title'))
                    ->description(__('users.form.sections.account_information_description'))
                    ->columns(3)
                    ->schema([
                        TextInput::make('name')
                            ->label(__('users.fields.name'))
                            ->placeholder(__('users.placeholders.name'))
                            ->required()
                            ->maxLength(155)
                            ->columnSpan(1),
                        TextInput::make('email')
                            ->label(__('users.fields.email'))
                            ->placeholder(__('users.placeholders.email'))
                            ->email()
                            ->required()
                            ->unique('users', 'email', ignoreRecord: true)
                            ->columnSpan(1),
                        TextInput::make('password')
                            ->label(__('users.fields.password'))
                            ->placeholder(__('users.placeholders.password'))
                            ->password()
                            ->required(fn(string $operation): bool => $operation === 'create')
                            ->revealable()
                            ->columnSpan(1)
                            ->dehydrated(fn($state) => isset($state))
                            ->dehydrateStateUsing(fn(string $state): string => Hash::make($state))
                            ->maxLength(255),
                    ])
                    ->columnSpan(2),

                Section::make(__('users.form.sections.status_settings_title'))
                    ->description(__('users.form.sections.status_settings_description'))
                    ->columns(2)
                    ->schema([
                        Toggle::make('is_active')
                            ->label(__('users.fields.is_active'))
                            ->required()
                            ->inline(false)
                            ->default(true)
                            ->onColor('success')
                            ->offColor('danger')
                            ->columnSpan(1),
                    ])
                    ->columnSpan(2),
            ]);
    }
}
