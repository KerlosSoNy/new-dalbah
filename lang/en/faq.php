<?php

return [
    'table' => [
        'columns' => [
            'question_en' => 'Question (English)',
            'question_ar' => 'Question (Arabic)',
            'answer_en' => 'Answer (English)',
            'answer_ar' => 'Answer (Arabic)',
            'category' => 'Category',
            'service' => 'Service',
            'tags' => 'Tags',
            'sort_order' => 'Sort Order',
            'is_active' => 'Active',
            'is_featured' => 'Featured',
            'views' => 'Views',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ],
        'actions' => [
            'view' => 'View',
            'edit' => 'Edit',
            'delete' => 'Delete',
            'delete_selected' => 'Delete Selected',
        ],
        'filters' => [
            'is_active' => [
                'all' => 'All',
                'active' => 'Active',
                'inactive' => 'Inactive',
            ],
        ],
        'placeholders' => [
            'none' => 'None',
        ],
    ],
    'fields' => [
        'question_en' => 'Question (English)',
        'question_ar' => 'Question (Arabic)',
        'answer_en' => 'Answer (English)',
        'answer_ar' => 'Answer (Arabic)',
        'category_id' => 'Category',
        'category' => 'Category',
        'category_name' => 'Category Name',
        'category_description' => 'Category Description',
        'sort_order' => 'Sort Order',
        'is_active' => 'Active',
        'is_featured' => 'Featured',
        'tags' => 'Tags',
        'views' => 'Views',
    ],
    'form' => [
        'sections' => [
            'content' => 'Content',
            'content_description' => 'Enter the question and answer for the FAQ.',
            'organization' => 'Organization',
            'organization_description' => 'Categorize and tag this FAQ for better organization.',
            'display_settings' => 'Display Settings',
            'display_settings_description' => 'Configure how this FAQ appears to users.',
        ],
    ],
    'placeholders' => [
        'question' => 'Enter your question...',
        'answer' => 'Type the answer here...',
        'category' => 'Select a category...',
        'tags' => 'Add tags...',
    ],
    'help' => [
        'question_en' => 'The main question for this FAQ entry in English.',
        'question_ar' => 'The main question for this FAQ entry in Arabic.',
        'answer_en' => 'Provide a clear and concise answer in English.',
        'answer_ar' => 'Provide a clear and concise answer in Arabic.',
        'tags' => 'Add relevant tags to help users find this FAQ.',
        'sort_order' => 'Lower numbers appear first in the FAQ list.',
        'is_active' => 'Toggle to activate or deactivate this FAQ.',
        'is_featured' => 'Mark as featured to highlight this FAQ.',
    ],
    'actions' => [
        'create_category' => 'Create Category',
    ],
    'suggestions' => [
        'general' => 'General',
        'technical' => 'Technical',
        'billing' => 'Billing',
        'support' => 'Support',
        'account' => 'Account',
        'features' => 'Features',
    ],
];
