<?php

return [
    'fields' => [
        'title' => 'العنوان',
        'key' => 'المفتاح',
        'is_published' => 'منشور',
        'order' => 'ترتيب العرض',
        'created_at' => 'تاريخ الإنشاء',
        'updated_at' => 'تاريخ التحديث',
    ],
    'form' => [
        'sections' => [
            'page_information_title' => 'معلومات الصفحة',
            'page_information_description' => 'تفاصيل معلومات الصفحة',
            'publishing_title' => 'النشر',
            'publishing_description' => 'تفاصيل النشر',
        ],
        'fields' => [
            'title' => 'العنوان',
            'key' => 'المفتاح',
            'is_published' => 'منشور',
            'order' => 'ترتيب العرض',
        ],
    ],
    'placeholders' => [
        'title' => 'أدخل عنوان الصفحة...',
        'key' => 'أدخل مفتاح الصفحة...',
        'order' => '0',
    ],
    'help' => [
        'title' => 'عنوان الصفحة.',
        'key' => 'معرف فريد للصفحة (يُستخدم في الروابط).',
        'is_published' => 'تبديل لنشر أو إلغاء نشر هذه الصفحة.',
        'order' => 'الأرقام الأقل تظهر أولاً في القوائم.',
    ],
    'table' => [
        'columns' => [
            'title' => 'العنوان',
            'key' => 'المفتاح',
            'is_published' => 'منشور',
            'order' => 'ترتيب العرض',
            'created_at' => 'تاريخ الإنشاء',
            'updated_at' => 'تاريخ التحديث',
            'sections_count' => 'عدد الأقسام',
            'published_at' => 'تاريخ النشر',
            'deleted_at' => 'تاريخ الحذف',
            'trashed_filter' => 'الصفحات المحذوفة',
            'page' => 'الصفحة',
            'is_active' => 'نشط',
            'trashed_filter' => 'الأقسام المحذوفة',
        ],
        'filters' => [
            'is_published' => [
                'all' => 'الكل',
                'published' => 'منشور',
                'unpublished' => 'غير منشور',
            ],
        ],
        'actions' => [
            'view' => 'عرض',
            'edit' => 'تعديل',
            'delete' => 'حذف',
            'bulk_delete' => 'حذف المحدد',
            'export' => 'تصدير',
            'import' => 'استيراد',
        ],
        'empty' => 'لم يتم العثور على صفحات.',
    ],
];
