<?php

return [
    'fields' => [
        'title_en' => 'Title (EN)',
        'title_ar' => 'Title (AR)',
        'is_active' => 'Active',
        'order' => 'Display Order',
        'created_at' => 'Created At',
        'updated_at' => 'Updated At',
    ],
    'form' => [
        'sections' => [
            'content_details' => 'Content Details',
            'content_details_description' => 'Provide the content that appears in the news slider.',
            'status_settings' => 'Status & Settings',
            'status_settings_description' => 'Control visibility and ordering in the slider.',
        ],
        'fields' => [
            'title_en' => 'Title (EN)',
            'title_ar' => 'Title (AR)',
            'is_active' => 'Active',
            'order' => 'Display Order',
        ],
        'placeholders' => [
            'title_en' => 'e.g., Company Achieves New Milestone',
            'title_ar' => 'مثال: الشركة تحقق إنجازًا جديدًا',
            'order' => 'Enter display order (0, 1, 2, ...)',
        ],
        'help' => [
            'is_active' => 'Inactive items are hidden from the news slider.',
            'order' => 'Lower numbers appear first in the slider.',
        ],
    ],
    'table' => [
        'columns' => [
            'title_en' => 'Title (EN)',
            'title_ar' => 'Title (AR)',
            'is_active' => 'Active',
            'order' => 'Display Order',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ],
        'filters' => [
            'is_active' => [
                'all' => 'All',
                'active' => 'Active',
                'inactive' => 'Inactive',
            ],
            'trashed' => 'Trashed',
        ],
        'actions' => [
            'view' => 'View',
            'edit' => 'Edit',
            'delete' => 'Delete',
            'bulk_delete' => 'Delete Selected',
        ],
        'empty' => 'No news slider contents found.',
    ],
    'navigation' => [
        'label' => 'News Slider Contents',
        'icon' => 'heroicon-o-megaphone',
    ],
    'pages' => [
        'index' => [
            'title' => 'News Slider Contents',
            'description' => 'Manage items shown in the news slider.',
        ],
        'create' => [
            'title' => 'Create Slider Content',
            'description' => 'Add a new item to the news slider.',
        ],
        'edit' => [
            'title' => 'Edit Slider Content',
            'description' => 'Update the slider content details.',
        ],
    ],
    'messages' => [
        'created' => 'News slider content created successfully.',
        'updated' => 'News slider content updated successfully.',
        'deleted' => 'News slider content deleted successfully.',
        'bulk_deleted' => 'Selected items deleted successfully.',
    ],
];
