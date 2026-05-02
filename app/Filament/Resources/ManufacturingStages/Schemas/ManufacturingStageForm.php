<?php

namespace App\Filament\Resources\ManufacturingStages\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ManufacturingStageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make(__('manufacturing_stages.form.sections.stage_details'))
                    ->description(__('manufacturing_stages.form.sections.stage_details_description'))
                    ->columnSpan(2)
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('title_en')
                                    ->label(__('manufacturing_stages.form.fields.title_en'))
                                    ->placeholder(__('manufacturing_stages.form.placeholders.title_en'))
                                    ->required()
                                    ->maxLength(100),

                                TextInput::make('title_ar')
                                    ->label(__('manufacturing_stages.form.fields.title_ar'))
                                    ->placeholder(__('manufacturing_stages.form.placeholders.title_ar'))
                                    ->required()
                                    ->maxLength(100),
                            ]),

                        Grid::make(2)
                            ->schema([
                                Textarea::make('description_en')
                                    ->label(__('manufacturing_stages.form.fields.description_en'))
                                    ->placeholder(__('manufacturing_stages.form.placeholders.description_en'))
                                    ->rows(4)
                                    ->maxLength(300)
                                    ->nullable(),

                                Textarea::make('description_ar')
                                    ->label(__('manufacturing_stages.form.fields.description_ar'))
                                    ->placeholder(__('manufacturing_stages.form.placeholders.description_ar'))
                                    ->rows(4)
                                    ->maxLength(300)
                                    ->nullable(),
                            ]),

                        Grid::make(2)
                            ->schema([
                                TextInput::make('order')
                                    ->label(__('manufacturing_stages.form.fields.order'))
                                    ->helperText(__('manufacturing_stages.form.help.order'))
                                    ->numeric()
                                    ->default(0)
                                    ->minValue(0)
                                    ->step(1)
                                    ->required(),
                            ]),
                    ]),

                Section::make(__('manufacturing_stages.form.sections.status'))
                    ->description(__('manufacturing_stages.form.sections.status_description'))
                    ->columnSpan(1)
                    ->schema([
                        Toggle::make('is_active')
                            ->label(__('manufacturing_stages.form.fields.is_active'))
                            ->helperText(__('manufacturing_stages.form.help.is_active'))
                            ->inline(false)
                            ->default(true)
                            ->required(),
                    ]),
            ]);
    }
}
