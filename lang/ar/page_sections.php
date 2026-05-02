<?php

return [
    'fields' => [
        'title' => 'العنوان',
        'key' => 'المفتاح',
        'page_id' => 'الصفحة',
        'is_active' => 'نشط',
        'created_at' => 'تاريخ الإنشاء',
        'updated_at' => 'تاريخ التحديث',
    ],
    'form' => [
        'sections' => [
            'section_information' => 'معلومات القسم',
        ],
        'fields' => [
            'title' => 'العنوان',
            'key' => 'المفتاح',
            'page_id' => 'الصفحة',
            'is_active' => 'نشط',
        ],
    ],
    'placeholders' => [
        'title' => 'أدخل عنوان القسم...',
        'key' => 'أدخل مفتاح القسم...',
        'page_id' => 'اختر الصفحة...',
    ],
    'help' => [
        'title' => 'عنوان القسم.',
        'key' => 'معرف فريد للقسم.',
        'page_id' => 'اختر الصفحة لهذا القسم.',
        'is_active' => 'تبديل لتفعيل أو إلغاء تفعيل هذا القسم.',
    ],
    'table' => [
        'columns' => [
            'title' => 'العنوان',
            'key' => 'المفتاح',
            'page_id' => 'الصفحة',
            'is_active' => 'نشط',
            'created_at' => 'تاريخ الإنشاء',
            'updated_at' => 'تاريخ التحديث',
            'title_placeholder' => 'أدخل عنوان القسم...',
            'key_placeholder' => 'أدخل مفتاح القسم...',
            'page_placeholder' => 'اختر الصفحة...',
            'title_helper_text' => 'عنوان القسم.',
            'key_helper_text' => 'مفتاح فريد للقسم.',
            'page_helper_text' => 'اختر الصفحة لهذا القسم.',
            'is_active_helper_text' => 'تبديل لتفعيل أو إلغاء تفعيل هذا القسم.',
        ],
        'filters' => [
            'is_active' => [
                'all' => 'الكل',
                'active' => 'نشط',
                'inactive' => 'غير نشط',
            ],
            'page_id' => 'الصفحة',
        ],
        'actions' => [
            'view' => 'عرض',
            'edit' => 'تعديل',
            'delete' => 'حذف',
            'bulk_delete' => 'حذف المحدد',
            'export' => 'تصدير',
            'import' => 'استيراد',
        ],
        'empty' => 'لم يتم العثور على أقسام الصفحات.',
    ],
];
