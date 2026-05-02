<?php

return [
    'fields' => [
        'title' => 'Title',
        'key' => 'Key',
        'is_published' => 'Published',
        'order' => 'Display Order',
        'created_at' => 'Created At',
        'updated_at' => 'Updated At',
    ],
    'form' => [
        'sections' => [
            'page_information_title' => 'Page Information',
            'page_information_description' => 'Page Information Description',
            'publishing_title' => 'Publishing',
            'publishing_description' => 'Publishing Description',
        ],
        'fields' => [
            'title' => 'Title',
            'key' => 'Key',
            'is_published' => 'Published',
            'order' => 'Display Order',
        ],
    ],
    'placeholders' => [
        'title' => 'Enter page title...',
        'key' => 'Enter page key...',
        'order' => '0',
    ],
    'help' => [
        'title' => 'The title of the page.',
        'key' => 'Unique identifier for the page (used in URLs).',
        'is_published' => 'Toggle to publish or unpublish this page.',
        'order' => 'Lower numbers appear first in listings.',
    ],
    'table' => [
        'columns' => [
            'title' => 'Title',
            'key' => 'Key',
            'is_published' => 'Published',
            'order' => 'Display Order',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'sections_count' => 'Sections Count',
            'published_at' => 'Published At',
            'deleted_at' => 'Deleted At',
            'trashed_filter' => 'Trashed Filter',
            'page' => 'Page',
            'is_active' => 'Active',
        ],
        'filters' => [
            'is_published' => [
                'all' => 'All',
                'published' => 'Published',
                'unpublished' => 'Unpublished',
            ],
        ],
        'actions' => [
            'view' => 'View',
            'edit' => 'Edit',
            'delete' => 'Delete',
            'bulk_delete' => 'Delete Selected',
            'export' => 'Export',
            'import' => 'Import',
        ],
        'empty' => 'No pages found.',
    ],
];
