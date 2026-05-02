<?php

return [
    'fields' => [
        'id' => 'ID',
        'content_key' => 'Content Key',
        'language' => 'Language',
        'is_active' => 'Active',
        'status' => 'Status',
        'details_count' => 'Details Count',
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
        'confirm_toggle_description' => 'Are you sure you want to change the status of this content?',
        'confirm_delete' => 'Delete Content',
        'confirm_delete_description' => 'Are you sure you want to delete this content? This action cannot be undone.',
    ],

    'bulk_actions' => [
        'activate' => 'Activate Selected',
        'deactivate' => 'Deactivate Selected',
        'delete' => 'Delete Selected',
        'confirm_activate' => 'Activate Contents',
        'confirm_activate_description' => 'Are you sure you want to activate the selected contents?',
        'confirm_deactivate' => 'Deactivate Contents',
        'confirm_deactivate_description' => 'Are you sure you want to deactivate the selected contents?',
        'confirm_delete' => 'Delete Contents',
        'confirm_delete_description' => 'Are you sure you want to delete the selected contents? This action cannot be undone.',
    ],

    'filters' => [
        'status' => 'Status',
        'active_only' => 'Active Only',
        'inactive_only' => 'Inactive Only',
        'language' => 'Language',
        'content_key' => 'Content Key',
        'recently_updated' => 'Recently Updated (Last 7 Days)',
        'has_details' => 'Has Details',
    ],

    'messages' => [
        'copied' => 'Content key copied to clipboard!',
        'exported' => 'Contents exported successfully!',
        'imported' => 'Contents imported successfully!',
        'activated' => 'Content activated successfully!',
        'deactivated' => 'Content deactivated successfully!',
        'deleted' => 'Content deleted successfully!',
        'bulk_activated' => 'Selected contents activated successfully!',
        'bulk_deactivated' => 'Selected contents deactivated successfully!',
        'bulk_deleted' => 'Selected contents deleted successfully!',
    ],

    'empty_state' => [
        'heading' => 'No Contents Found',
        'description' => 'Start by creating your first content entry to manage your application\'s multilingual content.',
    ],

    'search_placeholder' => 'Search contents...',

    'statuses' => [
        'active' => 'Active',
        'inactive' => 'Inactive',
    ],

    'form' => [
        'sections' => [
            'system_contents' => 'System Content Configuration',
            'system_contents_description' => 'Configure the basic content settings including content key and language.',
            'page_contents' => 'Page Content Details',
            'page_contents_description' => 'Manage the detailed content information and structure.',
        ],

        'fieldsets' => [
            'basic_information' => 'Basic Information',
        ],

        'fields' => [
            'content_key' => 'Content Key',
            'language' => 'Language',
            'is_active' => 'Active Status',
            'details' => 'Content Details',
            'title' => 'Title',
        ],

        'helpers' => [
            'content_key' => 'Select the content key this content belongs to.',
            'language' => 'Choose the language for this content.',
            'is_active' => 'Toggle to activate or deactivate this content.',
            'title' => 'Enter the title for this content detail.',
            'detail_is_active' => 'Toggle to activate or deactivate this detail.',
        ],

        'placeholders' => [
            'content_key' => 'Select a content key...',
            'language' => 'Select a language...',
            'title' => 'e.g., Design',
        ],

        'actions' => [
            'add_detail' => 'Add Detail',
            'delete_detail' => 'Delete Detail',
            'clone_detail' => 'Clone Detail',
            'reorder_detail' => 'Reorder Detail',
        ],

        'labels' => [
            'new_detail' => 'New Detail',
        ],
    ],
];
