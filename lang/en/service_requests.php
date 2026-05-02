<?php

return [
    'table' => [
        'columns' => [
            'name' => 'Name',
            'email' => 'Email',
            'phone' => 'Phone',
            'message' => 'Message',
            'service' => 'Service',
            'status' => 'Status',
        ],
        'status' => [
            'pending' => 'Pending',
            'in_progress' => 'In Progress',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
        ],
        'actions' => [
            'change_status' => 'Change Status',
        ],
    ]
];
