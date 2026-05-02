<?php

return [
    'fields' => [
        'id' => 'المعرف',
        'key_en' => 'المفتاح الإنجليزي',
        'key_ar' => 'المفتاح العربي',
        'is_active' => 'نشط',
        'status' => 'الحالة',
        'display_order' => 'ترتيب العرض',
        'category' => 'الفئة',
        'usage_count' => 'عدد الاستخدامات',
        'created_by' => 'أنشأ بواسطة',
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
        'confirm_toggle_description' => 'هل أنت متأكد من أنك تريد تغيير حالة مفتاح المحتوى هذا؟',
        'confirm_delete' => 'حذف مفتاح المحتوى',
        'confirm_delete_description' => 'هل أنت متأكد من أنك تريد حذف مفتاح المحتوى هذا؟ لا يمكن التراجع عن هذا الإجراء.',
    ],

    'bulk_actions' => [
        'activate' => 'تفعيل المحدد',
        'deactivate' => 'إلغاء تفعيل المحدد',
        'update_category' => 'تحديث الفئة',
        'delete' => 'حذف المحدد',
        'confirm_activate' => 'تفعيل مفاتيح المحتوى',
        'confirm_activate_description' => 'هل أنت متأكد من أنك تريد تفعيل مفاتيح المحتوى المحددة؟',
        'confirm_deactivate' => 'إلغاء تفعيل مفاتيح المحتوى',
        'confirm_deactivate_description' => 'هل أنت متأكد من أنك تريد إلغاء تفعيل مفاتيح المحتوى المحددة؟',
        'confirm_delete' => 'حذف مفاتيح المحتوى',
        'confirm_delete_description' => 'هل أنت متأكد من أنك تريد حذف مفاتيح المحتوى المحددة؟ لا يمكن التراجع عن هذا الإجراء.',
    ],

    'filters' => [
        'status' => 'الحالة',
        'active_only' => 'النشط فقط',
        'inactive_only' => 'غير النشط فقط',
        'category' => 'الفئة',
        'recently_updated' => 'محدث مؤخراً (آخر 7 أيام)',
        'display_order_range' => 'نطاق ترتيب العرض',
        'from' => 'من',
        'to' => 'إلى',
    ],

    'categories' => [
        'general' => 'عام',
        'navigation' => 'التنقل',
        'forms' => 'النماذج',
        'messages' => 'الرسائل',
        'buttons' => 'الأزرار',
        'labels' => 'التسميات',
    ],

    'messages' => [
        'copied' => 'تم نسخ مفتاح المحتوى إلى الحافظة!',
        'exported' => 'تم تصدير مفاتيح المحتوى بنجاح!',
        'imported' => 'تم استيراد مفاتيح المحتوى بنجاح!',
        'activated' => 'تم تفعيل مفتاح المحتوى بنجاح!',
        'deactivated' => 'تم إلغاء تفعيل مفتاح المحتوى بنجاح!',
        'deleted' => 'تم حذف مفتاح المحتوى بنجاح!',
        'bulk_activated' => 'تم تفعيل مفاتيح المحتوى المحددة بنجاح!',
        'bulk_deactivated' => 'تم إلغاء تفعيل مفاتيح المحتوى المحددة بنجاح!',
        'bulk_deleted' => 'تم حذف مفاتيح المحتوى المحددة بنجاح!',
        'category_updated' => 'تم تحديث الفئة بنجاح!',
    ],

    'empty_state' => [
        'heading' => 'لم يتم العثور على مفاتيح المحتوى',
        'description' => 'ابدأ بإنشاء مفتاح المحتوى الأول لإدارة محتوى تطبيقك القابل للترجمة.',
    ],

    'search_placeholder' => 'البحث في مفاتيح المحتوى...',

    'statuses' => [
        'active' => 'نشط',
        'inactive' => 'غير نشط',
    ],

    'form' => [
        'sections' => [
            'content_information' => 'معلومات المحتوى',
            'content_information_description' => 'تحديد مفاتيح المحتوى للغتين الإنجليزية والعربية.',
            'configuration' => 'التكوين',
            'configuration_description' => 'تكوين إعدادات العرض والحالة لمفتاح المحتوى هذا.',
        ],

        'fields' => [
            'title' => 'العنوان',
            'key_en' => 'المفتاح الإنجليزي',
            'key_ar' => 'المفتاح العربي',
            'is_active' => 'حالة التفعيل',
            'display_order' => 'ترتيب العرض',
        ],

        'helpers' => [
            'key_en' => 'أدخل النسخة الإنجليزية من مفتاح المحتوى.',
            'key_ar' => 'أدخل النسخة العربية من مفتاح المحتوى.',
            'is_active' => 'تبديل لتفعيل أو إلغاء تفعيل مفتاح المحتوى هذا.',
            'display_order' => 'تحديد ترتيب العرض لمفتاح المحتوى هذا (0 = أعلى أولوية).',
        ],

        'placeholders' => [
            'key_en' => 'مثال:  Expected innovation outcomes',
            'key_ar' => 'مثال: مخرجات الابتكار المتوقعة',
            'display_order' => 'مثال: 1',
        ],
    ],
];
