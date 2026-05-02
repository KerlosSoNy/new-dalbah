<?php

namespace App\Filament\Resources\NewsSliderContents\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class NewsSliderContentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make(__('news_slider_contents.form.sections.content_details'))
                    ->description(__('news_slider_contents.form.sections.content_details_description'))
                    ->columnSpan(2)
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('title_en')
                                    ->label(__('news_slider_contents.form.fields.title_en'))
                                    ->placeholder(__('news_slider_contents.form.placeholders.title_en'))
                                    ->required()
                                    ->maxLength(60),

                                TextInput::make('title_ar')
                                    ->label(__('news_slider_contents.form.fields.title_ar'))
                                    ->placeholder(__('news_slider_contents.form.placeholders.title_ar'))
                                    ->required()
                                    ->maxLength(60),
                            ]),

                        Grid::make(2)
                            ->schema([
                                TextInput::make('order')
                                    ->label(__('news_slider_contents.form.fields.order'))
                                    ->helperText(__('news_slider_contents.form.help.order'))
                                    ->placeholder(__('news_slider_contents.form.placeholders.order'))
                                    ->numeric()
                                    ->default(0)
                                    ->minValue(0)
                                    ->step(1)
                                    ->required(),
                            ]),
                    ]),

                Section::make(__('news_slider_contents.form.sections.status_settings'))
                    ->description(__('news_slider_contents.form.sections.status_settings_description'))
                    ->columnSpan(1)
                    ->schema([
                        Toggle::make('is_active')
                            ->label(__('news_slider_contents.form.fields.is_active'))
                            ->helperText(__('news_slider_contents.form.help.is_active'))
                            ->inline(false)
                            ->default(true)
                            ->required(),
                    ]),
            ]);
    }
}
