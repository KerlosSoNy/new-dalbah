<?php

return [
    'fields' => [
        'title_en' => 'Title (EN)',
        'title_ar' => 'Title (AR)',
        'description_en' => 'Description (EN)',
        'description_ar' => 'Description (AR)',
        'order' => 'Display Order',
        'is_active' => 'Active',
        'created_at' => 'Created At',
        'updated_at' => 'Updated At',
    ],
    'form' => [
        'sections' => [
            'stage_details' => 'Stage Details',
            'stage_details_description' => 'Provide clear titles and descriptions for this manufacturing stage.',
            'status' => 'Status',
            'status_description' => 'Control visibility of this stage across the site.',
        ],
        'fields' => [
            'title_en' => 'Title (EN)',
            'title_ar' => 'Title (AR)',
            'description_en' => 'Description (EN)',
            'description_ar' => 'Description (AR)',
            'order' => 'Display Order',
            'is_active' => 'Active',
        ],
        'placeholders' => [
            'title_en' => 'e.g., Raw Material Preparation',
            'title_ar' => 'e.g., تجهيز المواد الخام',
            'description_en' => 'Briefly describe what happens in this stage...',
            'description_ar' => 'صف بإيجاز ما يحدث في هذه المرحلة...',
            'order' => 'Enter display order (0, 1, 2, ...)',
        ],
        'help' => [
            'order' => 'Controls ordering in workflows. Lower numbers appear first.',
            'is_active' => 'Inactive stages are hidden from public interfaces.',
        ],
    ],
    'table' => [
        'columns' => [
            'title_en' => 'Title (EN)',
            'title_ar' => 'Title (AR)',
            'description_en' => 'Description (EN)',
            'description_ar' => 'Description (AR)',
            'order' => 'Display Order',
            'galleries_count' => 'Galleries Count',
            'is_active' => 'Active',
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
        'empty' => 'No manufacturing stages found.',
    ],
    'navigation' => [
        'label' => 'Manufacturing Stages',
        'icon' => 'heroicon-o-cog',
    ],
    'pages' => [
        'index' => [
            'title' => 'Manufacturing Stages',
            'description' => 'Manage manufacturing stages.',
        ],
        'create' => [
            'title' => 'Create Stage',
            'description' => 'Create a new manufacturing stage.',
        ],
        'edit' => [
            'title' => 'Edit Stage',
            'description' => 'Edit stage details.',
        ],
        'view' => [
            'title' => 'View Stage',
            'description' => 'View stage details.',
        ],
    ],
    'messages' => [
        'created' => 'Manufacturing stage created successfully.',
        'updated' => 'Manufacturing stage updated successfully.',
        'deleted' => 'Manufacturing stage deleted successfully.',
        'bulk_deleted' => 'Selected stages deleted successfully.',
    ],
    'infolist' => [
        'sections' => [
            'stage_information' => 'Stage Information',
            'stage_information_description' => 'Overview of this manufacturing stage details.',
            'content' => 'Content',
            'content_description' => 'Detailed descriptions in multiple languages.',
            'status_settings' => 'Status & Settings',
            'status_settings_description' => 'Publication status and display configuration.',
            'relationships' => 'Relationships',
            'relationships_description' => 'Connected galleries and related data.',
            'timestamps' => 'Timestamps',
            'timestamps_description' => 'Record creation and modification dates.',
        ],
        'fields' => [
            'slug' => 'Slug',
            'not_available' => 'Not available',
        ],
    ],
];
