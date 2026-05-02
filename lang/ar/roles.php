<?php

return [
    // Form translations
    'form' => [
        'title' => 'معلومات الدور',
        'description' => 'حدد تفاصيل الدور وقم بتعيين الصلاحيات للتحكم في وصول المستخدمين وقدراتهم.',
        'permissions_title' => 'إدارة الصلاحيات',
        'permissions_description' => 'اختر الصلاحيات المحددة لمنحها لهذا الدور. المستخدمون المعينون لهذا الدور سيرثون هذه الصلاحيات.',
        'summary_title' => 'ملخص الدور',
        'summary_description' => 'راجع إعداد الدور قبل الحفظ.',

        'sections' => [
            'basic_info' => 'المعلومات الأساسية',
            'permissions' => 'الصلاحيات',
            'summary' => 'الملخص',
        ],

        'fields' => [
            'guard_name' => [
                'label' => 'نوع الحارس',
                'placeholder' => 'اختر نوع الحارس',
                'helper_text' => 'اختر نوع الحارس لهذا الدور. لا يمكن تغييره بعد تعيين المستخدمين.',
                'options' => [
                    'web' => 'ويب',
                    'api' => 'API',
                ],
            ],
            'name' => [
                'label' => 'اسم الدور',
                'placeholder' => 'أدخل اسم الدور (مثال: admin، editor)',
                'helper_text' => 'استخدم الأحرف الصغيرة والأرقام والشرطات السفلية فقط.',
                'required' => 'اسم الدور مطلوب',
                'unique' => 'اسم الدور هذا مستخدم بالفعل',
            ],
            'description' => [
                'label' => 'الوصف',
                'placeholder' => 'أدخل وصفاً مختصراً لهذا الدور...',
                'helper_text' => 'وصف اختياري لشرح الغرض من هذا الدور.',
            ],
            'users' => [
                'label' => 'المستخدمون المعينون',
                'placeholder' => 'ابحث واختر المستخدمين لتعيينهم لهذا الدور',
                'helper_text' => 'المستخدمون المعينون لهذا الدور سيرثون جميع الصلاحيات المحددة.',
                'search_placeholder' => 'البحث عن المستخدمين بالاسم أو البريد الإلكتروني...',
            ],
            'permissions' => [
                'label' => 'الصلاحيات',
                'search_placeholder' => 'البحث في الصلاحيات...',
                'no_results' => 'لم يتم العثور على صلاحيات تطابق بحثك.',
                'helper_text' => 'اختر الصلاحيات التي يجب أن يمتلكها المستخدمون بهذا الدور.',
                'select_all' => 'تحديد جميع الصلاحيات',
                'deselect_all' => 'إلغاء تحديد جميع الصلاحيات',
            ],
        ],

        'summary' => [
            'unnamed_role' => 'دور بدون اسم',
            'no_guard' => 'لم يتم اختيار حارس',
            'content' => 'الدور ":name" (:guard) له :users مستخدمين معينين و :permissions صلاحيات ممنوحة.',
        ],

        'messages' => [
            'created' => 'تم إنشاء الدور بنجاح',
            'updated' => 'تم تحديث الدور بنجاح',
            'deleted' => 'تم حذف الدور بنجاح',
        ],
    ],

    // Table translations
    'table' => [
        'columns' => [
            'name' => 'الاسم',
            'type' => 'النوع',
            'permissions' => 'الصلاحيات',
            'assigned_users' => 'المستخدمون المعينون',
            'created_at' => 'تاريخ الإنشاء',
            'updated_at' => 'تاريخ التحديث',
            'created_by' => 'تم الإنشاء بواسطة',
        ],

        'descriptions' => [
            'no_description' => 'لا يوجد وصف',
            'system_created' => 'تم إنشاؤه من النظام',
        ],

        'tooltips' => [
            'permissions' => 'هذا الدور يحتوي على :count صلاحية/صلاحيات',
            'users' => 'هذا الدور معين لـ :count مستخدم/مستخدمين',
        ],

        'badges' => [
            'guard_types' => [
                'web' => 'ويب',
                'api' => 'API',
            ],
        ],

        'actions' => [
            'edit' => 'تعديل الدور',
            'delete' => 'حذف الدور',
            'view' => 'عرض الدور',
            'duplicate' => 'تكرار الدور',
            'bulk_delete' => 'حذف الأدوار المحددة',
        ],

        'confirmations' => [
            'delete' => [
                'title' => 'حذف الدور',
                'message' => 'هل أنت متأكد من أنك تريد حذف هذا الدور؟',
                'warning' => 'هذا الإجراء لا يمكن التراجع عنه. المستخدمون المعينون لهذا الدور سيفقدون هذه الصلاحيات.',
            ],
            'bulk_delete' => [
                'title' => 'حذف الأدوار المحددة',
                'message' => 'هل أنت متأكد من أنك تريد حذف الأدوار المحددة؟',
                'warning' => 'هذا سيؤثر على جميع المستخدمين المعينين حالياً لهذه الأدوار.',
            ],
        ],

        'empty_state' => [
            'heading' => 'لا توجد أدوار',
            'description' => 'أنشئ أول دور لك لبدء إدارة صلاحيات المستخدمين.',
            'create_button' => 'إنشاء دور',
        ],

        'filters' => [
            'guard_type' => 'نوع الحارس',
            'has_users' => 'له مستخدمون معينون',
            'has_permissions' => 'له صلاحيات',
            'created_date' => 'تاريخ الإنشاء',
        ],
    ],

    // Navigation
    'navigation' => [
        'label' => 'الأدوار',
        'group' => 'إدارة المستخدمين',
        'model' => 'دور',
        'plural-model' => 'الأدوار',
    ],

    // Breadcrumbs
    'breadcrumbs' => [
        'index' => 'الأدوار',
        'create' => 'إنشاء دور',
        'edit' => 'تعديل الدور',
        'view' => 'عرض الدور',
    ],

    // Status and general
    'status' => [
        'active' => 'نشط',
        'inactive' => 'غير نشط',
        'system' => 'دور النظام',
        'custom' => 'دور مخصص',
    ],

    'notifications' => [
        'created' => 'تم إنشاء الدور بنجاح!',
        'updated' => 'تم تحديث الدور بنجاح!',
        'deleted' => 'تم حذف الدور بنجاح!',
        'bulk_deleted' => 'تم حذف الأدوار المحددة.',
        'users_assigned' => 'تم تعيين المستخدمين لهذا الدور.',
        'permissions_updated' => 'تم تحديث صلاحيات الدور.',
        'error' => 'حدث خطأ. يرجى المحاولة مرة أخرى.',
    ],

    // Validation
    'validation' => [
        'name_required' => 'اسم الدور مطلوب.',
        'name_unique' => 'اسم الدور هذا مستخدم بالفعل.',
        'name_format' => 'اسم الدور يجب أن يحتوي على أحرف وأرقام وشرطات سفلية فقط.',
        'guard_required' => 'يرجى اختيار نوع الحارس.',
        'description_max' => 'الوصف لا يمكن أن يتجاوز 500 حرف.',
        'users_exists' => 'بعض المستخدمين المحددين غير موجودين.',
        'permissions_exists' => 'بعض الصلاحيات المحددة غير موجودة.',
    ],

    // Legacy field translations (for backward compatibility)
    'fields' => [
        'guard_name' => 'اسم الحارس',
        'name' => 'اسم الدور',
        'description' => 'الوصف',
        'users' => 'المستخدمون',
        'permissions' => 'الصلاحيات',
    ],
];
