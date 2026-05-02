<?php

namespace App\Filament\Resources\TeamMembers\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TeamMemberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Grid::make(2)
                    ->columnSpan(2)
                    ->schema([
                        Section::make(__('team_members.form.sections.personal_information'))
                            ->description(__('team_members.form.sections.personal_information_description'))
                            ->icon('heroicon-o-user')
                            ->columnSpan(2)
                            ->schema([
                                Grid::make(2)
                                    ->schema([
                                        TextInput::make('name_ar')
                                            ->label(__('team_members.form.fields.name_ar'))
                                            ->required()
                                            ->maxLength(255)
                                            ->placeholder(__('team_members.form.placeholders.name_ar'))
                                            ->columnSpan(1),

                                        TextInput::make('name_en')
                                            ->label(__('team_members.form.fields.name_en'))
                                            ->required()
                                            ->maxLength(255)
                                            ->placeholder(__('team_members.form.placeholders.name_en'))
                                            ->columnSpan(1),
                                    ]),

                                Grid::make(3)
                                    ->schema([
                                        TextInput::make('email')
                                            ->label(__('team_members.form.fields.email'))
                                            ->email()
                                            ->maxLength(255)
                                            ->placeholder(__('team_members.form.placeholders.email'))
                                            ->columnSpan(1),

                                        TextInput::make('phone')
                                            ->label(__('team_members.form.fields.phone'))
                                            ->tel()
                                            ->maxLength(25)
                                            ->placeholder(__('team_members.form.placeholders.phone'))
                                            ->columnSpan(1),

                                        TextInput::make('position')
                                            ->label(__('team_members.form.fields.position'))
                                            ->required()
                                            ->maxLength(100)
                                            ->placeholder(__('team_members.form.placeholders.position'))
                                            ->columnSpan(1),
                                    ]),
                            ])
                            ->collapsible()
                            ->collapsed(false),

                        Section::make(__('team_members.form.sections.contact_information'))
                            ->description(__('team_members.form.sections.contact_information_description'))
                            ->icon('heroicon-o-link')
                            ->columnSpan(2)
                            ->columns(3)
                            ->schema([
                                TextInput::make('linkedin_url')
                                    ->label(__('team_members.form.fields.linkedin_url'))
                                    ->url()
                                    ->maxLength(255)
                                    ->placeholder('https://linkedin.com/in/username')
                                    ->columnSpan(1),

                                TextInput::make('twitter_url')
                                    ->label(__('team_members.form.fields.twitter_url'))
                                    ->url()
                                    ->maxLength(255)
                                    ->placeholder('https://twitter.com/username')
                                    ->columnSpan(1),

                                TextInput::make('website_url')
                                    ->label(__('team_members.form.fields.website_url'))
                                    ->url()
                                    ->maxLength(255)
                                    ->placeholder('https://personal-website.com'),
                            ])
                            ->collapsible()
                            ->collapsed(fn($action) => $action === 'edit'),
                    ]),

                Grid::make(1)
                    ->columnSpan(1)
                    ->schema([
                        Section::make(__('team_members.form.sections.professional_information'))
                            ->description(__('team_members.form.sections.professional_information_description'))
                            ->icon('heroicon-o-briefcase')
                            ->schema([
                                Grid::make(2)
                                    ->schema([
                                        TextInput::make('department')
                                            ->label(__('team_members.form.fields.department'))
                                            ->maxLength(100)
                                            ->placeholder(__('team_members.form.placeholders.department'))
                                            ->columnSpan(1),

                                        Select::make('experience_level')
                                            ->label(__('team_members.form.fields.experience_level'))
                                            ->options([
                                                'entry' => 'Entry Level (0-2 years)',
                                                'mid' => 'Mid Level (3-5 years)',
                                                'senior' => 'Senior Level (6-10 years)',
                                                'lead' => 'Lead/Principal (10+ years)',
                                            ])
                                            ->placeholder(__('team_members.form.placeholders.experience_level'))
                                            ->columnSpan(1),
                                    ]),

                                Textarea::make('bio')
                                    ->label(__('team_members.form.fields.bio'))
                                    ->rows(4)
                                    ->maxLength(500)
                                    ->placeholder(__('team_members.form.placeholders.bio'))
                                    ->columnSpanFull(),

                                Textarea::make('skills')
                                    ->label(__('team_members.form.fields.skills'))
                                    ->rows(3)
                                    ->maxLength(300)
                                    ->placeholder(__('team_members.form.placeholders.skills'))
                                    ->columnSpanFull(),
                            ])
                            ->collapsible()
                            ->collapsed(false),



                        Section::make(__('team_members.form.sections.profile_information'))
                            ->description(__('team_members.form.sections.profile_information_description'))
                            ->icon('heroicon-o-photo')
                            ->schema([
                                SpatieMediaLibraryFileUpload::make('profile_image')
                                    ->label(__('team_members.form.fields.profile_image'))
                                    ->collection('team_members')
                                    ->image()
                                    ->imageEditor()
                                    ->imageEditorAspectRatios([
                                        '1:1',
                                        '16:9',
                                        '4:3',
                                    ])
                                    ->imageEditor()
                                    ->maxSize(2048)
                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                    ->directory('team-members')
                                    ->visibility('public')
                                    ->columnSpanFull(),

                                Grid::make(2)
                                    ->schema([
                                        Toggle::make('is_active')
                                            ->label(__('team_members.form.fields.is_active'))
                                            ->default(true)
                                            ->helperText(__('team_members.form.help.is_active'))
                                            ->columnSpan(1),

                                        Toggle::make('is_featured')
                                            ->label(__('team_members.form.fields.is_featured'))
                                            ->default(false)
                                            ->helperText(__('team_members.form.help.is_featured'))
                                            ->columnSpan(1),
                                    ]),
                            ])
                            ->collapsible()
                            ->collapsed(fn($action) => $action === 'edit'),
                    ]),
            ]);
    }
}
