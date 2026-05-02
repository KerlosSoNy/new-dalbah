<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Setting Levels Form Translations
    |--------------------------------------------------------------------------
    |
    | The following language lines are used for the setting levels form
    | components including labels, descriptions, placeholders, and sections.
    |
    */

    // Form Title and Description
    'form_title' => 'Setting Level Configuration',
    'form_description' => 'Configure and manage setting levels for your application environment.',

    // Sections
    'sections' => [
        'settings' => 'Settings Configuration',
    ],

    // Fieldsets
    'fieldsets' => [
        'company_information' => 'Company Information',
        'business_information' => 'Business Details',
        'website_header_logo' => 'Website Header Logo',
        'website_favicon' => 'Website Favicon',
        'privacy_policy' => 'Privacy Policy',
        'legal' => 'Legal Information',
        'social_media_links' => 'Social Media Links',
        'map_coordinates' => 'Map Coordinates',
    ],

    // Tabs
    'tabs' => [
        'business_info' => 'Business Information',
        'terms_and_conditions' => 'Terms & Conditions',
    ],

    // Field Labels
    'labels' => [
        'name' => 'Name',
        'level' => 'Level',
        'version' => 'Version',
        'description' => 'Description',
        'business_name_en' => 'Business Name (English)',
        'business_address_en' => 'Business Address (English)',
        'business_name_ar' => 'Business Name (Arabic)',
        'business_address_ar' => 'Business Address (Arabic)',
        'business_contact_number' => 'Business Contact Number',
        'business_contact_email' => 'Business Contact Email',
        'business_support_number' => 'Business Support Number',
        'business_support_email' => 'Business Support Email',
        'trade_licence_number' => 'Trade License Number',
        'company_copyright_text' => 'Company Copyright Text',
        'country' => 'Country',
        'currency' => 'Currency',
        'time_zone' => 'Time Zone',
        'privacy_policy' => 'Privacy Policy',
        'legal' => 'Legal Terms',
        'facebook_url' => 'Facebook URL',
        'twitter_url' => 'Twitter URL',
        'instagram_url' => 'Instagram URL',
        'linkedin_url' => 'LinkedIn URL',
        'youtube_url' => 'YouTube URL',
        'tiktok_url' => 'TikTok URL',
        'latitude' => 'Latitude',
        'longitude' => 'Longitude',
    ],

    // Placeholders
    'placeholders' => [
        'name' => 'Enter setting level name',
        'level' => 'Select a level',
        'version' => 'Enter version number (e.g., 1.0)',
        'description' => 'Brief description of this setting level',
        'business_name_en' => 'Enter your business name (English)',
        'business_address_en' => 'Enter complete business address (English)',
        'business_name_ar' => 'Enter your business name (Arabic)',
        'business_address_ar' => 'Enter complete business address (Arabic)',
        'business_contact_number' => 'Enter business contact number',
        'business_contact_email' => 'Enter business contact email',
        'business_support_number' => 'Enter support contact number',
        'business_support_email' => 'Enter support email address',
        'trade_licence_number' => 'Enter trade license number',
        'company_copyright' => 'Enter copyright text (e.g., © 2025 Company Name)',
        'country' => 'Select your country',
        'currency' => 'Currency will be auto-selected',
        'time_zone' => 'Select your time zone',
        'facebook_url' => 'Enter Facebook URL',
        'twitter_url' => 'Enter Twitter URL',
        'instagram_url' => 'Enter Instagram URL',
        'linkedin_url' => 'Enter LinkedIn URL',
        'youtube_url' => 'Enter YouTube URL',
        'tiktok_url' => 'Enter TikTok URL',
        'latitude' => 'Enter Latitude',
        'longitude' => 'Enter Longitude',
    ],

    // Helper Texts
    'helpers' => [
        'logo_upload' => 'File Format - jpg, png, jpeg. Image Size - Maximum Size 2 MB.',
        'favicon_upload' => 'File Format - jpg, png, jpeg. Image Size - Maximum Size 2 MB.',
        'version_unique' => 'Version must be unique for the selected level.',
        'currency_auto' => 'Currency is automatically set based on selected country.',
    ],

    // Validation Messages
    'validation' => [
        'name_required' => 'Setting level name is required.',
        'level_required' => 'Please select a level.',
        'version_required' => 'Version number is required.',
        'version_numeric' => 'Version must be a number.',
        'version_unique' => 'This version already exists for the selected level.',
        'description_required' => 'Description is required.',
        'description_max' => 'Description cannot exceed 100 characters.',
        'business_name_required' => 'Business name is required.',
        'business_address_required' => 'Business address is required.',
        'contact_number_required' => 'Contact number is required.',
        'contact_email_required' => 'Contact email is required.',
        'contact_email_valid' => 'Please enter a valid email address.',
        'support_number_required' => 'Support number is required.',
        'support_email_required' => 'Support email is required.',
        'trade_licence_required' => 'Trade license number is required.',
        'copyright_text_required' => 'Copyright text is required.',
        'logo_required' => 'Website header logo is required.',
        'favicon_required' => 'Website favicon is required.',
        'privacy_policy_required' => 'Privacy policy content is required.',
        'legal_required' => 'Legal terms content is required.',
    ],

    // Status Messages
    'messages' => [
        'created_successfully' => 'Setting level created successfully.',
        'updated_successfully' => 'Setting level updated successfully.',
        'deleted_successfully' => 'Setting level deleted successfully.',
        'country_currency_updated' => 'Currency updated based on selected country.',
    ],

    // Table Configuration
    'table' => [
        'columns' => [
            'name' => 'Name',
            'description' => 'Description',
            'level' => 'Level',
            'version' => 'Version',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'deleted_at' => 'Deleted At',
        ],
        'filters' => [
            'trashed' => 'Trashed Records',
            'all' => 'All Records',
            'only_trashed' => 'Only Trashed',
            'without_trashed' => 'Without Trashed',
        ],
        'actions' => [
            'edit' => 'Edit',
            'delete' => 'Delete',
            'restore' => 'Restore',
            'force_delete' => 'Force Delete',
            'bulk_delete' => 'Delete Selected',
            'bulk_restore' => 'Restore Selected',
            'bulk_force_delete' => 'Force Delete Selected',
        ],
        'empty_state' => [
            'heading' => 'No Setting Levels',
            'description' => 'Create your first setting level to get started.',
            'create_button' => 'Create Setting Level',
        ],
        'search_placeholder' => 'Search setting levels...',
        'pagination' => [
            'previous' => 'Previous',
            'next' => 'Next',
            'showing' => 'Showing',
            'to' => 'to',
            'of' => 'of',
            'results' => 'results',
        ],
    ],

    // General Terms
    'general' => [
        'required_field' => 'Required field',
        'optional_field' => 'Optional field',
        'select_option' => 'Select an option',
        'no_options_available' => 'No options available',
        'loading' => 'Loading...',
        'save' => 'Save',
        'cancel' => 'Cancel',
        'edit' => 'Edit',
        'delete' => 'Delete',
        'create_new' => 'Create New Setting Level',
        'confirm_delete' => 'Are you sure you want to delete this setting level?',
        'confirm_force_delete' => 'Are you sure you want to permanently delete this setting level?',
        'confirm_restore' => 'Are you sure you want to restore this setting level?',
        'bulk_actions' => 'Bulk Actions',
        'select_all' => 'Select All',
        'deselect_all' => 'Deselect All',
    ],

    // Navigation
    'navigation' => [
        'label' => 'Settings',
        'group' => 'Settings',
        'model' => 'Setting Level',
        'plural-model' => 'Setting Levels',
    ],

];
