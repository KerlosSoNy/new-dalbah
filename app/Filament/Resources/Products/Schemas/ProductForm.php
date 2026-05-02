<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\Layout\Split;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make(__('products.form.sections.product_details'))
                    ->description(__('products.form.sections.product_details_description'))
                    ->columnSpan(2)
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Select::make('category_id')
                                    ->label(__('products.form.fields.category_id'))
                                    ->relationship('category', fn() => config('app.locale') === 'en' ? 'name_en' : 'name_ar', modifyQueryUsing: function ($query) {
                                        return $query->where('is_active', true)
                                            ->where('type', 'product');
                                    })
                                    ->native(false)
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->searchable(),
                                TextInput::make('sort_order')
                                    ->label(__('products.form.fields.sort_order'))
                                    ->helperText(__('products.form.help.sort_order'))
                                    ->numeric()
                                    ->default(0)
                                    ->required(),
                            ]),
                        Grid::make(2)
                            ->schema([
                                TextInput::make('title_en')
                                    ->label(__('products.form.fields.title_en'))
                                    ->placeholder(__('products.form.placeholders.title_en'))
                                    ->required(),
                                TextInput::make('title_ar')
                                    ->label(__('products.form.fields.title_ar'))
                                    ->placeholder(__('products.form.placeholders.title_ar'))
                                    ->required(),
                            ]),
                        Grid::make(2)
                            ->schema([
                                Textarea::make('description_en')
                                    ->label(__('products.form.fields.description_en'))
                                    ->placeholder(__('products.form.placeholders.description_en'))
                                    ->rows(4)
                                    ->nullable(),
                                Textarea::make('description_ar')
                                    ->label(__('products.form.fields.description_ar'))
                                    ->placeholder(__('products.form.placeholders.description_ar'))
                                    ->rows(4)
                                    ->nullable(),
                            ]),
                    ]),
                Section::make(__('products.form.sections.publication_settings'))
                    ->description(__('products.form.sections.publication_settings_description'))
                    ->columnSpan(1)
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Toggle::make('is_published')
                                    ->label(__('products.form.fields.is_published'))
                                    ->required(),
                                Toggle::make('is_featured')
                                    ->label(__('products.form.fields.is_featured'))
                                    ->required(),
                            ]),
                    ]),

                Section::make(__('products.form.sections.gallery'))
                    ->description(__('products.form.sections.gallery_description'))
                    ->icon('heroicon-o-photo')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        Repeater::make('items')
                            ->columnSpanFull()
                            ->required()
                            ->minItems(1)
                            ->relationship('items')
                            ->reorderable()
                            ->collapsible()
                            ->reorderableWithButtons()
                            ->gridContainer(true)
                            ->hiddenLabel()
                            ->grid(2)
                            ->schema([
                                SpatieMediaLibraryFileUpload::make('image')
                                    ->label(__('products.form.fields.image'))
                                    ->collection('product_images')
                                    ->image()
                                    ->imageEditor()
                                    ->directory('product_images')
                                    ->imageEditorAspectRatios([
                                        '16:9',
                                        '4:3',
                                        '1:1',
                                    ])
                                    ->required()
                                    ->columnSpan(1),

                                Grid::make(2)
                                    ->schema([
                                        TextInput::make('title_en')
                                            ->label(__('products.form.fields.title_en'))
                                            ->placeholder(__('products.form.placeholders.title_en'))
                                            ->required()
                                            ->maxLength(60)
                                            ->columnSpan(1),

                                        TextInput::make('title_ar')
                                            ->label(__('products.form.fields.title_ar'))
                                            ->placeholder(__('products.form.placeholders.title_ar'))
                                            ->required()
                                            ->maxLength(60)
                                            ->columnSpan(1),
                                    ]),

                                Grid::make(2)
                                    ->schema([
                                        Textarea::make('description_en')
                                            ->label(__('products.form.fields.description_en'))
                                            ->placeholder(__('products.form.placeholders.description_en'))
                                            ->maxLength(300)
                                            ->helperText(__('products.form.help.description_en'))
                                            ->rows(3)
                                            ->columnSpan(1),

                                        Textarea::make('description_ar')
                                            ->label(__('products.form.fields.description_ar'))
                                            ->placeholder(__('products.form.placeholders.description_ar'))
                                            ->maxLength(300)
                                            ->helperText(__('products.form.help.description_ar'))
                                            ->rows(3)
                                            ->columnSpan(1),
                                    ]),
                                Grid::make(2)
                                    ->schema([
                                        Toggle::make('is_published')
                                            ->label(__('products.form.fields.is_published'))
                                            ->required(),
                                        Toggle::make('is_featured')
                                            ->label(__('products.form.fields.is_featured'))
                                            ->required(),
                                    ]),
                            ])
                            ->mutateRelationshipDataBeforeSaveUsing(function (array $data) {
                                $data['published_at'] = $data['is_published'] ? now() : null;
                                return $data;
                            })
                            ->mutateRelationshipDataBeforeCreateUsing(function (array $data) {
                                $data['published_at'] = $data['is_published'] ? now() : null;
                                return $data;
                            }),
                    ]),
            ]);
    }
}
