<?php

namespace App\Filament\Resources\SectionBlocks\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Repeater\TableColumn;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class SectionBlockForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('section_blocks.form.sections.block_information_title'))
                    ->description(__('section_blocks.form.sections.block_information_description'))
                    ->columns(4)
                    ->columnSpanFull()
                    ->schema([
                        Select::make('page_id')
                            ->label(__('section_blocks.fields.page'))
                            ->relationship('page', 'title', modifyQueryUsing: fn($query) => $query->published())
                            ->getOptionLabelFromRecordUsing(fn($record) => $record->title)
                            ->native(false)
                            ->live(onBlur: true)
                            ->preload()
                            ->searchable()
                            ->required()
                            ->afterStateUpdated(function (Set $set, $state) {
                                $set('section_id', null);
                            }),
                        Select::make('section_id')
                            ->label(__('section_blocks.fields.section_id'))
                            ->relationship('section', 'title', modifyQueryUsing: fn($query) => $query->active())
                            ->disabled(fn($get) => $get('page_id') == null)
                            ->getOptionLabelFromRecordUsing(fn($record) => $record->title)
                            ->native(false)
                            ->preload()
                            ->searchable()
                            ->required(),
                        TextInput::make('title')
                            ->label(__('section_blocks.fields.title'))
                            ->placeholder(__('section_blocks.placeholders.title'))
                            ->required(),
                        TextInput::make('key')
                            ->label(__('section_blocks.fields.key'))
                            ->placeholder(__('section_blocks.placeholders.key'))
                            ->alphaDash()
                            ->required()
                            ->unique('section_blocks', 'key', modifyRuleUsing: function ($rule, Get $get) {
                                return $rule->where('section_id', $get('section_id'));
                            }),
                        // Toggle::make('is_active')
                        //     ->label(__('section_blocks.fields.is_active'))
                        //     ->onColor('success')
                        //     ->offColor('danger')
                        //     ->default(true)
                        //     ->inline(false),
                    ]),
                // A Repeater for block contents, describing that block contains a text or image or text area, so we need to define that structure
                Section::make(__('section_blocks.fields.contents'))
                    ->columnSpanFull()
                    ->schema([
                        Repeater::make('contents')
                            ->label(__('section_blocks.fields.contents'))
                            ->columns(2)
                            ->collapsible()
                            ->collapsed(fn($operation) => $operation == 'edit')
                            ->itemLabel(fn(array $state) => $state['key'])
                            ->schema([
                                // key
                                TextInput::make('key')
                                    ->label(__('section_blocks.fields.key'))
                                    ->placeholder(__('section_blocks.placeholders.key'))
                                    ->unique('section_blocks', 'contents->key')
                                    ->required(),

                                // Type (Single or Multiple)
                                Select::make('type')
                                    ->label(__('section_blocks.fields.type'))
                                    ->native(false)
                                    ->preload()
                                    ->searchable()
                                    ->required()
                                    ->options([
                                        'single' => __('section_blocks.fields.single'),
                                        'multiple' => __('section_blocks.fields.multiple'),
                                    ]),

                                Repeater::make('details')
                                    ->columnSpanFull()
                                    ->label(__('section_blocks.fields.contents'))
                                    ->table([
                                        TableColumn::make(__('section_blocks.fields.key'))
                                            ->markAsRequired(),
                                        TableColumn::make(__('section_blocks.fields.type'))
                                            ->width('20%')
                                            ->markAsRequired(),
                                    ])
                                    ->schema([
                                        TextInput::make('key')
                                            ->label(__('section_blocks.fields.key'))
                                            ->placeholder(__('section_blocks.placeholders.key'))
                                            ->unique('section_blocks', 'contents->key')
                                            ->required(),
                                        Select::make('type')
                                            ->label(__('section_blocks.fields.type'))
                                            ->native(false)
                                            ->preload()
                                            ->searchable()
                                            ->options([
                                                'text' => __('section_blocks.fields.text'),
                                                'rich_text_value' => __('section_blocks.fields.rich_text_value'),
                                                'image' => __('section_blocks.fields.image'),
                                                'video' => __('section_blocks.fields.video'),
                                            ])
                                            ->required(),
                                    ])
                                    ->columns(2)
                                    ->hiddenLabel()
                                    ->addActionLabel(__('section_blocks.fields.add_content'))
                                    ->defaultItems(1)
                                    ->deletable()
                                    ->grid(2)
                                    ->gridContainer(true),
                                // ->deletable(fn($record, $operation) => $operation == 'edit' && $record != null && count($record->contents) <= 1),
                            ]),
                    ]),
            ]);
    }
}
