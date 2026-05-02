<?php

namespace App\Filament\Resources\Pages\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class PageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make(__('pages.form.sections.page_information_title'))
                    ->description(__('pages.form.sections.page_information_description'))
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->label(__('pages.fields.title'))
                            ->placeholder(__('pages.placeholders.title'))
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (string $operation, $state, Set $set) {
                                if ($operation !== 'create') {
                                    return;
                                }
                                $set('key', \Illuminate\Support\Str::slug($state));
                            }),

                        TextInput::make('key')
                            ->label(__('pages.fields.key'))
                            ->placeholder(__('pages.placeholders.key'))
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255)
                            ->rules(['alpha_dash']),
                    ])
                    ->columnSpan(2),

                Section::make(__('pages.form.sections.publishing_title'))
                    ->description(__('pages.form.sections.publishing_description'))
                    ->schema([
                        Toggle::make('is_published')
                            ->label(__('pages.fields.is_published'))
                            ->inline(false)
                            ->default(false),

                        TextInput::make('order')
                            ->label(__('pages.fields.order'))
                            ->placeholder(__('pages.placeholders.order'))
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->step(1)
                            ->helperText(__('pages.form.sections.publishing_description')),
                    ])
                    ->columns(2)
                    ->columnSpan(1),
            ]);
    }
}
