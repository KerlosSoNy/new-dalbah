<?php

namespace App\Filament\Resources\Faqs\Schemas;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class FaqForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Main Content Section
                Section::make(__('faq.form.sections.content'))
                    ->description(__('faq.form.sections.content_description'))
                    ->icon('heroicon-o-document-text')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('question_en')
                            ->label(__('faq.fields.question_en'))
                            ->placeholder(__('faq.placeholders.question_en'))
                            ->required()
                            ->maxLength(255)
                            ->helperText(__('faq.help.question_en'))
                            ->columnSpan(1),

                        TextInput::make('question_ar')
                            ->label(__('faq.fields.question_ar'))
                            ->placeholder(__('faq.placeholders.question_ar'))
                            ->required()
                            ->maxLength(255)
                            ->helperText(__('faq.help.question_ar'))
                            ->columnSpan(1),

                        RichEditor::make('answer_en')
                            ->label(__('faq.fields.answer_en'))
                            ->placeholder(__('faq.placeholders.answer_en'))
                            ->required()
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'underline',
                                'bulletList',
                                'orderedList',
                                'link',
                                'undo',
                                'redo',
                            ])
                            ->helperText(__('faq.help.answer_en'))
                            ->columnSpan(1),

                        RichEditor::make('answer_ar')
                            ->label(__('faq.fields.answer_ar'))
                            ->placeholder(__('faq.placeholders.answer_ar'))
                            ->required()
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'underline',
                                'bulletList',
                                'orderedList',
                                'link',
                                'undo',
                                'redo',
                            ])
                            ->helperText(__('faq.help.answer_ar'))
                            ->columnSpan(1),
                    ]),

                // Categorization & Organization
                Section::make(__('faq.form.sections.organization'))
                    ->description(__('faq.form.sections.organization_description'))
                    ->icon('heroicon-o-folder')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        Select::make('category_id')
                            ->label(__('faq.fields.category'))
                            ->placeholder(__('faq.placeholders.category'))
                            ->relationship('category', 'name_en', modifyQueryUsing: function ($query) {
                                return $query->where('is_active', true)
                                    ->where('type', 'faq');
                            })
                            ->searchable()
                            ->preload()
                            ->required()
                            ->columnSpan(1),

                        TagsInput::make('tags')
                            ->label(__('faq.fields.tags'))
                            ->placeholder(__('faq.placeholders.tags'))
                            ->helperText(__('faq.help.tags'))
                            ->suggestions([
                                'general',
                                'technical',
                                'billing',
                                'support',
                                'account',
                                'features'
                            ])
                            ->columnSpan(1),
                    ]),

                // Display Settings
                Section::make(__('faq.form.sections.display_settings'))
                    ->description(__('faq.form.sections.display_settings_description'))
                    ->icon('heroicon-o-cog-6-tooth')
                    ->columns(3)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('sort_order')
                            ->label(__('faq.fields.sort_order'))
                            ->placeholder('0')
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->maxValue(9999)
                            ->helperText(__('faq.help.sort_order'))
                            ->required()
                            ->columnSpan(1),

                        Toggle::make('is_active')
                            ->label(__('faq.fields.is_active'))
                            ->helperText(__('faq.help.is_active'))
                            ->default(true)
                            ->required()
                            ->inline(false)
                            ->columnSpan(1),

                        Toggle::make('is_featured')
                            ->label(__('faq.fields.is_featured'))
                            ->helperText(__('faq.help.is_featured'))
                            ->default(false)
                            ->required()
                            ->inline(false)
                            ->columnSpan(1),
                    ]),
            ])
            ->columns(1);
    }
}
