<?php

namespace App\Filament\Resources\ManufacturingStageGalleries\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ManufacturingStageGalleryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make(__('manufacturing_stage_galleries.form.sections.gallery_details'))
                    ->description(__('manufacturing_stage_galleries.form.sections.gallery_details_description'))
                    ->columnSpan(2)
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Select::make('manufacturing_stage_id')
                                    ->label(__('manufacturing_stage_galleries.form.fields.manufacturing_stage_id'))
                                    ->relationship('manufacturingStage', fn() => config('app.locale') === 'en' ? 'title_en' : 'title_ar', modifyQueryUsing: function ($query) {
                                        return $query->where('is_active', true);
                                    })
                                    ->native(false)
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->helperText(__('manufacturing_stage_galleries.form.help.manufacturing_stage_id'))
                                    ->placeholder(__('manufacturing_stage_galleries.form.placeholders.manufacturing_stage_id')),

                                TextInput::make('sort_order')
                                    ->label(__('manufacturing_stage_galleries.form.fields.sort_order'))
                                    ->helperText(__('manufacturing_stage_galleries.form.help.sort_order'))
                                    ->numeric()
                                    ->default(0)
                                    ->minValue(0)
                                    ->step(1)
                                    ->required(),
                            ]),

                        Grid::make(2)
                            ->schema([
                                TextInput::make('title_en')
                                    ->label(__('manufacturing_stage_galleries.form.fields.title_en'))
                                    ->placeholder(__('manufacturing_stage_galleries.form.placeholders.title_en'))
                                    ->required()
                                    ->maxLength(255),

                                TextInput::make('title_ar')
                                    ->label(__('manufacturing_stage_galleries.form.fields.title_ar'))
                                    ->placeholder(__('manufacturing_stage_galleries.form.placeholders.title_ar'))
                                    ->required()
                                    ->maxLength(255),
                            ]),

                        Grid::make(2)
                            ->schema([
                                Textarea::make('description_en')
                                    ->label(__('manufacturing_stage_galleries.form.fields.description_en'))
                                    ->placeholder(__('manufacturing_stage_galleries.form.placeholders.description_en'))
                                    ->rows(4)
                                    ->maxLength(1000)
                                    ->nullable(),

                                Textarea::make('description_ar')
                                    ->label(__('manufacturing_stage_galleries.form.fields.description_ar'))
                                    ->placeholder(__('manufacturing_stage_galleries.form.placeholders.description_ar'))
                                    ->rows(4)
                                    ->maxLength(1000)
                                    ->nullable(),
                            ]),
                    ]),

                Section::make(__('manufacturing_stage_galleries.form.sections.publication_settings'))
                    ->description(__('manufacturing_stage_galleries.form.sections.publication_settings_description'))
                    ->columnSpan(1)
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Toggle::make('is_published')
                                    ->label(__('manufacturing_stage_galleries.form.fields.is_published'))
                                    ->helperText(__('manufacturing_stage_galleries.form.help.is_published'))
                                    ->default(true)
                                    ->inline(false)
                                    ->required(),

                                Toggle::make('is_featured')
                                    ->label(__('manufacturing_stage_galleries.form.fields.is_featured'))
                                    ->helperText(__('manufacturing_stage_galleries.form.help.is_featured'))
                                    ->default(false)
                                    ->inline(false)
                                    ->required(),
                            ]),

                        DateTimePicker::make('published_at')
                            ->label(__('manufacturing_stage_galleries.form.fields.published_at'))
                            ->helperText(__('manufacturing_stage_galleries.form.help.published_at'))
                            ->nullable()
                            ->columnSpanFull(),

                        TextInput::make('views_count')
                            ->label(__('manufacturing_stage_galleries.form.fields.views_count'))
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->disabled()
                            ->dehydrated(false)
                            ->columnSpanFull(),
                    ]),

                Section::make(__('manufacturing_stage_galleries.form.sections.gallery_items'))
                    ->description(__('manufacturing_stage_galleries.form.sections.gallery_items_description'))
                    ->icon('heroicon-o-photo')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        Repeater::make('galleryItems')
                            ->label(__('manufacturing_stage_galleries.form.sections.gallery_items'))
                            ->relationship('galleryItems')
                            ->reorderable()
                            ->reorderableWithButtons()
                            ->collapsible()
                            ->defaultItems(1)
                            ->minItems(1)
                            ->gridContainer(true)
                            ->hiddenLabel(false)
                            ->grid(2)
                            ->columnSpanFull()
                            ->schema([
                                SpatieMediaLibraryFileUpload::make('image')
                                    ->label(__('manufacturing_stage_galleries.items.fields.image'))
                                    ->collection('gallery_images')
                                    ->image()
                                    ->imageEditor()
                                    ->directory('manufacturing-stage-gallery-items')
                                    ->imageEditorAspectRatios([
                                        '16:9',
                                        '4:3',
                                        '1:1',
                                    ])
                                    ->helperText(__('manufacturing_stage_galleries.items.help.image'))
                                    ->required()
                                    ->columnSpan(1)
                                    ->maxSize(5120)
                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp']),

                                Grid::make(2)
                                    ->schema([
                                        TextInput::make('title_en')
                                            ->label(__('manufacturing_stage_galleries.items.fields.title_en'))
                                            ->placeholder(__('manufacturing_stage_galleries.items.placeholders.title_en'))
                                            ->required()
                                            ->maxLength(255)
                                            ->columnSpan(1),

                                        TextInput::make('title_ar')
                                            ->label(__('manufacturing_stage_galleries.items.fields.title_ar'))
                                            ->placeholder(__('manufacturing_stage_galleries.items.placeholders.title_ar'))
                                            ->required()
                                            ->maxLength(255)
                                            ->columnSpan(1),
                                    ])
                                    ->columnSpan(1),

                                Grid::make(2)
                                    ->schema([
                                        Textarea::make('description_en')
                                            ->label(__('manufacturing_stage_galleries.items.fields.description_en'))
                                            ->placeholder(__('manufacturing_stage_galleries.items.placeholders.description_en'))
                                            ->rows(3)
                                            ->maxLength(500)
                                            ->nullable()
                                            ->columnSpan(1),

                                        Textarea::make('description_ar')
                                            ->label(__('manufacturing_stage_galleries.items.fields.description_ar'))
                                            ->placeholder(__('manufacturing_stage_galleries.items.placeholders.description_ar'))
                                            ->rows(3)
                                            ->maxLength(500)
                                            ->nullable()
                                            ->columnSpan(1),
                                    ])
                                    ->columnSpanFull(),

                                Grid::make(3)
                                    ->schema([
                                        TextInput::make('sort_order')
                                            ->label(__('manufacturing_stage_galleries.items.fields.sort_order'))
                                            ->placeholder(__('manufacturing_stage_galleries.items.placeholders.sort_order'))
                                            ->helperText(__('manufacturing_stage_galleries.items.help.sort_order'))
                                            ->numeric()
                                            ->default(0)
                                            ->minValue(0)
                                            ->step(1)
                                            ->columnSpan(1),

                                        Toggle::make('is_published')
                                            ->label(__('manufacturing_stage_galleries.items.fields.is_published'))
                                            ->default(true)
                                            ->inline(false)
                                            ->columnSpan(1),

                                        Toggle::make('is_featured')
                                            ->label(__('manufacturing_stage_galleries.items.fields.is_featured'))
                                            ->default(false)
                                            ->inline(false)
                                            ->columnSpan(1),
                                    ])
                                    ->columnSpanFull(),
                            ])
                            ->mutateRelationshipDataBeforeSaveUsing(function (array $data, $record) {
                                // Set manufacturing_stage_id from parent gallery
                                if ($record && $record->manufacturing_stage_id) {
                                    $data['manufacturing_stage_id'] = $record->manufacturing_stage_id;
                                }
                                // Set published_at based on is_published
                                $data['published_at'] = ($data['is_published'] ?? false) ? now() : null;
                                // Set default views_count
                                if (!isset($data['views_count'])) {
                                    $data['views_count'] = 0;
                                }
                                return $data;
                            })
                            ->mutateRelationshipDataBeforeCreateUsing(function (array $data, $record) {
                                // Set manufacturing_stage_id from parent gallery
                                if ($record && $record->manufacturing_stage_id) {
                                    $data['manufacturing_stage_id'] = $record->manufacturing_stage_id;
                                }
                                // Set published_at based on is_published
                                $data['published_at'] = ($data['is_published'] ?? false) ? now() : null;
                                // Set default views_count
                                if (!isset($data['views_count'])) {
                                    $data['views_count'] = 0;
                                }
                                return $data;
                            }),
                    ])
                    ->collapsible()
                    ->collapsed(false),
            ]);
    }
}
