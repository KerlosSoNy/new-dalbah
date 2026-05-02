<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                // Basic Information Section
                Grid::make()
                    ->columnSpan(2)
                    ->schema([
                        Section::make(__('categories.form.sections.basic_information'))
                            ->description(__('categories.form.sections.basic_information_description'))
                            ->icon('heroicon-o-information-circle')
                            ->columns(3)
                            ->columnSpanFull()
                            ->schema([
                                TextInput::make('name_en')
                                    ->label(__('categories.fields.name_en'))
                                    ->placeholder(__('categories.placeholders.name_en'))
                                    ->required()
                                    ->maxLength(60)
                                    ->helperText(__('categories.help.name_en'))
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (Get $get, Set $set, ?string $state) {
                                        if (!$get('slug') && $state) {
                                            $set('slug', Str::slug($state));
                                        }
                                    })
                                    ->columnSpan(1),

                                TextInput::make('name_ar')
                                    ->label(__('categories.fields.name_ar'))
                                    ->placeholder(__('categories.placeholders.name_ar'))
                                    ->required()
                                    ->maxLength(60)
                                    ->helperText(__('categories.help.name_ar'))
                                    ->columnSpan(1),

                                //Type
                                Select::make('type')
                                    ->label(__('categories.fields.type'))
                                    ->placeholder(__('categories.placeholders.type'))
                                    ->native()
                                    ->searchable()
                                    ->preload()
                                    ->options([
                                        'faq' => __('categories.options.type.faq'),
                                        'article' => __('categories.options.type.article'),
                                        'product' => __('categories.options.type.product'),
                                    ])
                                    ->disabled(fn($operation, $record) => $operation === 'edit' &&
                                        (($record->type === 'faq' && $record->faqs()->count() > 0) ||
                                            ($record->type === 'article' && $record->articles()->count() > 0)))
                                    ->required()
                                    ->columnSpan(1),

                                Grid::make()
                                    ->columnSpanFull()
                                    ->columns(2)
                                    // ->label(__('categories.fields.description'))
                                    ->schema([
                                        Textarea::make('description_en')
                                            ->label(__('categories.fields.description_en'))
                                            ->placeholder(__('categories.placeholders.description_en'))
                                            ->maxLength(250)
                                            ->helperText(__('categories.help.description_en'))
                                            ->rows(3)
                                            ->columnSpan(1),
                                        Textarea::make('description_ar')
                                            ->label(__('categories.fields.description_ar'))
                                            ->required()
                                            ->placeholder(__('categories.placeholders.description_ar'))
                                            ->maxLength(250)
                                            ->helperText(__('categories.help.description_ar'))
                                            ->rows(3)
                                            ->columnSpan(1),
                                    ]),
                            ]),

                        // Visual & Organization Settings
                        Section::make(__('categories.form.sections.visual_organization'))
                            ->description(__('categories.form.sections.visual_organization_description'))
                            ->icon('heroicon-o-paint-brush')
                            ->columns(3)
                            ->columnSpanFull()
                            ->schema([
                                ColorPicker::make('color')
                                    ->label(__('categories.fields.color'))
                                    ->helperText(__('categories.help.color'))
                                    ->hex()
                                    ->columnSpan(1),

                                TextInput::make('sort_order')
                                    ->label(__('categories.fields.sort_order'))
                                    ->placeholder('0')
                                    ->numeric()
                                    ->default(0)
                                    ->minValue(0)
                                    ->maxValue(9999)
                                    ->helperText(__('categories.help.sort_order'))
                                    ->required()
                                    ->columnSpan(1),

                                Toggle::make('is_active')
                                    ->label(__('categories.fields.is_active'))
                                    ->helperText(__('categories.help.is_active'))
                                    ->default(true)
                                    ->required()
                                    ->inline(false)
                                    ->columnSpan(1),
                            ]),
                    ]),
                Grid::make()
                    ->columnSpan(1)
                    ->schema([
                        Section::make(__('categories.form.sections.image'))
                            ->description(__('categories.form.sections.image_description'))
                            ->icon('heroicon-o-information-circle')
                            ->columnSpanFull()
                            ->schema([
                                SpatieMediaLibraryFileUpload::make('category_image')
                                    ->label(__('categories.fields.image'))
                                    ->hiddenLabel()
                                    ->placeholder(__('categories.placeholders.image'))
                                    ->collection('category_images')
                                    ->directory('categories')
                                    ->visibility('public')
                                    ->disk('public')
                                    ->multiple()
                                    ->maxFiles(1)
                                    ->image()
                                    ->imageEditor()
                                    ->imageCropAspectRatio('16:9')
                                    ->imageResizeTargetWidth('1200')
                                    ->imageResizeTargetHeight('630'),
                            ]),
                    ])
            ]);
    }
}
