<?php

return [
    'table' => [
        'columns' => [
            'name' => 'Name',
            'email' => 'Email',
            'phone' => 'Phone',
            'subject' => 'Subject',
            'message' => 'Message',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ],
        'filters' => [
            'is_active' => [
                'all' => 'All',
                'active' => 'Active',
                'inactive' => 'Inactive',
            ],
        ],
        'actions' => [
            'view' => 'View',
            'edit' => 'Edit',
            'delete' => 'Delete',
            'bulk_delete' => 'Delete Selected',
        ],
        'empty' => 'No contact requests found.',
    ],
];
