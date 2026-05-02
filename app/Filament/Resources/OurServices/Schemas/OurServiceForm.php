<?php

namespace App\Filament\Resources\OurServices\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Repeater\TableColumn;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OurServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(3)
                    ->columnSpanFull()
                    ->schema([
                        Section::make(__('our_services.form.sections.basic_information'))
                            ->description(__('our_services.form.sections.basic_information_description'))
                            ->columnSpan(2)
                            ->schema([
                                Grid::make(2)
                                    ->schema([
                                        TextInput::make('title_en')
                                            ->label(__('our_services.form.fields.title_en'))
                                            ->required()
                                            ->maxLength(150),
                                        TextInput::make('title_ar')
                                            ->label(__('our_services.form.fields.title_ar'))
                                            ->required()
                                            ->maxLength(150),
                                        Textarea::make('description_en')
                                            ->label(__('our_services.form.fields.description_en'))
                                            ->required()
                                            ->rows(7),
                                        Textarea::make('description_ar')
                                            ->label(__('our_services.form.fields.description_ar'))
                                            ->required()
                                            ->rows(7),
                                    ]),
                            ]),

                        Section::make(__('our_services.form.sections.status'))
                            ->schema([
                                Toggle::make('active')
                                    ->columnSpan(1)
                                    ->label(__('our_services.form.fields.active'))
                                    ->required(),
                            ]),
                    ]),

                Section::make(__('our_services.form.sections.service_images'))
                    ->columnSpanFull()
                    ->columns(1)
                    ->schema([
                        SpatieMediaLibraryFileUpload::make('first_image')
                            ->label(__('our_services.form.fields.first_image'))
                            ->collection('first_image')
                            ->image()
                            ->imageEditor()
                            ->imageEditorAspectRatios([
                                '16:9',
                                '4:3',
                                '1:1',
                            ])
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/jpg'])
                            ->required()
                            ->columnSpan(1),

                        // SpatieMediaLibraryFileUpload::make('second_image')
                        //     ->label(__('our_services.form.fields.second_image'))
                        //     ->collection('second_image')
                        //     ->image()
                        //     ->imageEditor()
                        //     ->imageEditorAspectRatios([
                        //         '16:9',
                        //         '4:3',
                        //         '1:1',
                        //     ])
                        //     ->required()
                        //     ->columnSpan(1),
                    ]),

                Section::make(__('our_services.form.sections.service_stages'))
                    ->description(__('our_services.form.sections.service_stages_description'))
                    ->collapsible()
                    ->collapsed(fn($operation) => $operation === 'edit')
                    ->columnSpanFull()
                    ->schema([
                        Repeater::make('stages')
                            ->columns(2)
                            ->reorderable()
                            ->cloneable()
                            ->hiddenLabel()
                            ->addActionLabel(__('our_services.form.repeater.actions.add_stage'))
                            ->table([
                                TableColumn::make(__('our_services.form.fields.stage_title'))
                                    ->width('85%')
                                    ->markAsRequired(),
                                TableColumn::make(__('our_services.form.fields.language'))
                                    ->width('15%'),
                            ])
                            ->schema([
                                TextInput::make('title')
                                    ->label(__('our_services.form.fields.stage_title'))
                                    ->required(),
                                Select::make('language')
                                    ->label(__('our_services.form.fields.language'))
                                    ->native(false)
                                    ->searchable()
                                    ->preload()
                                    ->options([
                                        'en' => __('our_services.form.fields.english'),
                                        'ar' => __('our_services.form.fields.arabic'),
                                    ])
                                    ->required(),
                            ]),
                    ]),

                Section::make(__('our_services.form.sections.service_steps'))
                    ->description(__('our_services.form.sections.service_steps_description'))
                    ->collapsible()
                    ->collapsed(fn($operation) => $operation === 'edit')
                    ->columnSpanFull()
                    ->schema([
                        Repeater::make('steps')
                            ->columns(2)
                            ->reorderable()
                            ->cloneable()
                            // ->required()
                            ->hiddenLabel()
                            ->addActionLabel(__('our_services.form.repeater.actions.add_step'))
                            ->table([
                                TableColumn::make(__('our_services.form.fields.step_title'))
                                    ->width('35%')
                                    ->markAsRequired(),
                                TableColumn::make(__('our_services.form.fields.step_description'))
                                    ->markAsRequired(),
                                TableColumn::make(__('our_services.form.fields.language'))
                                    ->width('15%'),
                            ])
                            ->schema([
                                TextInput::make('title')
                                    ->label(__('our_services.form.fields.step_title'))
                                    ->required(),
                                TextInput::make('description')
                                    ->label(__('our_services.form.fields.step_description'))
                                    ->required(),
                                Select::make('language')
                                    ->label(__('our_services.form.fields.language'))
                                    ->native(false)
                                    ->searchable()
                                    ->preload()
                                    ->options([
                                        'en' => __('our_services.form.fields.english'),
                                        'ar' => __('our_services.form.fields.arabic'),
                                    ])
                                    ->required(),
                            ]),
                    ]),

                Section::make(__('our_services.form.sections.service_features'))
                    ->description(__('our_services.form.sections.service_features_description'))
                    ->collapsible()
                    ->collapsed(fn($operation) => $operation === 'edit')
                    ->columnSpanFull()
                    ->schema([
                        Repeater::make('features')
                            ->columns(2)
                            ->cloneable()
                            ->reorderable()
                            ->required()
                            ->hiddenLabel()
                            ->addActionLabel(__('our_services.form.repeater.actions.add_feature'))
                            ->table([
                                TableColumn::make(__('our_services.form.fields.feature_title'))
                                    ->width('35%')
                                    ->markAsRequired(),
                                TableColumn::make(__('our_services.form.fields.feature_description'))
                                    ->markAsRequired(),
                                TableColumn::make(__('our_services.form.fields.language'))
                                    ->width('15%'),
                            ])
                            ->schema([
                                TextInput::make('title')
                                    ->label(__('our_services.form.fields.feature_title'))
                                    ->required(),
                                TextInput::make('description')
                                    ->label(__('our_services.form.fields.feature_description'))
                                    ->required(),
                                Select::make('language')
                                    ->label(__('our_services.form.fields.language'))
                                    ->native(false)
                                    ->searchable()
                                    ->preload()
                                    ->options([
                                        'en' => __('our_services.form.fields.english'),
                                        'ar' => __('our_services.form.fields.arabic'),
                                    ])
                                    ->required(),
                            ]),
                    ]),

                // Section::make(__('our_services.form.sections.service_target_audience'))
                //     ->description(__('our_services.form.sections.service_target_audience_description'))
                //     ->collapsible()
                //     ->collapsed(fn($operation) => $operation === 'edit')
                //     ->columnSpanFull()
                //     ->schema([
                //         Repeater::make('target_audience')
                //             ->columns(2)
                //             ->reorderable()
                //             ->hiddenLabel()
                //             ->nullable()
                //             ->minItems(0)
                //             ->defaultItems(0)
                //             ->addActionLabel(__('our_services.form.repeater.actions.add_target_audience'))
                //             ->table([
                //                 TableColumn::make(__('our_services.form.fields.target_audience_title'))
                //                     ->width('35%')
                //                     ->markAsRequired(),
                //                 TableColumn::make(__('our_services.form.fields.target_audience_description'))
                //                     ->markAsRequired(),
                //                 TableColumn::make(__('our_services.form.fields.language'))
                //                     ->width('15%'),
                //             ])
                //             ->schema([
                //                 TextInput::make('title')
                //                     ->label(__('our_services.form.fields.target_audience_title'))
                //                     ->required(),
                //                 TextInput::make('description')
                //                     ->label(__('our_services.form.fields.target_audience_description'))
                //                     ->required(),
                //                 Select::make('language')
                //                     ->label(__('our_services.form.fields.language'))
                //                     ->native(false)
                //                     ->searchable()
                //                     ->preload()
                //                     ->options([
                //                         'en' => __('our_services.form.fields.english'),
                //                         'ar' => __('our_services.form.fields.arabic'),
                //                     ])
                //                     ->required(),
                //             ]),
                //     ]),

                // Section::make(__('our_services.form.sections.service_why_choose_us'))
                //     ->description(__('our_services.form.sections.service_why_choose_us_description'))
                //     ->collapsible()
                //     ->collapsed(fn($operation) => $operation === 'edit')
                //     ->columnSpanFull()
                //     ->schema([
                //         Repeater::make('why_choose_us')
                //             ->columns(2)
                //             ->reorderable()
                //             ->cloneable()
                //             ->hiddenLabel()
                //             ->nullable()
                //             ->minItems(0)
                //             ->defaultItems(0)
                //             ->addActionLabel(__('our_services.form.repeater.actions.add_why_choose_us'))
                //             ->table([
                //                 TableColumn::make(__('our_services.form.fields.why_choose_us_title'))
                //                     ->width('35%')
                //                     ->markAsRequired(),
                //                 TableColumn::make(__('our_services.form.fields.why_choose_us_description'))
                //                     ->markAsRequired(),
                //                 TableColumn::make(__('our_services.form.fields.language'))
                //                     ->width('15%'),
                //             ])
                //             ->schema([
                //                 TextInput::make('title')
                //                     ->label(__('our_services.form.fields.why_choose_us_title'))
                //                     ->required(),
                //                 TextInput::make('description')
                //                     ->label(__('our_services.form.fields.why_choose_us_description'))
                //                     ->required(),
                //                 Select::make('language')
                //                     ->label(__('our_services.form.fields.language'))
                //                     ->native(false)
                //                     ->searchable()
                //                     ->preload()
                //                     ->options([
                //                         'en' => __('our_services.form.fields.english'),
                //                         'ar' => __('our_services.form.fields.arabic'),
                //                     ])
                //                     ->required(),
                //             ]),
                //     ]),
            ]);
    }
}
