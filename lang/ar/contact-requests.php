<?php

return [
    'table' => [
        'columns' => [
            'name' => 'الاسم',
            'email' => 'البريد الإلكتروني',
            'phone' => 'الهاتف',
            'subject' => 'الموضوع',
            'message' => 'الرسالة',
            'created_at' => 'تاريخ الإنشاء',
            'updated_at' => 'تاريخ التحديث',
        ],
        'filters' => [
            'is_active' => [
                'all' => 'الكل',
                'active' => 'نشط',
                'inactive' => 'غير نشط',
            ],
        ],
        'actions' => [
            'view' => 'عرض',
            'edit' => 'تعديل',
            'delete' => 'حذف',
            'bulk_delete' => 'حذف المحدد',
        ],
        'empty' => 'لم يتم العثور على طلبات الاتصال.',
    ],
];
