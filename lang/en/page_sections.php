<?php

return [
    'fields' => [
        'title' => 'Title',
        'key' => 'Key',
        'page_id' => 'Page',
        'is_active' => 'Is Active',
        'created_at' => 'Created At',
        'updated_at' => 'Updated At',
    ],
    'form' => [
        'sections' => [
            'section_information' => 'Section Information',
        ],
        'fields' => [
            'title' => 'Title',
            'key' => 'Key',
            'page_id' => 'Page',
            'is_active' => 'Is Active',
        ],
    ],
    'placeholders' => [
        'title' => 'Enter section title...',
        'key' => 'Enter section key...',
        'page_id' => 'Select page...',
    ],
    'help' => [
        'title' => 'The title of the section.',
        'key' => 'Unique identifier for the section.',
        'page_id' => 'Select the page for this section.',
        'is_active' => 'Toggle to activate or deactivate this section.',
    ],
    'table' => [
        'columns' => [
            'title' => 'Title',
            'key' => 'Key',
            'page_id' => 'Page',
            'is_active' => 'Active',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'title_placeholder' => 'Enter section title...',
        ],
        'filters' => [
            'is_active' => [
                'all' => 'All',
                'active' => 'Active',
                'inactive' => 'Inactive',
            ],
            'page_id' => 'Page',
        ],
        'actions' => [
            'view' => 'View',
            'edit' => 'Edit',
            'delete' => 'Delete',
            'bulk_delete' => 'Delete Selected',
            'export' => 'Export',
            'import' => 'Import',
        ],
        'empty' => 'No page sections found.',
    ],
];
