<?php

return [

    /*
    |--------------------------------------------------------------------------
    | System Message Keys Translations - English
    |--------------------------------------------------------------------------
    |
    | The following language lines are used for system message keys management
    | including forms, tables, actions, and validation messages.
    |
    */

    // Form Configuration
    'form' => [
        'title' => 'System Message Key Configuration',
        'description' => 'Create and manage multilingual system messages for different response codes and categories.',

        'sections' => [
            'basic_info' => [
                'title' => 'Basic Information',
                'description' => 'Configure the message key, category, and default content.',
            ],
            'translations' => [
                'title' => 'Translations',
                'description' => 'Add translations for different languages to support multilingual messaging.',
            ],
        ],

        'fields' => [
            'key' => [
                'label' => 'Message Key',
                'placeholder' => 'Enter unique message key (e.g., user.created)',
                'helper_text' => 'Unique identifier for this system message',
                'required' => 'Message key is required',
                'unique' => 'This message key already exists',
            ],
            'default_message' => [
                'label' => 'Default Message',
                'placeholder' => 'Enter default message text',
                'helper_text' => 'Default message text (usually in English)',
                'required' => 'Default message is required',
            ],
            'category' => [
                'label' => 'Category',
                'placeholder' => 'Select message category',
                'helper_text' => 'Categorize this message for organization',
                'required' => 'Category is required',
                'options' => [
                    'error' => 'Error',
                    'success' => 'Success',
                    'info' => 'Information',
                    'warning' => 'Warning',
                ],
            ],
            'status_code' => [
                'label' => 'Status Code',
                'placeholder' => 'Enter HTTP status code (100-999)',
                'helper_text' => 'HTTP status code associated with this message',
                'required' => 'Status code is required',
            ],
            'is_active' => [
                'label' => 'Active',
                'helper_text' => 'Enable or disable this message key',
            ],
            'translations' => [
                'label' => 'Message Translations',
                'add_button' => 'Add Translation',
                'remove_button' => 'Remove Translation',
                'helper_text' => 'Add translations for different languages',
            ],
            'language_code' => [
                'label' => 'Language',
                'placeholder' => 'Select language',
                'helper_text' => 'Choose the language for this translation',
                'required' => 'Language is required',
            ],
            'message' => [
                'label' => 'Translated Message',
                'placeholder' => 'Enter message in selected language',
                'helper_text' => 'Message text in the selected language',
                'required' => 'Message text is required',
            ],
        ],

        'messages' => [
            'created' => 'System message key created successfully',
            'updated' => 'System message key updated successfully',
            'deleted' => 'System message key deleted successfully',
            'translation_added' => 'Translation added successfully',
            'translation_updated' => 'Translation updated successfully',
            'translation_removed' => 'Translation removed successfully',
        ],
    ],

    // Table Configuration
    'table' => [
        'columns' => [
            'key' => 'Message Key',
            'default_message' => 'Default Message',
            'category' => 'Category',
            'status_code' => 'Status Code',
            'is_active' => 'Active',
            'language_count' => 'Languages',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ],

        'groups' => [
            'category' => 'Category',
            'status_code' => 'Status Code',
            'language' => 'Language Coverage',
        ],

        'filters' => [
            'all' => 'All',
            'category' => 'Category',
            'status_code' => 'Status Code',
            'is_active' => 'Status',
            'has_translations' => 'Has Translations',
            'language_coverage' => 'Language Coverage',
            'category_options' => [
                'error' => 'Error Messages',
                'success' => 'Success Messages',
                'info' => 'Information Messages',
                'warning' => 'Warning Messages',
            ],
            'status_options' => [
                '1' => 'Active',
                '0' => 'Inactive',
            ],
            'coverage_options' => [
                'complete' => 'Complete Coverage',
                'partial' => 'Partial Coverage',
                'none' => 'No Translations',
            ],
        ],

        'actions' => [
            'edit' => 'Edit',
            'delete' => 'Delete',
            'view' => 'View',
            'duplicate' => 'Duplicate',
            'toggle_status' => 'Toggle Status',
            'bulk_delete' => 'Delete Selected',
            'bulk_activate' => 'Activate Selected',
            'bulk_deactivate' => 'Deactivate Selected',
            'export_translations' => 'Export Translations',
            'import_translations' => 'Import Translations',
        ],

        'badges' => [
            'error' => 'Error',
            'success' => 'Success',
            'info' => 'Info',
            'warning' => 'Warning',
            'active' => 'Active',
            'inactive' => 'Inactive',
        ],

        'confirmations' => [
            'delete' => [
                'title' => 'Delete System Message Key',
                'message' => 'Are you sure you want to delete this system message key?',
                'warning' => 'This will also delete all associated translations. This action cannot be undone.',
            ],
            'bulk_delete' => [
                'title' => 'Delete Selected Message Keys',
                'message' => 'Are you sure you want to delete the selected message keys?',
                'warning' => 'This will delete all selected keys and their translations.',
            ],
            'toggle_status' => [
                'activate' => 'Are you sure you want to activate this message key?',
                'deactivate' => 'Are you sure you want to deactivate this message key?',
            ],
        ],

        'empty_state' => [
            'heading' => 'No System Message Keys',
            'description' => 'Create your first system message key to start managing multilingual system messages.',
            'create_button' => 'Create Message Key',
        ],

        'placeholders' => [
            'no_category' => 'No Category',
            'no_code' => 'No Code',
            'no_translations' => 'No Translations',
            'default_only' => 'Default Only',
        ],

        'tooltips' => [
            'copy_key' => 'Click to copy message key',
            'view_translations' => 'View all translations for this key',
            'active_message' => 'This message key is active',
            'inactive_message' => 'This message key is inactive',
            'category_indicator' => 'Message category: :category',
            'status_code_info' => 'HTTP Status Code: :code',
        ],

        'statistics' => [
            'total_keys' => 'Total Keys',
            'active_keys' => 'Active Keys',
            'translation_coverage' => 'Translation Coverage',
            'categories_count' => 'Categories',
        ],
    ],

    // Categories
    'categories' => [
        'error' => 'Error',
        'success' => 'Success',
        'info' => 'Information',
        'warning' => 'Warning',
        'validation' => 'Validation',
        'authentication' => 'Authentication',
        'authorization' => 'Authorization',
        'notification' => 'Notification',
    ],

    // Navigation
    'navigation' => [
        'label' => 'System Message',
        'group' => 'System Management',
        'description' => 'Manage system messages and translations',
        'model' => 'System Message',
        'plural-model' => 'System Messages',
    ],

    // Breadcrumbs
    'breadcrumbs' => [
        'index' => 'System Message Keys',
        'create' => 'Create Message Key',
        'edit' => 'Edit Message Key',
        'view' => 'View Message Key',
        'translations' => 'Manage Translations',
    ],

    // Status & General
    'status' => [
        'active' => 'Active',
        'inactive' => 'Inactive',
        'published' => 'Published',
        'draft' => 'Draft',
        'pending' => 'Pending Review',
    ],

    // Notifications
    'notifications' => [
        'created' => 'System message key created successfully!',
        'updated' => 'System message key updated successfully!',
        'deleted' => 'System message key deleted successfully!',
        'activated' => 'Message key activated successfully!',
        'deactivated' => 'Message key deactivated successfully!',
        'bulk_deleted' => 'Selected message keys have been deleted.',
        'bulk_activated' => 'Selected message keys have been activated.',
        'bulk_deactivated' => 'Selected message keys have been deactivated.',
        'translation_saved' => 'Translation saved successfully!',
        'translation_deleted' => 'Translation deleted successfully!',
        'export_complete' => 'Translations exported successfully!',
        'import_complete' => 'Translations imported successfully!',
        'error' => 'An error occurred. Please try again.',
        'key_not_found' => 'Message key not found.',
        'duplicate_key' => 'This message key already exists.',
    ],

    // Validation
    'validation' => [
        'key_required' => 'Message key is required.',
        'key_unique' => 'This message key already exists.',
        'key_format' => 'Message key must be in dot notation (e.g., user.created).',
        'default_message_required' => 'Default message is required.',
        'category_required' => 'Category is required.',
        'status_code_required' => 'Status code is required.',
        'status_code_range' => 'Status code must be between 100 and 999.',
        'language_required' => 'Language is required for translation.',
        'message_required' => 'Message text is required.',
        'duplicate_language' => 'Translation for this language already exists.',
        'max_translations' => 'Maximum number of translations reached.',
    ],

    // Help & Documentation
    'help' => [
        'key_format' => 'Use dot notation for message keys (e.g., user.created, auth.failed)',
        'category_usage' => 'Categories help organize messages by their purpose and context',
        'status_codes' => 'HTTP status codes help identify the appropriate response type',
        'translation_tips' => 'Provide accurate translations that maintain the original meaning',
        'activation_note' => 'Only active message keys are used in the application',
    ],

];
