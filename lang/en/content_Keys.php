<?php

return [
    'fields' => [
        'id' => 'ID',
        'key_en' => 'English Key',
        'key_ar' => 'Arabic Key',
        'is_active' => 'Active',
        'status' => 'Status',
        'display_order' => 'Display Order',
        'category' => 'Category',
        'usage_count' => 'Usage Count',
        'created_by' => 'Created By',
        'created_at' => 'Created At',
        'updated_at' => 'Updated At',
    ],

    'actions' => [
        'view' => 'View',
        'edit' => 'Edit',
        'delete' => 'Delete',
        'duplicate' => 'Duplicate',
        'activate' => 'Activate',
        'deactivate' => 'Deactivate',
        'export' => 'Export',
        'import' => 'Import',
        'confirm' => 'Confirm',
        'confirm_toggle' => 'Toggle Status',
        'confirm_toggle_description' => 'Are you sure you want to change the status of this content key?',
        'confirm_delete' => 'Delete Content Key',
        'confirm_delete_description' => 'Are you sure you want to delete this content key? This action cannot be undone.',
    ],

    'bulk_actions' => [
        'activate' => 'Activate Selected',
        'deactivate' => 'Deactivate Selected',
        'update_category' => 'Update Category',
        'delete' => 'Delete Selected',
        'confirm_activate' => 'Activate Content Keys',
        'confirm_activate_description' => 'Are you sure you want to activate the selected content keys?',
        'confirm_deactivate' => 'Deactivate Content Keys',
        'confirm_deactivate_description' => 'Are you sure you want to deactivate the selected content keys?',
        'confirm_delete' => 'Delete Content Keys',
        'confirm_delete_description' => 'Are you sure you want to delete the selected content keys? This action cannot be undone.',
    ],

    'filters' => [
        'status' => 'Status',
        'active_only' => 'Active Only',
        'inactive_only' => 'Inactive Only',
        'category' => 'Category',
        'recently_updated' => 'Recently Updated (Last 7 Days)',
        'display_order_range' => 'Display Order Range',
        'from' => 'From',
        'to' => 'To',
    ],

    'categories' => [
        'general' => 'General',
        'navigation' => 'Navigation',
        'forms' => 'Forms',
        'messages' => 'Messages',
        'buttons' => 'Buttons',
        'labels' => 'Labels',
    ],

    'messages' => [
        'copied' => 'Content key copied to clipboard!',
        'exported' => 'Content keys exported successfully!',
        'imported' => 'Content keys imported successfully!',
        'activated' => 'Content key activated successfully!',
        'deactivated' => 'Content key deactivated successfully!',
        'deleted' => 'Content key deleted successfully!',
        'bulk_activated' => 'Selected content keys activated successfully!',
        'bulk_deactivated' => 'Selected content keys deactivated successfully!',
        'bulk_deleted' => 'Selected content keys deleted successfully!',
        'category_updated' => 'Category updated successfully!',
    ],

    'empty_state' => [
        'heading' => 'No Content Keys Found',
        'description' => 'Start by creating your first content key to manage your application\'s translatable content.',
    ],

    'search_placeholder' => 'Search content keys...',

    'statuses' => [
        'active' => 'Active',
        'inactive' => 'Inactive',
    ],

    'form' => [
        'sections' => [
            'content_information' => 'Content Information',
            'content_information_description' => 'Define the content keys for both English and Arabic languages.',
            'configuration' => 'Configuration',
            'configuration_description' => 'Configure the display settings and status for this content key.',
        ],

        'fields' => [
            'title' => 'Title',
            'key_en' => 'English Key',
            'key_ar' => 'Arabic Key',
            'is_active' => 'Active Status',
            'display_order' => 'Display Order',
        ],

        'helpers' => [
            'key_en' => 'Enter the English version of the content key.',
            'key_ar' => 'Enter the Arabic version of the content key.',
            'is_active' => 'Toggle to activate or deactivate this content key.',
            'display_order' => 'Set the display order for this content key (0 = highest priority).',
        ],

        'placeholders' => [
            'key_en' => 'e.g., ',
            'key_ar' => 'e.g., ',
            'display_order' => 'e.g., 1',
        ],
    ],
];
