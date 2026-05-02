<?php

return [
    'fields' => [
        'section_id' => 'Section',
        'title' => 'Title',
        'key' => 'Key',
        'is_active' => 'Is Active',
        'contents' => 'Block Contents',
        'created_at' => 'Created At',
        'updated_at' => 'Updated At',
        'add_content' => 'Add Content',
        'single' => 'Single',
        'multiple' => 'Multiple',
        'type' => 'Type',
        'text' => 'Text',
        'rich_text_value' => 'Rich Text',
        'image' => 'Image',
        'video' => 'Video',
        'page' => 'Page'
    ],
    'form' => [
        'sections' => [
            'block_information_title' => 'Block Information',
            'block_information_description' => 'Block Information Description',
        ],
        'fields' => [
            'section_id' => 'Section',
            'title' => 'Title',
            'key' => 'Key',
            'is_active' => 'Is Active',
            'contents' => 'Block Contents',
        ],
    ],
    'placeholders' => [
        'section_id' => 'Select section...',
        'title' => 'Enter block title...',
        'key' => 'Enter block key...',
        'contents' => 'Add block contents...',
    ],
    'help' => [
        'section_id' => 'Select the section for this block.',
        'title' => 'The title of the block.',
        'key' => 'Unique identifier for the block.',
        'is_active' => 'Toggle to activate or deactivate this block.',
        'contents' => 'Configure the contents for this block.',
    ],
    'table' => [
        'columns' => [
            'section_id' => 'Section',
            'title' => 'Title',
            'key' => 'Key',
            'page_title' => 'Page',
            'is_active' => 'Active',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'type' => 'Type',
            'order' => 'Order',
            'deleted_at' => 'Deleted At',
            'trashed_filter' => 'Trashed Filter',
        ],
        'filters' => [
            'is_active' => [
                'all' => 'All',
                'active' => 'Active',
                'inactive' => 'Inactive',
            ],
            'section_id' => 'Section',
        ],
        'actions' => [
            'view' => 'View',
            'edit' => 'Edit',
            'delete' => 'Delete',
            'bulk_delete' => 'Delete Selected',
            'change_active_status' => 'Change Active Status',
            'export' => 'Export',
            'import' => 'Import',
        ],
        'empty' => 'No section blocks found.',
    ],
];
