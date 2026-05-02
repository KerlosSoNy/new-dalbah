<?php

namespace App\Filament\Resources\Articles\Schemas;

use Filament\Forms\Components\Builder;
use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Repeater\TableColumn;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ArticleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Basic Information Section
                Section::make(__('articles.form.sections.basic_information'))
                    ->description(__('articles.form.sections.basic_information_description'))
                    ->icon('heroicon-o-document-text')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('title_en')
                            ->label(__('articles.fields.title_en'))
                            ->placeholder(__('articles.placeholders.title_en'))
                            ->required()
                            ->maxLength(100)
                            ->helperText(__('articles.help.title_en'))
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (Get $get, Set $set, ?string $state) {
                                if (!$get('slug') && $state) {
                                    $set('slug', Str::slug($state));
                                }
                            })
                            ->columnSpan(1),

                        TextInput::make('title_ar')
                            ->label(__('articles.fields.title_ar'))
                            ->placeholder(__('articles.placeholders.title_ar'))
                            ->required()
                            ->maxLength(100)
                            ->helperText(__('articles.help.title_ar'))
                            ->columnSpan(1),

                        TextInput::make('author_en')
                            ->label(__('articles.fields.author_en'))
                            ->placeholder(__('articles.placeholders.author_en'))
                            ->required()
                            ->maxLength(100)
                            ->helperText(__('articles.help.author_en'))
                            ->columnSpan(1),

                        TextInput::make('author_ar')
                            ->label(__('articles.fields.author_ar'))
                            ->placeholder(__('articles.placeholders.author_ar'))
                            ->required()
                            ->maxLength(100)
                            ->helperText(__('articles.help.author_ar'))
                            ->columnSpan(1),

                        Textarea::make('short_description_en')
                            ->label(__('articles.fields.short_description_en'))
                            ->placeholder(__('articles.placeholders.short_description_en'))
                            ->required()
                            ->maxLength(250)
                            ->helperText(__('articles.help.short_description_en'))
                            ->rows(3)
                            ->columnSpan(1),

                        Textarea::make('short_description_ar')
                            ->label(__('articles.fields.short_description_ar'))
                            ->placeholder(__('articles.placeholders.short_description_ar'))
                            ->required()
                            ->maxLength(250)
                            ->helperText(__('articles.help.short_description_ar'))
                            ->rows(3)
                            ->columnSpan(1),
                    ]),

                // Content Section
                Section::make(__('articles.form.sections.content'))
                    ->description(__('articles.form.sections.content_description'))
                    ->icon('heroicon-o-pencil-square')
                    ->columns(1)
                    ->columnSpanFull()
                    ->schema([
                        Repeater::make('content')
                            ->label(__('articles.fields.content'))
                            ->required()
                            ->helperText(__('articles.help.content'))
                            ->collapsible()
                            ->collapsed(fn($operation) => $operation === 'edit')
                            ->itemLabel(fn($state) => $state['language'] === 'en' ? __('articles.languages.english') : __('articles.languages.arabic'))
                            ->schema([
                                // Language Select
                                Select::make('language')
                                    ->label(__('articles.fields.language'))
                                    ->placeholder(__('articles.placeholders.language'))
                                    ->native(false)
                                    ->disableOptionsWhenSelectedInSiblingRepeaterItems()
                                    ->options([
                                        'en' => __('articles.languages.english'),
                                        'ar' => __('articles.languages.arabic'),
                                    ])
                                    ->required()
                                    ->helperText(__('articles.help.language'))
                                    ->columnSpanFull(),

                                Builder::make('content_details')
                                    ->label(__('articles.fields.content_details'))
                                    ->required()
                                    ->helperText(__('articles.help.content_details'))
                                    ->columnSpanFull()
                                    ->collapsible()
                                    ->collapsed(fn($operation) => $operation === 'edit')
                                    ->blocks([
                                        Block::make('text')
                                            ->label(__('articles.fields.text'))
                                            ->schema([
                                                RichEditor::make('text')
                                                    ->label(__('articles.fields.text'))
                                                    ->placeholder(__('articles.placeholders.text'))
                                                    ->toolbarButtons([
                                                        'bold',
                                                        'italic',
                                                        'underline',
                                                        'strike',
                                                        'link',
                                                        'bulletList',
                                                        'orderedList',
                                                        'h1',
                                                        'h2',
                                                        'h3',
                                                        'blockquote',
                                                    ])
                                                    ->required()
                                                    ->helperText(__('articles.help.text'))
                                                    ->columnSpanFull(),
                                            ]),
                                        // Quote
                                        Block::make('quote')
                                            ->label(__('articles.fields.quote'))
                                            ->schema([
                                                Textarea::make('quote')
                                                    ->label(__('articles.fields.quote'))
                                                    ->placeholder(__('articles.placeholders.quote'))
                                                    ->required()
                                                    ->helperText(__('articles.help.quote'))
                                                    ->columnSpanFull(),
                                            ]),
                                        // Title
                                        Block::make('title')
                                            ->label(__('articles.fields.title'))
                                            ->schema([
                                                TextInput::make('title')
                                                    ->label(__('articles.fields.title'))
                                                    ->placeholder(__('articles.placeholders.title'))
                                                    ->required()
                                                    ->helperText(__('articles.help.title'))
                                                    ->columnSpanFull(),
                                            ]),
                                        // List Of text
                                        Block::make('list')
                                            ->label(__('articles.fields.list'))
                                            ->schema([
                                                Repeater::make('items')
                                                    ->label(__('articles.fields.items'))
                                                    ->required()
                                                    ->reorderable()
                                                    ->collapsible()
                                                    ->collapsed(fn($operation) => $operation === 'edit')
                                                    ->table([
                                                        TableColumn::make(__('articles.fields.item')),
                                                    ])
                                                    ->simple(
                                                        TextInput::make('item')
                                                            ->label(__('articles.fields.item'))
                                                            ->placeholder(__('articles.placeholders.item')),
                                                    ),
                                            ]),
                                        // Image
                                        Block::make('image')
                                            ->label(__('articles.fields.image'))
                                            ->schema([
                                                SpatieMediaLibraryFileUpload::make('article_image')
                                                    ->label(__('articles.fields.image'))
                                                    ->placeholder(__('articles.placeholders.image'))
                                                    ->collection('article_images')
                                                    ->directory('articles')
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
                                        // Video
                                        Block::make('video')
                                            ->label(__('articles.fields.video'))
                                            ->schema([
                                                TextInput::make('video')
                                                    ->label(__('articles.fields.video'))
                                                    ->placeholder(__('articles.placeholders.video'))
                                                    ->required()
                                                    ->helperText(__('articles.help.video'))
                                                    ->columnSpanFull(),
                                            ]),
                                    ]),
                            ])
                    ]),

                // Media Section
                Section::make(__('articles.form.sections.media'))
                    ->description(__('articles.form.sections.media_description'))
                    ->icon('heroicon-o-photo')
                    ->columns(1)
                    ->columnSpanFull()
                    ->schema([
                        SpatieMediaLibraryFileUpload::make('main_image')
                            ->label(__('articles.fields.main_image'))
                            ->placeholder(__('articles.placeholders.main_image'))
                            ->helperText(__('articles.help.main_image'))
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/gif', 'image/webp'])
                            ->maxSize(2048) // 2MB
                            ->required()
                            ->conversion('thumb')
                            ->collection('main_images')
                            // ->directory('articles')
                            // ->visibility('public')
                            ->disk('public')
                            ->conversionsDisk('public')
                            ->multiple()
                            ->maxFiles(1)
                            ->image()
                            ->preserveFilenames()
                            ->imageEditor()
                            ->imageCropAspectRatio('16:9')
                            ->imageResizeTargetWidth('1200')
                            ->imageResizeTargetHeight('630')
                            ->columnSpanFull(),
                    ]),

                // Settings Section
                Section::make(__('articles.form.sections.settings'))
                    ->description(__('articles.form.sections.settings_description'))
                    ->icon('heroicon-o-cog-6-tooth')
                    ->columns(3)
                    ->columnSpanFull()
                    ->schema([
                        Select::make('category_id')
                            ->label(__('articles.fields.category_id'))
                            ->placeholder(__('articles.placeholders.category_id'))
                            ->relationship('category', 'name_en', modifyQueryUsing: function ($query) {
                                return $query->where('is_active', true)
                                    ->where('type', 'article');
                            })
                            ->searchable()
                            ->preload()
                            ->required()
                            ->helperText(__('articles.help.category_id'))
                            ->columnSpan(1),

                        TextInput::make('reading_time')
                            ->label(__('articles.fields.reading_time'))
                            ->placeholder(__('articles.placeholders.reading_time'))
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->maxValue(999)
                            ->helperText(__('articles.help.reading_time'))
                            ->required()
                            ->suffix(__('articles.fields.minutes'))
                            ->columnSpan(1),

                        TextInput::make('views')
                            ->label(__('articles.fields.views'))
                            ->placeholder(__('articles.placeholders.views'))
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->helperText(__('articles.help.views'))
                            ->required()
                            ->columnSpan(1),

                        Toggle::make('is_active')
                            ->label(__('articles.fields.is_active'))
                            ->helperText(__('articles.help.is_active'))
                            ->default(true)
                            ->required()
                            ->inline(false)
                            ->columnSpan(1),

                        Toggle::make('is_featured')
                            ->label(__('articles.fields.is_featured'))
                            ->helperText(__('articles.help.is_featured'))
                            ->default(false)
                            ->required()
                            ->inline(false)
                            ->columnSpan(1),

                        Toggle::make('is_popular')
                            ->label(__('articles.fields.is_popular'))
                            ->helperText(__('articles.help.is_popular'))
                            ->default(false)
                            ->required()
                            ->inline(false)
                            ->columnSpan(1),

                        DateTimePicker::make('published_at')
                            ->label(__('articles.fields.published_at'))
                            ->placeholder(__('articles.placeholders.published_at'))
                            ->helperText(__('articles.help.published_at'))
                            ->columnSpan(3),
                    ]),
            ])
            ->columns(1);
    }
}
