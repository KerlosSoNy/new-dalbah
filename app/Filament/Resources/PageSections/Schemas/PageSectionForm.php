<?php

namespace App\Filament\Resources\PageSections\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PageSectionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make([
                    Section::make(__('page_sections.form.sections.section_information'))
                        ->columns(3)
                        ->schema([
                            TextInput::make('title')
                                ->label(__('page_sections.form.fields.title'))
                                ->placeholder(__('page_sections.placeholders.title'))
                                ->helperText(__('page_sections.help.title'))
                                ->required(),
                            TextInput::make('key')
                                ->label(__('page_sections.form.fields.key'))
                                ->placeholder(__('page_sections.placeholders.key'))
                                ->helperText(__('page_sections.help.key'))
                                ->required(),
                            Select::make('page_id')
                                ->label(__('page_sections.form.fields.page_id'))
                                ->placeholder(__('page_sections.placeholders.page_id'))
                                ->helperText(__('page_sections.help.page_id'))
                                ->relationship('page', 'title', modifyQueryUsing: fn($query) => $query->published())
                                ->native(false)
                                ->searchable()
                                ->preload()
                                ->required(),
                            Toggle::make('is_active')
                                ->label(__('page_sections.table.columns.is_active'))
                                ->onColor('success')
                                ->offColor('danger')
                                ->default(true)
                                ->inline(false),
                        ]),
                ])->columnSpanFull()
            ]);
    }
}
