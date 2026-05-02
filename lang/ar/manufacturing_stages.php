<?php

return [
    'fields' => [
        'title_en' => 'العنوان (الإنجليزية)',
        'title_ar' => 'العنوان (العربية)',
        'description_en' => 'الوصف (الإنجليزية)',
        'description_ar' => 'الوصف (العربية)',
        'order' => 'ترتيب العرض',
        'is_active' => 'نشط',
        'created_at' => 'تاريخ الإنشاء',
        'updated_at' => 'تاريخ التحديث',
    ],
    'form' => [
        'sections' => [
            'stage_details' => 'تفاصيل المرحلة',
            'stage_details_description' => 'قدم عناوين وأوصافًا واضحة لهذه المرحلة من الإنتاج.',
            'status' => 'الحالة',
            'status_description' => 'تحكم في ظهور هذه المرحلة عبر الموقع.',
        ],
        'fields' => [
            'title_en' => 'العنوان (الإنجليزية)',
            'title_ar' => 'العنوان (العربية)',
            'description_en' => 'الوصف (الإنجليزية)',
            'description_ar' => 'الوصف (العربية)',
            'order' => 'ترتيب العرض',
            'is_active' => 'نشط',
        ],
        'placeholders' => [
            'title_en' => 'مثال: Raw Material Preparation',
            'title_ar' => 'مثال: تجهيز المواد الخام',
            'description_en' => 'صف بإيجاز ما يحدث في هذه المرحلة...',
            'description_ar' => 'صف بإيجاز ما يحدث في هذه المرحلة...',
            'order' => 'أدخل ترتيب العرض (0، 1، 2، ...)',
        ],
        'help' => [
            'order' => 'يتحكم بترتيب الظهور في سير العمل. الأرقام الأقل تظهر أولًا.',
            'is_active' => 'المراحل غير النشطة مخفية عن الواجهات العامة.',
        ],
    ],
    'table' => [
        'columns' => [
            'title_en' => 'العنوان (الإنجليزية)',
            'title_ar' => 'العنوان (العربية)',
            'description_en' => 'الوصف (الإنجليزية)',
            'description_ar' => 'الوصف (العربية)',
            'order' => 'ترتيب العرض',
            'galleries_count' => 'عدد المعارض',
            'is_active' => 'نشط',
            'created_at' => 'تاريخ الإنشاء',
            'updated_at' => 'تاريخ التحديث',
        ],
        'filters' => [
            'is_active' => [
                'all' => 'الكل',
                'active' => 'نشط',
                'inactive' => 'غير نشط',
            ],
            'trashed' => 'محذوف',
        ],
        'actions' => [
            'view' => 'عرض',
            'edit' => 'تعديل',
            'delete' => 'حذف',
            'bulk_delete' => 'حذف المحدد',
        ],
        'empty' => 'لم يتم العثور على مراحل إنتاج.',
    ],
    'navigation' => [
        'label' => 'مراحل الإنتاج',
        'icon' => 'heroicon-o-cog',
    ],
    'pages' => [
        'index' => [
            'title' => 'مراحل الإنتاج',
            'description' => 'إدارة مراحل الإنتاج.',
        ],
        'create' => [
            'title' => 'إنشاء مرحلة',
            'description' => 'إنشاء مرحلة إنتاج جديدة.',
        ],
        'edit' => [
            'title' => 'تعديل المرحلة',
            'description' => 'تعديل تفاصيل المرحلة.',
        ],
        'view' => [
            'title' => 'عرض المرحلة',
            'description' => 'عرض تفاصيل المرحلة.',
        ],
    ],
    'messages' => [
        'created' => 'تم إنشاء مرحلة الإنتاج بنجاح.',
        'updated' => 'تم تحديث مرحلة الإنتاج بنجاح.',
        'deleted' => 'تم حذف مرحلة الإنتاج بنجاح.',
        'bulk_deleted' => 'تم حذف المراحل المحددة بنجاح.',
    ],
    'infolist' => [
        'sections' => [
            'stage_information' => 'معلومات المرحلة',
            'stage_information_description' => 'نظرة عامة على تفاصيل هذه المرحلة من الإنتاج.',
            'content' => 'المحتوى',
            'content_description' => 'أوصاف تفصيلية بلغات متعددة.',
            'status_settings' => 'الحالة والإعدادات',
            'status_settings_description' => 'حالة النشر وإعدادات العرض.',
            'relationships' => 'العلاقات',
            'relationships_description' => 'المعارض المتصلة والبيانات ذات الصلة.',
            'timestamps' => 'الطوابع الزمنية',
            'timestamps_description' => 'تواريخ إنشاء وتعديل السجل.',
        ],
        'fields' => [
            'slug' => 'المعرف',
            'not_available' => 'غير متاح',
        ],
    ],
];
