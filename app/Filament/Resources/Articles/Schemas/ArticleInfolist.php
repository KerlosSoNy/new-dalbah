<?php

namespace App\Filament\Resources\Articles\Schemas;

use Filament\Actions\Action;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ArticleInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make([
                    // Header Section with Image and Basic Info
                    Section::make(__('articles.infolist.sections.article_information'))
                        ->description(__('articles.infolist.sections.article_information_description'))
                        ->icon('heroicon-o-document-text')
                        ->columns(3)
                        ->schema([
                            // Main Image
                            ImageEntry::make('main_image')
                                ->label(__('articles.fields.main_image'))
                                ->circular()
                                ->size(120)
                                ->columnSpan(1),

                            // Basic Info Grid
                            Grid::make(2)
                                ->columnSpan(2)
                                ->schema([
                                    TextEntry::make('title_en')
                                        ->label(__('articles.fields.title_en'))
                                        ->weight('bold')
                                        ->size('lg'),
                                    TextEntry::make('title_ar')
                                        ->label(__('articles.fields.title_ar'))
                                        ->weight('bold')
                                        ->size('lg'),
                                    TextEntry::make('author_en')
                                        ->label(__('articles.fields.author_en'))
                                        ->icon('heroicon-o-user'),
                                    TextEntry::make('author_ar')
                                        ->label(__('articles.fields.author_ar'))
                                        ->icon('heroicon-o-user'),
                                    TextEntry::make('slug')
                                        ->label(__('articles.fields.slug'))
                                        ->icon('heroicon-o-link')
                                        ->color('gray'),
                                    TextEntry::make('category.name_en')
                                        ->label(__('articles.fields.category_id'))
                                        ->icon('heroicon-o-tag')
                                        ->color('primary'),
                                ]),
                        ]),
                    // Publishing & Status Section
                    Section::make(__('articles.infolist.sections.publishing_status'))
                        ->description(__('articles.infolist.sections.publishing_status_description'))
                        ->icon('heroicon-o-cog-6-tooth')
                        ->columns(3)
                        ->schema([
                            IconEntry::make('is_active')
                                ->label(__('articles.fields.is_active'))
                                ->boolean()
                                ->trueIcon('heroicon-o-check-circle')
                                ->falseIcon('heroicon-o-x-circle')
                                ->trueColor('success')
                                ->falseColor('danger'),
                            IconEntry::make('is_featured')
                                ->label(__('articles.fields.is_featured'))
                                ->boolean()
                                ->trueIcon('heroicon-o-star')
                                ->falseIcon('heroicon-o-star')
                                ->trueColor('warning')
                                ->falseColor('gray'),
                            IconEntry::make('is_popular')
                                ->label(__('articles.fields.is_popular'))
                                ->boolean()
                                ->trueIcon('heroicon-o-fire')
                                ->falseIcon('heroicon-o-fire')
                                ->trueColor('danger')
                                ->falseColor('gray'),

                            TextEntry::make('published_at')
                                ->label(__('articles.fields.published_at'))
                                ->dateTime()
                                ->icon('heroicon-o-calendar')
                                ->color('success'),
                            TextEntry::make('reading_time')
                                ->label(__('articles.fields.reading_time'))
                                ->suffix(' ' . __('articles.fields.minutes'))
                                ->icon('heroicon-o-clock')
                                ->color('info'),
                            TextEntry::make('views')
                                ->label(__('articles.fields.views'))
                                ->numeric()
                                ->icon('heroicon-o-eye')
                                ->color('primary'),
                        ]),
                ]),
                Group::make([
                    // Content Section
                    Section::make(__('articles.infolist.sections.content'))
                        ->description(__('articles.infolist.sections.content_description'))
                        ->icon('heroicon-o-document')
                        ->collapsible()
                        ->schema([
                            TextEntry::make('short_description_en')
                                ->label(__('articles.fields.short_description_en'))
                                ->markdown()
                                ->columnSpanFull(),
                            TextEntry::make('short_description_ar')
                                ->label(__('articles.fields.short_description_ar'))
                                ->markdown()
                                ->columnSpanFull(),
                        ]),

                    // Analytics & Performance Section
                    Section::make(__('articles.infolist.sections.analytics_performance'))
                        ->description(__('articles.infolist.sections.analytics_performance_description'))
                        ->icon('heroicon-o-chart-bar')
                        ->collapsible()
                        ->schema([
                            Grid::make(2)
                                ->schema([
                                    TextEntry::make('views')
                                        ->label(__('articles.fields.views'))
                                        ->numeric()
                                        ->icon('heroicon-o-eye')
                                        ->color('primary'),
                                    TextEntry::make('reading_time')
                                        ->label(__('articles.fields.avg_reading_time'))
                                        ->suffix(' ' . __('articles.fields.minutes'))
                                        ->icon('heroicon-o-clock')
                                        ->color('info'),
                                ]),
                        ]),

                    // Timestamps Section
                    Section::make(__('articles.infolist.sections.timestamps'))
                        ->description(__('articles.infolist.sections.timestamps_description'))
                        ->icon('heroicon-o-calendar-days')
                        ->collapsible()
                        ->schema([
                            Grid::make(2)
                                ->schema([
                                    TextEntry::make('created_at')
                                        ->label(__('articles.fields.created_at'))
                                        ->dateTime()
                                        ->icon('heroicon-o-plus-circle')
                                        ->placeholder(__('articles.fields.not_available'))
                                        ->color('success'),
                                    TextEntry::make('updated_at')
                                        ->label(__('articles.fields.updated_at'))
                                        ->dateTime()
                                        ->icon('heroicon-o-pencil-square')
                                        ->placeholder(__('articles.fields.not_available'))
                                        ->color('warning'),
                                ]),
                        ]),
                ]),
            ]);
    }
}
