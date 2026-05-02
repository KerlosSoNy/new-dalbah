<?php

return [
    'fields' => [
        'id' => 'المعرف',
        'content_key' => 'مفتاح المحتوى',
        'language' => 'اللغة',
        'is_active' => 'نشط',
        'status' => 'الحالة',
        'details_count' => 'عدد التفاصيل',
        'created_at' => 'تاريخ الإنشاء',
        'updated_at' => 'تاريخ التحديث',
    ],

    'actions' => [
        'view' => 'عرض',
        'edit' => 'تحرير',
        'delete' => 'حذف',
        'duplicate' => 'نسخ',
        'activate' => 'تفعيل',
        'deactivate' => 'إلغاء تفعيل',
        'export' => 'تصدير',
        'import' => 'استيراد',
        'confirm' => 'تأكيد',
        'confirm_toggle' => 'تغيير الحالة',
        'confirm_toggle_description' => 'هل أنت متأكد من أنك تريد تغيير حالة هذا المحتوى؟',
        'confirm_delete' => 'حذف المحتوى',
        'confirm_delete_description' => 'هل أنت متأكد من أنك تريد حذف هذا المحتوى؟ لا يمكن التراجع عن هذا الإجراء.',
    ],

    'bulk_actions' => [
        'activate' => 'تفعيل المحدد',
        'deactivate' => 'إلغاء تفعيل المحدد',
        'delete' => 'حذف المحدد',
        'confirm_activate' => 'تفعيل المحتويات',
        'confirm_activate_description' => 'هل أنت متأكد من أنك تريد تفعيل المحتويات المحددة؟',
        'confirm_deactivate' => 'إلغاء تفعيل المحتويات',
        'confirm_deactivate_description' => 'هل أنت متأكد من أنك تريد إلغاء تفعيل المحتويات المحددة؟',
        'confirm_delete' => 'حذف المحتويات',
        'confirm_delete_description' => 'هل أنت متأكد من أنك تريد حذف المحتويات المحددة؟ لا يمكن التراجع عن هذا الإجراء.',
    ],

    'filters' => [
        'status' => 'الحالة',
        'active_only' => 'النشط فقط',
        'inactive_only' => 'غير النشط فقط',
        'language' => 'اللغة',
        'content_key' => 'مفتاح المحتوى',
        'recently_updated' => 'محدث مؤخراً (آخر 7 أيام)',
        'has_details' => 'له تفاصيل',
    ],

    'messages' => [
        'copied' => 'تم نسخ مفتاح المحتوى إلى الحافظة!',
        'exported' => 'تم تصدير المحتويات بنجاح!',
        'imported' => 'تم استيراد المحتويات بنجاح!',
        'activated' => 'تم تفعيل المحتوى بنجاح!',
        'deactivated' => 'تم إلغاء تفعيل المحتوى بنجاح!',
        'deleted' => 'تم حذف المحتوى بنجاح!',
        'bulk_activated' => 'تم تفعيل المحتويات المحددة بنجاح!',
        'bulk_deactivated' => 'تم إلغاء تفعيل المحتويات المحددة بنجاح!',
        'bulk_deleted' => 'تم حذف المحتويات المحددة بنجاح!',
    ],

    'empty_state' => [
        'heading' => 'لم يتم العثور على محتويات',
        'description' => 'ابدأ بإنشاء أول إدخال محتوى لإدارة محتوى تطبيقك متعدد اللغات.',
    ],

    'search_placeholder' => 'البحث في المحتويات...',

    'statuses' => [
        'active' => 'نشط',
        'inactive' => 'غير نشط',
    ],

    'form' => [
        'sections' => [
            'system_contents' => 'تكوين محتوى النظام',
            'system_contents_description' => 'تكوين إعدادات المحتوى الأساسية بما في ذلك مفتاح المحتوى واللغة.',
            'page_contents' => 'تفاصيل محتوى الصفحة',
            'page_contents_description' => 'إدارة معلومات المحتوى التفصيلية والهيكل.',
        ],

        'fieldsets' => [
            'basic_information' => 'المعلومات الأساسية',
        ],

        'fields' => [
            'content_key' => 'مفتاح المحتوى',
            'language' => 'اللغة',
            'is_active' => 'حالة التفعيل',
            'details' => 'تفاصيل المحتوى',
            'title' => 'العنوان',
        ],

        'helpers' => [
            'content_key' => 'اختر مفتاح المحتوى الذي ينتمي إليه هذا المحتوى.',
            'language' => 'اختر اللغة لهذا المحتوى.',
            'is_active' => 'تبديل لتفعيل أو إلغاء تفعيل هذا المحتوى.',
            'title' => 'أدخل عنوان تفاصيل المحتوى هذا.',
            'detail_is_active' => 'تبديل لتفعيل أو إلغاء تفعيل هذا التفصيل.',
        ],

        'placeholders' => [
            'content_key' => 'اختر مفتاح المحتوى...',
            'language' => 'اختر اللغة...',
            'title' => 'مثال: التصميم',
        ],

        'actions' => [
            'add_detail' => 'إضافة تفصيل',
            'delete_detail' => 'حذف التفصيل',
            'clone_detail' => 'نسخ التفصيل',
            'reorder_detail' => 'إعادة ترتيب التفصيل',
        ],

        'labels' => [
            'new_detail' => 'تفصيل جديد',
        ],
    ],
];
