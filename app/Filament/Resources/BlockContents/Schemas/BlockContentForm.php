<?php

namespace App\Filament\Resources\BlockContents\Schemas;

use App\Models\SectionBlock;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BlockContentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('block_contents.form.sections.block_content_information'))
                    ->description(__('block_contents.form.sections.block_content_information_description'))
                    ->columnSpanFull()
                    ->columns(4)
                    ->schema([
                        Select::make('page_id')
                            ->label(__('block_contents.form.fields.page_id'))
                            ->placeholder(__('block_contents.form.placeholders.select_page'))
                            ->helperText(__('block_contents.form.help.page_selection'))
                            ->relationship('page', 'title', modifyQueryUsing: function ($query, $operation, $get) {
                                return $query->where('is_published', true)
                                    ->has('sections')
                                    ->orderBy('order');
                            })
                            ->native(false)
                            ->live()
                            ->afterStateUpdated(function ($get, $set, $state) {
                                $set('section_id', null);
                                $set('block_id', null);
                                $set('language_id', null);
                                $set('contents', []);
                            }),
                        Select::make('section_id')
                            ->label(__('block_contents.form.fields.section_id'))
                            ->placeholder(__('block_contents.form.placeholders.select_section'))
                            ->helperText(__('block_contents.form.help.section_selection'))
                            ->relationship('section', 'title', modifyQueryUsing: function ($query, $operation, $get) {
                                return $query->where('page_id', $get('page_id'))
                                    ->orderBy('order');
                            })
                            ->disabled(fn($get) => $get('page_id') === null)
                            ->native(false)
                            ->live()
                            ->afterStateUpdated(function ($get, $set, $state) {
                                $set('block_id', null);
                                $set('language_id', null);
                                $set('contents', []);
                            }),
                        Select::make('block_id')
                            ->label(__('block_contents.form.fields.block_id'))
                            ->placeholder(__('block_contents.form.placeholders.select_block'))
                            ->helperText(__('block_contents.form.help.block_selection'))
                            ->relationship('block', 'title', modifyQueryUsing: function ($query, $operation, $get) {
                                return $query->where('section_id', $get('section_id'));
                            })
                            ->disabled(fn($get) => $get('section_id') === null)
                            ->native(false)
                            ->live()
                            ->afterStateUpdated(function ($get, $set, $state) {
                                // Reset the language_id when block_id changes
                                $set('language_id', null);
                                $set('contents', []);
                                if ($state) {
                                    $block = SectionBlock::find($state);
                                    if ($block) {
                                        $set('contents', $block->contents);
                                        // $set('type', $block->type);
                                    }
                                }
                            })
                            ->afterStateHydrated(function ($get, $set, $state) {
                                // Reset the contents when block_id is hydrated
                                if ($state) {
                                    $block = SectionBlock::find($state);
                                    if ($block) {
                                        $set('contents', $block->contents);
                                        // $set('type', $block->type);
                                    }
                                }
                            }),
                        Select::make('language_id')
                            ->label(__('block_contents.form.fields.language_id'))
                            ->placeholder(__('block_contents.form.placeholders.select_language'))
                            ->helperText(__('block_contents.form.help.language_selection'))
                            ->native(false)
                            ->relationship('language', 'name', modifyQueryUsing: function ($query, $operation, $get) {
                                if ($operation === 'create') {
                                    return $query->whereDoesntHave('blockContents', function ($query) use ($get) {
                                        $query->where('block_id', $get('block_id'))
                                            ->where('page_id', $get('page_id'))
                                            ->where('section_id', $get('section_id'));
                                    });
                                }
                                return $query->orderBy('name');
                            })
                            ->disabled(fn($get) => $get('block_id') === null)
                            ->required(),
                        // Toggle::make('active')
                        //     ->label(__('block_contents.form.fields.active'))
                        //     ->required(),
                    ]),
                Section::make(__('block_contents.form.sections.block_content_details'))
                    ->description(__('block_contents.form.sections.block_content_details_description'))
                    ->columnSpanFull()
                    ->columns(1)
                    ->visible(fn($get) => $get('block_id') !== null)
                    ->schema(function ($get) {
                        return [
                            Repeater::make('details')
                                ->label(__('block_contents.form.fields.details'))
                                ->addActionLabel(__('block_contents.form.repeater.actions.add_content_item'))
                                ->schema([
                                    Select::make('key')
                                        ->label(__('block_contents.form.fields.key'))
                                        ->placeholder(__('block_contents.form.placeholders.select_content_key'))
                                        ->helperText(__('block_contents.form.help.content_key_selection'))
                                        ->live(onBlur: true)
                                        ->native(false)
                                        ->columnSpanFull()
                                        ->options(fn($get) => collect($get('../../contents'))?->pluck('key', 'key') ?: [])
                                        ->disabled(fn($get) => $get('../../contents') === null)
                                        ->disableOptionsWhenSelectedInSiblingRepeaterItems()
                                        ->afterStateUpdated(function ($get, $set, $state) {
                                            $set('type', null);
                                            if ($state) {
                                                $type = collect($get('../../contents'))?->firstWhere('key', $state)['type'] ?? null;
                                                $details = collect($get('../../contents'))?->firstWhere('key', $state)['details'] ?? [];
                                                $set('type', $type);
                                                $set('details', $details);
                                            }
                                        })
                                        ->afterStateHydrated(function ($get, $set, $state) {
                                            if ($state) {
                                                $type = collect($get('../../contents'))?->firstWhere('key', $state)['type'] ?? null;
                                                $details = collect($get('../../contents'))?->firstWhere('key', $state)['details'] ?? [];
                                                $set('details', $details);
                                                $set('type', $type);
                                            }
                                        }),

                                    Repeater::make('single_contents')
                                        ->label(__('block_contents.form.fields.single_contents'))
                                        ->addActionLabel(__('block_contents.form.repeater.actions.add_single_content'))
                                        ->columnSpanFull()
                                        ->collapsible()
                                        ->columns(2)
                                        ->collapsed(fn($operation) => $operation === 'edit')
                                        ->visible(fn($get) => $get('key') !== null && $get('type') !== null && $get('type') === 'single' && $get('details') !== null)
                                        ->itemLabel(function (array $state): ?string {
                                            return $state['content_key'] ?? __('block_contents.form.fields.content_key');
                                        })
                                        ->schema([
                                            Select::make('content_key')
                                                ->label(__('block_contents.form.fields.content_key'))
                                                ->placeholder(__('block_contents.form.placeholders.select_content_key'))
                                                ->live(onBlur: true)
                                                ->native(false)
                                                ->options(fn($get) => collect($get('../../details'))?->pluck('key', 'key') ?: [])
                                                ->disableOptionsWhenSelectedInSiblingRepeaterItems(),

                                            TextInput::make('text_value')
                                                ->label(__('block_contents.form.fields.text_value'))
                                                ->placeholder(__('block_contents.form.placeholders.enter_text_value'))
                                                ->visible(fn($get) => $get('content_key')
                                                    && $get('../../details')
                                                    && collect($get('../../details'))?->firstWhere('key', $get('content_key'))['type'] === 'text')
                                                ->required(), // Add this 

                                            FileUpload::make('file_value')
                                                ->label(__('block_contents.form.fields.file_value'))
                                                ->placeholder(__('block_contents.form.placeholders.upload_file'))
                                                ->helperText(__('block_contents.form.help.file_upload'))
                                                ->disk('public')
                                                ->visibility('public')
                                                ->visible(fn($get) => $get('content_key')
                                                    && $get('../../details')
                                                    && in_array(collect($get('../../details'))?->firstWhere('key', $get('content_key'))['type'], ['image', 'video']))
                                                ->directory('block_contents')
                                                ->required()
                                                ->live(onBlur: true)
                                                ->maxFiles(1)
                                                ->maxSize(2048)
                                                ->acceptedFileTypes(['image/*', 'video/*']),

                                            RichEditor::make('rich_text_value')
                                                ->label(__('block_contents.form.fields.rich_text_value'))
                                                ->placeholder(__('block_contents.form.placeholders.enter_rich_text'))
                                                ->helperText(__('block_contents.form.help.rich_text_editor'))
                                                ->visible(fn($get) => $get('content_key')
                                                    && $get('../../details')
                                                    && collect($get('../../details'))?->firstWhere('key', $get('content_key'))['type'] === 'rich_text_value')
                                                ->columnSpanFull()
                                                ->toolbarButtons([
                                                    ['bold', 'italic', 'underline', 'strike', 'subscript', 'superscript', 'link'],
                                                    ['h2', 'h3', 'alignStart', 'alignCenter', 'alignEnd'],
                                                    ['blockquote', 'bulletList', 'orderedList'],
                                                    ['table', 'attachFiles'], // The `customBlocks` and `mergeTags` tools are also added here if those features are used.
                                                    ['undo', 'redo'],
                                                ])
                                                ->required(),
                                        ]),

                                    Repeater::make('multiple_contents')
                                        ->label(__('block_contents.form.fields.multiple_contents'))
                                        ->addActionLabel(__('block_contents.form.repeater.actions.add_multiple_content'))
                                        ->collapsible()
                                        ->columnSpanFull()
                                        ->columns(2)
                                        ->visible(fn($get) => $get('key') !== null && $get('type') !== null && $get('type') === 'multiple' && $get('details') !== null)
                                        ->collapsed(fn($operation) => $operation === 'edit')
                                        ->itemLabel(function (array $state, $index): ?string {
                                            return __('block_contents.form.fields.content_key') . ' ' . ($index);
                                        })
                                        ->schema([
                                            Repeater::make('list')
                                                ->label(__('block_contents.form.fields.list'))
                                                ->addActionLabel(__('block_contents.form.repeater.actions.add_list_item'))
                                                ->columnSpanFull()
                                                ->schema([
                                                    Select::make('content_key')
                                                        ->label(__('block_contents.form.fields.content_key'))
                                                        ->placeholder(__('block_contents.form.placeholders.select_content_key'))
                                                        ->live(onBlur: true)
                                                        ->native(false)
                                                        ->options(fn($get) => collect($get('../../../../details'))?->pluck('key', 'key') ?: [])
                                                        ->disabled(fn($get) => $get('../../../../details') === null)
                                                        ->disableOptionsWhenSelectedInSiblingRepeaterItems(),

                                                    // base on the type of the selected content_key, show the appropriate input
                                                    TextInput::make('text_value')
                                                        ->label(__('block_contents.form.fields.text_value'))
                                                        ->placeholder(__('block_contents.form.placeholders.enter_text_value'))
                                                        ->visible(fn($get) => $get('content_key')
                                                            && $get('../../../../details')
                                                            && collect($get('../../../../details'))?->firstWhere('key', $get('content_key'))['type'] === 'text')
                                                        ->required(),

                                                    FileUpload::make('file_value')
                                                        ->label(__('block_contents.form.fields.file_value'))
                                                        ->placeholder(__('block_contents.form.placeholders.upload_file'))
                                                        ->helperText(__('block_contents.form.help.file_upload'))
                                                        ->disk('public')
                                                        ->visibility('public')
                                                        ->visible(fn($get) => $get('content_key')
                                                            && $get('../../../../details')
                                                            && in_array(collect($get('../../../../details'))?->firstWhere('key', $get('content_key'))['type'], ['image', 'video']))
                                                        ->directory('block_contents')
                                                        ->required()
                                                        ->live(onBlur: true)
                                                        ->maxFiles(1)
                                                        ->maxSize(2048)
                                                        ->acceptedFileTypes(['image/*', 'video/*']),

                                                    RichEditor::make('rich_text_value')
                                                        ->label(__('block_contents.form.fields.rich_text_value'))
                                                        ->placeholder(__('block_contents.form.placeholders.enter_rich_text'))
                                                        ->helperText(__('block_contents.form.help.rich_text_editor'))
                                                        ->visible(fn($get) => $get('content_key')
                                                            && $get('../../../../details')
                                                            && collect($get('../../../../details'))?->firstWhere('key', $get('content_key'))['type'] === 'rich_text_value')
                                                        ->columnSpanFull()
                                                        ->toolbarButtons([
                                                            ['bold', 'italic', 'underline', 'strike', 'subscript', 'superscript', 'link'],
                                                            ['h2', 'h3', 'alignStart', 'alignCenter', 'alignEnd'],
                                                            ['blockquote', 'bulletList', 'orderedList'],
                                                            ['table', 'attachFiles'], // The `customBlocks` and `mergeTags` tools are also added here if those features are used.
                                                            ['undo', 'redo'],
                                                        ])
                                                        ->required(),
                                                ])
                                                ->columns(2)
                                                ->collapsible(true)
                                                ->collapsed(fn($operation) => $operation === 'edit')
                                                ->columnSpanFull()
                                                ->addActionLabel(__('block_contents.form.repeater.actions.add_content_item'))
                                                ->reorderable()
                                                ->deletable(true)
                                                ->live(onBlur: true)
                                                ->defaultItems(1)
                                                ->itemLabel(function (array $state): ?string {
                                                    return $state['content_key'] ?? __('block_contents.form.fields.content_key');
                                                }),
                                        ])
                                ])
                                ->columns(2)
                                ->collapsible(true)
                                ->collapsed(fn($operation) => $operation === 'edit')
                                ->columnSpanFull()
                                ->addActionLabel(__('block_contents.form.repeater.actions.add_content_item'))
                                ->reorderable()
                                ->deletable(true)
                                ->live(onBlur: true)
                                ->defaultItems(1)
                                ->itemLabel(function (array $state): ?string {
                                    return $state['key'] ?? __('block_contents.form.fields.key');
                                }),
                        ];
                    }),
                // Section::make('Block Content Details')
                //     ->description('Add content details for the selected block.')
                //     ->columnSpanFull()
                //     ->columns(1)
                //     ->schema(function ($get) {
                //         if ($get('type') == 'single') {
                //             return [
                //                 Repeater::make('details')
                //                     ->schema([
                //                         Select::make('content_key')
                //                             ->live(onBlur: true)
                //                             ->native(false)
                //                             ->options(fn($get) => collect($get('../../contents'))?->pluck('key', 'key') ?: [])
                //                             ->disabled(fn($get) => $get('../../contents') === null)
                //                             ->disableOptionsWhenSelectedInSiblingRepeaterItems(),

                //                         // base on the type of the selected content_key, show the appropriate input
                //                         TextInput::make('text_value')
                //                             ->label('Content Value')
                //                             ->visible(fn($get) => $get('content_key')
                //                                 && $get('../../contents')
                //                                 && collect($get('../../contents'))?->firstWhere('key', $get('content_key'))['type'] === 'text')
                //                             ->required(), // Add this 

                //                         FileUpload::make('file_value')
                //                             ->label('Content Value')
                //                             ->disk('public')
                //                             ->visibility('public')
                //                             ->visible(fn($get) => $get('content_key')
                //                                 && $get('../../contents')
                //                                 && in_array(collect($get('../../contents'))?->firstWhere('key', $get('content_key'))['type'], ['image', 'video']))
                //                             ->directory('block_contents')
                //                             ->required()
                //                             ->live(onBlur: true)
                //                             ->maxFiles(1)
                //                             ->acceptedFileTypes(['image/*', 'video/*', 'audio/*'])
                //                             ->helperText('Upload a file for this content key.'),

                //                         RichEditor::make('rich_text_value')
                //                             ->label('Content Value')
                //                             ->visible(fn($get) => $get('content_key')
                //                                 && $get('../../contents')
                //                                 && collect($get('../../contents'))?->firstWhere('key', $get('content_key'))['type'] === 'rich_text_value')
                //                             ->columnSpanFull()
                //                             ->toolbarButtons([
                //                                 ['bold', 'italic', 'underline', 'strike', 'subscript', 'superscript', 'link'],
                //                                 ['h2', 'h3', 'alignStart', 'alignCenter', 'alignEnd'],
                //                                 ['blockquote', 'bulletList', 'orderedList'],
                //                                 ['table', 'attachFiles'], // The `customBlocks` and `mergeTags` tools are also added here if those features are used.
                //                                 ['undo', 'redo'],
                //                             ])
                //                             ->required(),
                //                     ])
                //                     ->columns(2)
                //                     ->collapsible(true)
                //                     ->collapsed(fn($operation) => $operation === 'edit')
                //                     ->columnSpanFull()
                //                     ->addActionLabel('Add Content Item')
                //                     ->reorderable()
                //                     ->deletable(true)
                //                     ->live(onBlur: true)
                //                     ->defaultItems(1)
                //                     ->itemLabel(function (array $state): ?string {
                //                         return $state['content_key'] ?? 'Block Content Item';
                //                     }),
                //             ];
                //         } else if ($get('type') == 'multiple') {
                //             return [
                //                 Repeater::make('details')
                //                     ->collapsible()
                //                     ->collapsed(fn($operation) => $operation === 'edit')
                //                     ->itemLabel(function (array $state, $index): ?string {
                //                         return 'Item ' . ($index + 1);
                //                     })
                //                     ->schema([
                //                         Repeater::make('list')
                //                             ->schema([
                //                                 Select::make('content_key')
                //                                     ->live(onBlur: true)
                //                                     ->native(false)
                //                                     ->options(fn($get) => collect($get('../../../../contents'))?->pluck('key', 'key') ?: [])
                //                                     ->disabled(fn($get) => $get('../../../../contents') === null)
                //                                     ->disableOptionsWhenSelectedInSiblingRepeaterItems(),

                //                                 // base on the type of the selected content_key, show the appropriate input
                //                                 TextInput::make('text_value')
                //                                     ->label('Content Value')
                //                                     ->visible(fn($get) => $get('content_key')
                //                                         && $get('../../../../contents')
                //                                         && collect($get('../../../../contents'))?->firstWhere('key', $get('content_key'))['type'] === 'text')
                //                                     ->required(), // Add this 

                //                                 FileUpload::make('file_value')
                //                                     ->label('Content Value')
                //                                     ->disk('public')
                //                                     ->visibility('public')
                //                                     ->visible(fn($get) => $get('content_key')
                //                                         && $get('../../../../contents')
                //                                         && in_array(collect($get('../../../../contents'))?->firstWhere('key', $get('content_key'))['type'], ['image', 'video']))
                //                                     ->directory('block_contents')
                //                                     ->required()
                //                                     ->live(onBlur: true)
                //                                     ->maxFiles(1)
                //                                     ->acceptedFileTypes(['image/*', 'video/*', 'audio/*'])
                //                                     ->helperText('Upload a file for this content key.'),

                //                                 RichEditor::make('rich_text_value')
                //                                     ->label('Content Value')
                //                                     ->visible(fn($get) => $get('content_key')
                //                                         && $get('../../../../contents')
                //                                         && collect($get('../../../../contents'))?->firstWhere('key', $get('content_key'))['type'] === 'rich_text_value')
                //                                     ->columnSpanFull()
                //                                     ->toolbarButtons([
                //                                         ['bold', 'italic', 'underline', 'strike', 'subscript', 'superscript', 'link'],
                //                                         ['h2', 'h3', 'alignStart', 'alignCenter', 'alignEnd'],
                //                                         ['blockquote', 'bulletList', 'orderedList'],
                //                                         ['table', 'attachFiles'], // The `customBlocks` and `mergeTags` tools are also added here if those features are used.
                //                                         ['undo', 'redo'],
                //                                     ])
                //                                     ->required(),
                //                             ])
                //                             ->columns(2)
                //                             ->collapsible(true)
                //                             ->collapsed(fn($operation) => $operation === 'edit')
                //                             ->columnSpanFull()
                //                             ->addActionLabel('Add Content Item')
                //                             ->reorderable()
                //                             ->deletable(true)
                //                             ->live(onBlur: true)
                //                             ->defaultItems(1)
                //                             ->itemLabel(function (array $state): ?string {
                //                                 return $state['content_key'] ?? 'Block Content Item';
                //                             }),
                //                     ])
                //             ];
                //         } else {
                //             return [];
                //         }
                //     }),
            ]);
    }

    protected function getDetailsRepeater(): Repeater
    {
        return Repeater::make('details')
            ->label(__('block_contents.form.fields.details'))
            ->addActionLabel(__('block_contents.form.repeater.actions.add_content_item'))
            ->schema([
                Select::make('content_key')
                    ->label(__('block_contents.form.fields.content_key'))
                    ->placeholder(__('block_contents.form.placeholders.select_content_key'))
                    ->helperText(__('block_contents.form.help.content_key_selection'))
                    ->live(onBlur: true)
                    ->native(false)
                    ->options(fn($get) => collect($get('../../contents'))?->pluck('key', 'key') ?: [])
                    ->disabled(fn($get) => $get('../../contents') === null)
                    ->disableOptionsWhenSelectedInSiblingRepeaterItems(),

                // base on the type of the selected content_key, show the appropriate input
                TextInput::make('text_value')
                    ->label(__('block_contents.form.fields.text_value'))
                    ->placeholder(__('block_contents.form.placeholders.enter_text_value'))
                    ->visible(fn($get) => $get('content_key')
                        && $get('../../contents')
                        && collect($get('../../contents'))?->firstWhere('key', $get('content_key'))['type'] === 'text')
                    ->required(), // Add this 

                SpatieMediaLibraryFileUpload::make('file_value')
                    ->label(__('block_contents.form.fields.file_value'))
                    ->placeholder(__('block_contents.form.placeholders.upload_file'))
                    ->helperText(__('block_contents.form.help.file_upload'))
                    ->collection('block_contents')
                    ->maxSize(2048)
                    ->visible(fn($get) => $get('content_key')
                        && $get('../../contents')
                        && in_array(collect($get('../../contents'))?->firstWhere('key', $get('content_key'))['type'], ['image', 'video']))
                    ->directory('block_contents')
                    ->required()
                    ->live(onBlur: true)
                    ->maxFiles(1)
                    ->acceptedFileTypes(['image/*', 'video/*']),

                RichEditor::make('rich_text_value')
                    ->label(__('block_contents.form.fields.rich_text_value'))
                    ->placeholder(__('block_contents.form.placeholders.enter_rich_text'))
                    ->helperText(__('block_contents.form.help.rich_text_editor'))
                    ->visible(fn($get) => $get('content_key')
                        && $get('../../contents')
                        && collect($get('../../contents'))?->firstWhere('key', $get('content_key'))['type'] === 'rich_text_value')
                    ->columnSpanFull()
                    ->toolbarButtons([
                        ['bold', 'italic', 'underline', 'strike', 'subscript', 'superscript', 'link'],
                        ['h2', 'h3', 'alignStart', 'alignCenter', 'alignEnd'],
                        ['blockquote', 'bulletList', 'orderedList'],
                        ['table', 'attachFiles'], // The `customBlocks` and `mergeTags` tools are also added here if those features are used.
                        ['undo', 'redo'],
                    ])
                    ->required(),
            ])
            ->columns(2)
            ->collapsible(true)
            ->collapsed(fn($operation) => $operation === 'edit')
            ->columnSpanFull()
            ->addActionLabel(__('block_contents.form.repeater.actions.add_content_item'))
            ->reorderable()
            ->deletable(true)
            ->live(onBlur: true)
            ->defaultItems(1)
            ->itemLabel(function (array $state): ?string {
                return $state['content_key'] ?? __('block_contents.form.fields.content_key');
            });
    }
}
