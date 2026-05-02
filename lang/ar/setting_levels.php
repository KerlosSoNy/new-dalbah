<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Setting Levels Form Translations - Arabic
    |--------------------------------------------------------------------------
    |
    | الترجمات العربية لنموذج مستويات الإعدادات تشمل التسميات والأوصاف
    | والمؤشرات النصية والأقسام المختلفة
    |
    */

    // عنوان النموذج والوصف
    'form_title' => 'إعداد مستويات الإعدادات',
    'form_description' => 'قم بتكوين وإدارة مستويات الإعدادات لبيئة التطبيق الخاص بك.',

    // الأقسام
    'sections' => [
        'settings' => 'إعدادات التكوين',
    ],

    // مجموعات الحقول
    'fieldsets' => [
        'company_information' => 'معلومات الشركة',
        'business_information' => 'تفاصيل العمل',
        'website_header_logo' => 'شعار رأس الموقع',
        'website_favicon' => 'أيقونة الموقع المفضلة',
        'privacy_policy' => 'سياسة الخصوصية',
        'legal' => 'المعلومات القانونية',
        'social_media_links' => 'روابط الوسائط الاجتماعية',
        'map_coordinates' => 'إحداثيات الخريطة',
    ],

    // التبويبات
    'tabs' => [
        'business_info' => 'معلومات العمل',
        'terms_and_conditions' => 'الشروط والأحكام',
    ],

    // تسميات الحقول
    'labels' => [
        'name' => 'الاسم',
        'level' => 'المستوى',
        'version' => 'الإصدار',
        'description' => 'الوصف',
        'business_name_en' => 'اسم العمل (الإنجليزية)',
        'business_address_en' => 'عنوان العمل (الإنجليزية)',
        'work_field_en' => 'مجال العمل (الإنجليزية)',
        'business_name_ar' => 'اسم العمل (العربية)',
        'business_address_ar' => 'عنوان العمل (العربية)',
        'work_field_ar' => 'مجال العمل (العربية)',
        'business_contact_number' => 'رقم الاتصال التجاري',
        'business_contact_email' => 'البريد الإلكتروني التجاري',
        'business_support_number' => 'رقم الدعم التجاري',
        'business_support_email' => 'بريد الدعم الإلكتروني',
        'trade_licence_number' => 'رقم الرخصة التجارية',
        'company_copyright_text' => 'نص حقوق الطبع والنشر للشركة',
        'country' => 'الدولة',
        'currency' => 'العملة',
        'time_zone' => 'المنطقة الزمنية',
        'privacy_policy' => 'سياسة الخصوصية',
        'legal' => 'الشروط القانونية',
        'facebook_url' => 'رابط فيسبوك',
        'twitter_url' => 'رابط تويتر',
        'instagram_url' => 'رابط انستقرام',
        'linkedin_url' => 'رابط لينكد إن',
        'youtube_url' => 'رابط يوتيوب',
        'tiktok_url' => 'رابط تيكتوك',
        'latitude' => 'خط العرض',
        'longitude' => 'خط الطول',
    ],

    // النصوص التوضيحية
    'placeholders' => [
        'name' => 'أدخل اسم مستوى الإعداد',
        'level' => 'اختر مستوى',
        'version' => 'أدخل رقم الإصدار (مثال: 1.0)',
        'description' => 'وصف مختصر لمستوى الإعداد هذا',
        'business_name_en' => 'أدخل اسم عملك (الإنجليزية)',
        'business_address_en' => 'أدخل العنوان التجاري الكامل (الإنجليزية)',
        'work_field_en' => 'أدخل مجال العمل (الإنجليزية)',
        'business_name_ar' => 'أدخل اسم عملك (العربية)',
        'business_address_ar' => 'أدخل العنوان التجاري الكامل (العربية)',
        'work_field_ar' => 'أدخل مجال العمل (العربية)',
        'business_contact_number' => 'أدخل رقم الاتصال التجاري',
        'business_contact_email' => 'أدخل البريد الإلكتروني التجاري',
        'business_support_number' => 'أدخل رقم الاتصال للدعم',
        'business_support_email' => 'أدخل عنوان البريد الإلكتروني للدعم',
        'trade_licence_number' => 'أدخل رقم الرخصة التجارية',
        'company_copyright' => 'أدخل نص حقوق الطبع والنشر (مثال: © 2025 اسم الشركة)',
        'country' => 'اختر دولتك',
        'currency' => 'سيتم اختيار العملة تلقائياً',
        'time_zone' => 'اختر منطقتك الزمنية',
        'facebook_url' => 'أدخل رابط فيسبوك',
        'twitter_url' => 'أدخل رابط تويتر',
        'instagram_url' => 'أدخل رابط انستقرام',
        'linkedin_url' => 'أدخل رابط لينكد إن',
        'youtube_url' => 'أدخل رابط يوتيوب',
        'tiktok_url' => 'أدخل رابط تيكتوك',
        'latitude' => 'أدخل خط العرض',
        'longitude' => 'أدخل خط الطول',
    ],

    // النصوص المساعدة
    'helpers' => [
        'logo_upload' => 'تنسيق الملف - jpg، png، jpeg. حجم الصورة - الحد الأقصى 2 ميجابايت.',
        'favicon_upload' => 'تنسيق الملف - jpg، png، jpeg. حجم الصورة - الحد الأقصى 2 ميجابايت.',
        'version_unique' => 'يجب أن يكون الإصدار فريداً للمستوى المحدد.',
        'currency_auto' => 'يتم تعيين العملة تلقائياً بناءً على الدولة المختارة.',
    ],

    // رسائل التحقق
    'validation' => [
        'name_required' => 'اسم مستوى الإعداد مطلوب.',
        'level_required' => 'يرجى اختيار مستوى.',
        'version_required' => 'رقم الإصدار مطلوب.',
        'version_numeric' => 'يجب أن يكون الإصدار رقماً.',
        'version_unique' => 'هذا الإصدار موجود بالفعل للمستوى المحدد.',
        'description_required' => 'الوصف مطلوب.',
        'description_max' => 'لا يمكن أن يتجاوز الوصف 100 حرف.',
        'business_name_required' => 'اسم العمل مطلوب.',
        'business_address_required' => 'عنوان العمل مطلوب.',
        'contact_number_required' => 'رقم الاتصال مطلوب.',
        'contact_email_required' => 'البريد الإلكتروني للاتصال مطلوب.',
        'contact_email_valid' => 'يرجى إدخال عنوان بريد إلكتروني صحيح.',
        'support_number_required' => 'رقم الدعم مطلوب.',
        'support_email_required' => 'بريد الدعم الإلكتروني مطلوب.',
        'trade_licence_required' => 'رقم الرخصة التجارية مطلوب.',
        'copyright_text_required' => 'نص حقوق الطبع والنشر مطلوب.',
        'logo_required' => 'شعار رأس الموقع مطلوب.',
        'favicon_required' => 'أيقونة الموقع المفضلة مطلوبة.',
        'privacy_policy_required' => 'محتوى سياسة الخصوصية مطلوب.',
        'legal_required' => 'محتوى الشروط القانونية مطلوب.',
    ],

    // رسائل الحالة
    'messages' => [
        'created_successfully' => 'تم إنشاء مستوى الإعداد بنجاح.',
        'updated_successfully' => 'تم تحديث مستوى الإعداد بنجاح.',
        'deleted_successfully' => 'تم حذف مستوى الإعداد بنجاح.',
        'country_currency_updated' => 'تم تحديث العملة بناءً على الدولة المختارة.',
    ],

    // إعدادات الجدول
    'table' => [
        'columns' => [
            'name' => 'الاسم',
            'description' => 'الوصف',
            'level' => 'المستوى',
            'version' => 'الإصدار',
            'created_at' => 'تاريخ الإنشاء',
            'updated_at' => 'تاريخ التحديث',
            'deleted_at' => 'تاريخ الحذف',
        ],
        'filters' => [
            'trashed' => 'السجلات المحذوفة',
            'all' => 'جميع السجلات',
            'only_trashed' => 'المحذوفة فقط',
            'without_trashed' => 'بدون المحذوفة',
        ],
        'actions' => [
            'edit' => 'تعديل',
            'delete' => 'حذف',
            'restore' => 'استعادة',
            'force_delete' => 'حذف نهائي',
            'bulk_delete' => 'حذف المحدد',
            'bulk_restore' => 'استعادة المحدد',
            'bulk_force_delete' => 'حذف نهائي للمحدد',
        ],
        'empty_state' => [
            'heading' => 'لا توجد مستويات إعدادات',
            'description' => 'قم بإنشاء أول مستوى إعداد للبدء.',
            'create_button' => 'إنشاء مستوى إعداد',
        ],
        'search_placeholder' => 'البحث في مستويات الإعدادات...',
        'pagination' => [
            'previous' => 'السابق',
            'next' => 'التالي',
            'showing' => 'عرض',
            'to' => 'إلى',
            'of' => 'من',
            'results' => 'نتيجة',
        ],
    ],

    // المصطلحات العامة
    'general' => [
        'required_field' => 'حقل مطلوب',
        'optional_field' => 'حقل اختياري',
        'select_option' => 'اختر خياراً',
        'no_options_available' => 'لا توجد خيارات متاحة',
        'loading' => 'جاري التحميل...',
        'save' => 'حفظ',
        'cancel' => 'إلغاء',
        'edit' => 'تعديل',
        'delete' => 'حذف',
        'create_new' => 'إنشاء مستوى إعداد جديد',
        'confirm_delete' => 'هل أنت متأكد من حذف مستوى الإعداد هذا؟',
        'confirm_force_delete' => 'هل أنت متأكد من الحذف النهائي لمستوى الإعداد هذا؟',
        'confirm_restore' => 'هل أنت متأكد من استعادة مستوى الإعداد هذا؟',
        'bulk_actions' => 'إجراءات جماعية',
        'select_all' => 'تحديد الكل',
        'deselect_all' => 'إلغاء تحديد الكل',
    ],

    'navigation' => [
        'label' => 'الإعدادات',
        'group' => 'الإعدادات',
        'model' => 'مستوى إعدادات',
        'plural-model' => 'مستويات الإعدادات',
    ],
];
