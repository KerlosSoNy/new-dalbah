<?php

return [
    'table' => [
        'columns' => [
            'name' => 'الاسم',
            'email' => 'البريد الإلكتروني',
            'phone' => 'الهاتف',
            'message' => 'الرسالة',
            'service' => 'الخدمة',
            'status' => 'الحالة',
        ],
        'status' => [
            'pending' => 'معلق',
            'in_progress' => 'قيد المعالجة',
            'completed' => 'منجز',
            'cancelled' => 'ملغية',
        ],
        'actions' => [
            'change_status' => 'تغيير الحالة',
        ],
    ]
];
