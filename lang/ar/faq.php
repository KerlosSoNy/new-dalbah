<?php

return [
    'table' => [
        'columns' => [
            'question_en' => 'السؤال (الإنجليزية)',
            'question_ar' => 'السؤال (العربية)',
            'answer_en' => 'الإجابة (الإنجليزية)',
            'answer_ar' => 'الإجابة (العربية)',
            'category' => 'الفئة',
            'service' => 'الخدمة',
            'tags' => 'الوسوم',
            'sort_order' => 'ترتيب العرض',
            'is_active' => 'نشط',
            'is_featured' => 'مميز',
            'views' => 'المشاهدات',
            'created_at' => 'تاريخ الإنشاء',
            'updated_at' => 'تاريخ التحديث',
        ],
        'actions' => [
            'view' => 'عرض',
            'edit' => 'تعديل',
            'delete' => 'حذف',
            'delete_selected' => 'حذف المحدد',
        ],
        'filters' => [
            'is_active' => [
                'all' => 'الكل',
                'active' => 'نشط',
                'inactive' => 'غير نشط',
            ],
        ],
        'placeholders' => [
            'none' => 'لا يوجد',
        ],
    ],
    'fields' => [
        'question_en' => 'السؤال (الإنجليزية)',
        'question_ar' => 'السؤال (العربية)',
        'answer_en' => 'الإجابة (الإنجليزية)',
        'answer_ar' => 'الإجابة (العربية)',
        'category_id' => 'الفئة',
        'category' => 'الفئة',
        'category_name' => 'اسم الفئة',
        'category_description' => 'وصف الفئة',
        'sort_order' => 'ترتيب العرض',
        'is_active' => 'نشط',
        'is_featured' => 'مميز',
        'tags' => 'الوسوم',
        'views' => 'المشاهدات',
    ],
    'form' => [
        'sections' => [
            'content' => 'المحتوى',
            'content_description' => 'أدخل السؤال والإجابة لهذا السؤال الشائع.',
            'organization' => 'التنظيم',
            'organization_description' => 'صنف وضع علامات لهذا السؤال الشائع لتحسين التنظيم.',
            'display_settings' => 'إعدادات العرض',
            'display_settings_description' => 'قم بتكوين كيفية ظهور هذا السؤال الشائع للمستخدمين.',
        ],
    ],
    'placeholders' => [
        'question' => 'أدخل سؤالك...',
        'answer' => 'اكتب الإجابة هنا...',
        'category' => 'اختر الفئة...',
        'tags' => 'أضف وسوماً...',
    ],
    'help' => [
        'question_en' => 'السؤال الرئيسي لهذا الإدخال بالإنجليزية.',
        'question_ar' => 'السؤال الرئيسي لهذا الإدخال بالعربية.',
        'answer_en' => 'قدم إجابة واضحة وموجزة بالإنجليزية.',
        'answer_ar' => 'قدم إجابة واضحة وموجزة بالعربية.',
        'tags' => 'أضف وسوماً ذات صلة لمساعدة المستخدمين في العثور على هذا السؤال الشائع.',
        'sort_order' => 'الأرقام الأقل تظهر أولاً في قائمة الأسئلة الشائعة.',
        'is_active' => 'تفعيل أو تعطيل هذا السؤال الشائع.',
        'is_featured' => 'تمييز هذا السؤال الشائع لإبرازه.',
    ],
    'actions' => [
        'create_category' => 'إنشاء فئة',
    ],
    'suggestions' => [
        'general' => 'عام',
        'technical' => 'تقني',
        'billing' => 'الفواتير',
        'support' => 'الدعم',
        'account' => 'الحساب',
        'features' => 'الميزات',
    ],
];
