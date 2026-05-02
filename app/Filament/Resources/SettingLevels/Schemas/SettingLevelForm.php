<?php

namespace App\Filament\Resources\SettingLevels\Schemas;

use App\Enums\SettingLevelEnum;
use App\Models\Country;
use App\Models\Currency;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;

class SettingLevelForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('setting_levels.form_title'))
                    ->description(__('setting_levels.form_description'))
                    ->columnSpanFull()
                    ->schema([
                        Fieldset::make()
                            ->columns(4)
                            ->schema([
                                TextInput::make('name')
                                    ->label(__('setting_levels.labels.name'))
                                    ->placeholder(__('setting_levels.placeholders.name'))
                                    ->required()
                                    ->maxLength(255),
                                Select::make('level')
                                    ->label(__('setting_levels.labels.level'))
                                    ->placeholder(__('setting_levels.placeholders.level'))
                                    ->native(false)
                                    ->preload()
                                    ->disabledOn('edit')
                                    ->options(SettingLevelEnum::class)
                                    ->disableOptionWhen(fn(string $value): bool => $value === 'development')
                                    ->required(),
                                TextInput::make('version')
                                    ->label(__('setting_levels.labels.version'))
                                    ->placeholder(__('setting_levels.placeholders.version'))
                                    ->unique('setting_levels', 'version', ignoreRecord: true, modifyRuleUsing: function ($rule, Get $get) {
                                        return $rule->where('level', $get('level'));
                                    })
                                    ->numeric()
                                    ->disabledOn('edit')
                                    ->required()
                                    ->helperText(__('setting_levels.helpers.version_unique')),
                                TextInput::make('description')
                                    ->label(__('setting_levels.labels.description'))
                                    ->placeholder(__('setting_levels.placeholders.description'))
                                    ->required()
                                    ->maxLength(100),
                            ]),
                    ]),
                Section::make(__('setting_levels.sections.settings'))
                    ->columnSpanFull()
                    ->schema([
                        Tabs::make('Tabs')
                            ->activeTab(1)
                            ->tabs([
                                Tab::make(__('setting_levels.tabs.business_info'))
                                    ->schema([
                                        Fieldset::make(__('setting_levels.fieldsets.company_information'))
                                            ->columns(3)
                                            ->schema([
                                                TextInput::make('business_name_en')
                                                    ->label(__('setting_levels.labels.business_name_en'))
                                                    ->placeholder(__('setting_levels.placeholders.business_name_en'))
                                                    ->string()
                                                    ->required(),
                                                TextInput::make('business_address_en')
                                                    ->label(__('setting_levels.labels.business_address_en'))
                                                    ->columnSpan(1)
                                                    ->placeholder(__('setting_levels.placeholders.business_address_en'))
                                                    ->string()
                                                    ->required(),
                                                TextInput::make('work_field_en')
                                                    ->label(__('setting_levels.labels.work_field_en'))
                                                    ->placeholder(__('setting_levels.placeholders.work_field_en'))
                                                    ->string()
                                                    ->required(),
                                                TextInput::make('business_name_ar')
                                                    ->label(__('setting_levels.labels.business_name_ar'))
                                                    ->placeholder(__('setting_levels.placeholders.business_name_ar'))
                                                    ->string()
                                                    ->required(),
                                                TextInput::make('business_address_ar')
                                                    ->label(__('setting_levels.labels.business_address_ar'))
                                                    ->columnSpan(1)
                                                    ->placeholder(__('setting_levels.placeholders.business_address_ar'))
                                                    ->string()
                                                    ->required(),
                                                TextInput::make('work_field_ar')
                                                    ->label(__('setting_levels.labels.work_field_ar'))
                                                    ->placeholder(__('setting_levels.placeholders.work_field_ar'))
                                                    ->string()
                                                    ->required(),
                                                TextInput::make('business_contact_number')
                                                    ->label(__('setting_levels.labels.business_contact_number'))
                                                    ->placeholder(__('setting_levels.placeholders.business_contact_number'))
                                                    ->string()
                                                    ->required(),
                                                TextInput::make('business_contact_email')
                                                    ->label(__('setting_levels.labels.business_contact_email'))
                                                    ->placeholder(__('setting_levels.placeholders.business_contact_email'))
                                                    ->string()
                                                    ->email()
                                                    ->required(),
                                                TextInput::make('business_support_number')
                                                    ->label(__('setting_levels.labels.business_support_number'))
                                                    ->placeholder(__('setting_levels.placeholders.business_support_number'))
                                                    ->required(),
                                                TextInput::make('business_support_email')
                                                    ->label(__('setting_levels.labels.business_support_email'))
                                                    ->placeholder(__('setting_levels.placeholders.business_support_email'))
                                                    ->email()
                                                    ->required(),
                                                TextInput::make('trade_licence_number')
                                                    ->label(__('setting_levels.labels.trade_licence_number'))
                                                    ->placeholder(__('setting_levels.placeholders.trade_licence_number'))
                                                    ->required(),
                                                TextInput::make('company_copyright_text')
                                                    ->label(__('setting_levels.labels.company_copyright_text'))
                                                    ->placeholder(__('setting_levels.placeholders.company_copyright'))
                                                    ->string()
                                                    ->required(),
                                            ]),
                                        // Social Media Links
                                        Fieldset::make(__('setting_levels.fieldsets.social_media_links'))
                                            ->columns(3)
                                            ->schema([
                                                TextInput::make('facebook_url')
                                                    ->label(__('setting_levels.labels.facebook_url'))
                                                    ->placeholder(__('setting_levels.placeholders.facebook_url'))
                                                    ->string()
                                                    ->url(),
                                                TextInput::make('twitter_url')
                                                    ->label(__('setting_levels.labels.twitter_url'))
                                                    ->placeholder(__('setting_levels.placeholders.twitter_url'))
                                                    ->string()
                                                    ->url(),
                                                TextInput::make('instagram_url')
                                                    ->label(__('setting_levels.labels.instagram_url'))
                                                    ->placeholder(__('setting_levels.placeholders.instagram_url'))
                                                    ->string()
                                                    ->url(),
                                                TextInput::make('linkedin_url')
                                                    ->label(__('setting_levels.labels.linkedin_url'))
                                                    ->placeholder(__('setting_levels.placeholders.linkedin_url'))
                                                    ->string()
                                                    ->url(),
                                                TextInput::make('youtube_url')
                                                    ->label(__('setting_levels.labels.youtube_url'))
                                                    ->placeholder(__('setting_levels.placeholders.youtube_url'))
                                                    ->string()
                                                    ->url(),
                                                TextInput::make('tiktok_url')
                                                    ->label(__('setting_levels.labels.tiktok_url'))
                                                    ->placeholder(__('setting_levels.placeholders.tiktok_url'))
                                                    ->string()
                                                    ->url(),
                                            ]),
                                        Fieldset::make(__('setting_levels.fieldsets.map_coordinates'))
                                            ->columns(2)
                                            ->schema([
                                                TextInput::make('latitude')
                                                    ->label(__('setting_levels.labels.latitude'))
                                                    ->placeholder(__('setting_levels.placeholders.latitude'))
                                                    ->numeric()
                                                    ->required(),
                                                TextInput::make('longitude')
                                                    ->label(__('setting_levels.labels.longitude'))
                                                    ->placeholder(__('setting_levels.placeholders.longitude'))
                                                    ->numeric()
                                                    ->required(),
                                            ]),
                                        Grid::make()
                                            ->columns(2)
                                            ->schema([
                                                Fieldset::make(__('setting_levels.fieldsets.website_header_logo'))
                                                    ->schema([
                                                        SpatieMediaLibraryFileUpload::make('website_header_logo')
                                                            ->image()
                                                            ->columnSpanFull()
                                                            ->hiddenLabel()
                                                            ->directory('settings')
                                                            ->collection('website-header-logo')
                                                            ->imageEditor()
                                                            // ->required()
                                                            ->maxSize(2048)
                                                            ->multiple()
                                                            ->maxFiles(1)
                                                            ->helperText(__('setting_levels.helpers.logo_upload')),
                                                    ]),
                                                Fieldset::make(__('setting_levels.fieldsets.website_favicon'))
                                                    ->schema([
                                                        SpatieMediaLibraryFileUpload::make('website_favicon')
                                                            ->image()
                                                            ->columnSpanFull()
                                                            ->hiddenLabel()
                                                            ->directory('settings')
                                                            ->collection('website-fav-icon')
                                                            ->imageEditor()
                                                            // ->required()
                                                            ->multiple()
                                                            ->maxFiles(1)
                                                            ->maxSize(2048)
                                                            ->helperText(__('setting_levels.helpers.favicon_upload')),
                                                    ]),
                                            ]),
                                    ]),
                                Tab::make(__('setting_levels.tabs.terms_and_conditions'))
                                    ->schema([
                                        Fieldset::make(__('setting_levels.fieldsets.privacy_policy'))
                                            ->columns(1)
                                            ->schema([
                                                RichEditor::make('privacy_policy')
                                                    ->label(__('setting_levels.labels.privacy_policy'))
                                                    ->required()
                                                    ->toolbarButtons([
                                                        ['bold', 'italic', 'underline', 'strike', 'subscript', 'superscript', 'link'],
                                                        ['h2', 'h3'],
                                                        ['blockquote', 'bulletList', 'orderedList'],
                                                        ['undo', 'redo'],
                                                    ]),
                                            ]),
                                        Fieldset::make(__('setting_levels.fieldsets.legal'))
                                            ->columns(1)
                                            ->schema([
                                                RichEditor::make('legal')
                                                    ->label(__('setting_levels.labels.legal'))
                                                    ->required()
                                                    ->toolbarButtons([
                                                        ['bold', 'italic', 'underline', 'strike', 'subscript', 'superscript', 'link'],
                                                        ['h2', 'h3'],
                                                        ['blockquote', 'bulletList', 'orderedList'],
                                                        ['undo', 'redo'],
                                                    ]),
                                            ]),
                                    ]),
                            ]),
                    ]),
            ]);
    }
}
