<?php

namespace App\Filament\Resources\Testimonials\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TestimonialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Group::make()
                    ->columnSpan(2)
                    ->schema([
                        Section::make(__('testimonials.form.sections.testimonial_details'))
                            ->description(__('testimonials.form.sections.testimonial_details_description'))
                            ->columns(1)
                            ->schema([
                                Grid::make(2)
                                    ->schema([
                                        Select::make('service_id')
                                            ->label(__('testimonials.form.fields.service'))
                                            ->relationship('service', function () {
                                                return config('app.locale') == 'en' ? 'title_en' : 'title_ar';
                                            }, modifyQueryUsing: function ($query) {
                                                return $query->where('active', true);
                                            })
                                            ->searchable()
                                            ->preload()
                                            ->nullable(),
                                        TextInput::make('job_title')
                                            ->label(__('testimonials.form.fields.job_title'))
                                            ->placeholder(__('testimonials.form.placeholders.job_title'))
                                            ->maxLength(100)
                                            ->required(),
                                        TextInput::make('position')
                                            ->label(__('testimonials.form.fields.position'))
                                            ->placeholder(__('testimonials.form.placeholders.position'))
                                            ->numeric()
                                            ->required()
                                            ->minValue(1),
                                        Select::make('rating')
                                            ->label(__('testimonials.form.fields.rating'))
                                            ->placeholder(__('testimonials.form.placeholders.rating'))
                                            ->options(range(1, 5))
                                            ->searchable()
                                            ->preload()
                                            ->required(),
                                    ]),
                            ]),

                        Section::make(__('testimonials.form.sections.testimonial_content'))
                            ->description(__('testimonials.form.sections.testimonial_content_description'))
                            ->columns(1)
                            ->schema([
                                Grid::make(2)
                                    ->schema([
                                        TextInput::make('name_en')
                                            ->label(__('testimonials.form.fields.name_en'))
                                            ->placeholder(__('testimonials.form.placeholders.name_en'))
                                            ->required()
                                            ->maxLength(150)
                                            ->columnSpan(1),
                                        TextInput::make('name_ar')
                                            ->label(__('testimonials.form.fields.name_ar'))
                                            ->placeholder(__('testimonials.form.placeholders.name_ar'))
                                            ->required()
                                            ->maxLength(150)
                                            ->columnSpan(1),
                                        Textarea::make('content_en')
                                            ->label(__('testimonials.form.fields.content_en'))
                                            ->placeholder(__('testimonials.form.placeholders.content_en'))
                                            ->required()
                                            ->rows(4)
                                            ->maxLength(400),
                                        Textarea::make('content_ar')
                                            ->label(__('testimonials.form.fields.content_ar'))
                                            ->placeholder(__('testimonials.form.placeholders.content_ar'))
                                            ->required()
                                            ->rows(4)
                                            ->maxLength(400),
                                    ]),
                            ]),
                    ]),
                Group::make()
                    ->columnSpan(1)
                    ->schema([
                        Section::make(__('testimonials.form.sections.image_status'))
                            ->description(__('testimonials.form.sections.image_status_description'))
                            ->columns(1)
                            ->schema([
                                Toggle::make('active')
                                    ->label(__('testimonials.form.fields.active'))
                                    ->required(),
                                SpatieMediaLibraryFileUpload::make('image')
                                    ->label(__('testimonials.form.fields.image'))
                                    ->collection('testimonial-images')
                                    ->imageEditor()
                                    ->image()
                                    ->acceptedFileTypes(['image/*'])
                                    ->maxSize(2048)
                                    ->required()
                                    ->imageEditorAspectRatios([
                                        '16:9',
                                        '4:3',
                                        '1:1',
                                    ]),
                            ]),
                    ]),
            ]);
    }
}
