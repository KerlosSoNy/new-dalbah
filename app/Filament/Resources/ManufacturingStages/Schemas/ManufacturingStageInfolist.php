<?php

namespace App\Filament\Resources\ManufacturingStages\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ManufacturingStageInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make([
                    // Stage Information Section
                    Section::make(__('manufacturing_stages.infolist.sections.stage_information'))
                        ->description(__('manufacturing_stages.infolist.sections.stage_information_description'))
                        ->icon('heroicon-o-cog-6-tooth')
                        ->columns(3)
                        ->schema([
                            // Main Title Grid
                            Grid::make(2)
                                ->columnSpan(3)
                                ->schema([
                                    TextEntry::make('title_en')
                                        ->label(__('manufacturing_stages.fields.title_en'))
                                        ->weight('bold')
                                        ->size('lg')
                                        ->icon('heroicon-o-language')
                                        ->color('primary')
                                        ->columnSpan(1),

                                    TextEntry::make('title_ar')
                                        ->label(__('manufacturing_stages.fields.title_ar'))
                                        ->weight('bold')
                                        ->size('lg')
                                        ->icon('heroicon-o-language')
                                        ->color('primary')
                                        ->columnSpan(1),
                                ]),

                            // Slug and Order
                            Grid::make(2)
                                ->columnSpan(3)
                                ->schema([
                                    TextEntry::make('slug')
                                        ->label(__('manufacturing_stages.infolist.fields.slug'))
                                        ->icon('heroicon-o-link')
                                        ->color('gray')
                                        ->placeholder(__('manufacturing_stages.infolist.fields.not_available'))
                                        ->columnSpan(1),

                                    TextEntry::make('order')
                                        ->label(__('manufacturing_stages.fields.order'))
                                        ->numeric()
                                        ->icon('heroicon-o-list-bullet')
                                        ->color('info')
                                        ->placeholder(__('manufacturing_stages.infolist.fields.not_available'))
                                        ->columnSpan(1),
                                ]),
                        ]),

                    // Content Section
                    Section::make(__('manufacturing_stages.infolist.sections.content'))
                        ->description(__('manufacturing_stages.infolist.sections.content_description'))
                        ->icon('heroicon-o-document-text')
                        ->collapsible()
                        ->schema([
                            Grid::make(2)
                                ->schema([
                                    TextEntry::make('description_en')
                                        ->label(__('manufacturing_stages.fields.description_en'))
                                        ->placeholder(__('manufacturing_stages.infolist.fields.not_available'))
                                        ->markdown()
                                        ->columnSpan(1),

                                    TextEntry::make('description_ar')
                                        ->label(__('manufacturing_stages.fields.description_ar'))
                                        ->placeholder(__('manufacturing_stages.infolist.fields.not_available'))
                                        ->markdown()
                                        ->columnSpan(1),
                                ]),
                        ]),

                    // Status & Settings Section
                    Section::make(__('manufacturing_stages.infolist.sections.status_settings'))
                        ->description(__('manufacturing_stages.infolist.sections.status_settings_description'))
                        ->icon('heroicon-o-shield-check')
                        ->columns(3)
                        ->schema([
                            IconEntry::make('is_active')
                                ->label(__('manufacturing_stages.fields.is_active'))
                                ->boolean()
                                ->trueIcon('heroicon-o-check-circle')
                                ->falseIcon('heroicon-o-x-circle')
                                ->trueColor('success')
                                ->falseColor('danger')
                                ->columnSpan(1),

                            TextEntry::make('order')
                                ->label(__('manufacturing_stages.fields.order'))
                                ->numeric()
                                ->icon('heroicon-o-arrows-up-down')
                                ->color('primary')
                                ->placeholder(__('manufacturing_stages.infolist.fields.not_available'))
                                ->columnSpan(1),

                            TextEntry::make('galleries_count')
                                ->label(__('manufacturing_stages.table.columns.galleries_count'))
                                ->state(fn($record) => $record->galleries()->count())
                                ->numeric()
                                ->icon('heroicon-o-photo')
                                ->color('warning')
                                ->default(0)
                                ->placeholder(__('manufacturing_stages.infolist.fields.not_available'))
                                ->columnSpan(1),
                        ]),
                ]),

                Group::make([
                    // Relationships Section
                    Section::make(__('manufacturing_stages.infolist.sections.relationships'))
                        ->description(__('manufacturing_stages.infolist.sections.relationships_description'))
                        ->icon('heroicon-o-link')
                        ->collapsible()
                        ->schema([
                            TextEntry::make('galleries_count')
                                ->label(__('manufacturing_stages.table.columns.galleries_count'))
                                ->state(fn($record) => $record->galleries()->count())
                                ->numeric()
                                ->icon('heroicon-o-folder')
                                ->color('info')
                                ->suffix(' ' . strtolower(__('manufacturing_stages.table.columns.galleries_count')))
                                ->default(0)
                                ->columnSpanFull(),
                        ]),

                    // Timestamps Section
                    Section::make(__('manufacturing_stages.infolist.sections.timestamps'))
                        ->description(__('manufacturing_stages.infolist.sections.timestamps_description'))
                        ->icon('heroicon-o-calendar-days')
                        ->collapsible()
                        ->schema([
                            Grid::make(2)
                                ->schema([
                                    TextEntry::make('created_at')
                                        ->label(__('manufacturing_stages.fields.created_at'))
                                        ->dateTime()
                                        ->icon('heroicon-o-plus-circle')
                                        ->placeholder(__('manufacturing_stages.infolist.fields.not_available'))
                                        ->color('success')
                                        ->columnSpan(1),

                                    TextEntry::make('updated_at')
                                        ->label(__('manufacturing_stages.fields.updated_at'))
                                        ->dateTime()
                                        ->icon('heroicon-o-pencil-square')
                                        ->placeholder(__('manufacturing_stages.infolist.fields.not_available'))
                                        ->color('warning')
                                        ->columnSpan(1),
                                ]),
                        ]),
                ]),
            ]);
    }
}
