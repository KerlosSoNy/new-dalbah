<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get Article categories
        $articleCategories = Category::where('type', 'article')->get()->keyBy('slug');

        $articles = [
            // Lifestyle: Core Woodworking Article
            [
                'title_en' => 'Essential Woodworking: A Practical Guide for 2024',
                'title_ar' => 'أساسيات النجارة: دليل عملي لعام 2024',
                'short_description_en' => 'From hand tools to finishing, learn the core carpentry skills to build beautiful and durable wood projects at home.',
                'short_description_ar' => 'من الأدوات اليدوية إلى التشطيب، تعلّم مهارات النجارة الأساسية لصناعة مشاريع خشبية جميلة ومتينة في المنزل.',
                'author_en' => 'Omar Hassan',
                'author_ar' => 'عمر حسن',
                'slug' => 'essential-woodworking-guide-2024',
                'content' => json_encode([
                    [
                        'language' => 'en',
                        'content_details' => [
                            [
                                'type' => 'title',
                                'data' => [
                                    'title' => 'Start Your Carpentry Journey'
                                ]
                            ],
                            [
                                'type' => 'text',
                                'data' => [
                                    'text' => 'Woodworking blends craft and precision. This guide covers wood selection, measuring and marking, cutting, joinery, sanding, and finishing—everything you need to build confidently.'
                                ]
                            ],
                            [
                                'type' => 'list',
                                'data' => [
                                    'items' => [
                                        'Choose stable hardwoods like oak, ash, and beech for durability',
                                        'Use sharp chisels, a reliable hand plane, and a square for accuracy',
                                        'Practice classic joints: dovetail, mortise-and-tenon, and lap joints',
                                        'Sand progressively (120→180→220) for a smooth surface',
                                        'Finish with oil, shellac, or polyurethane based on use and look'
                                    ]
                                ]
                            ],
                            [
                                'type' => 'quote',
                                'data' => [
                                    'quote' => 'Measure twice, cut once—precision is the heart of carpentry.',
                                    'author' => 'Omar Hassan'
                                ]
                            ]
                        ]
                    ],
                    [
                        'language' => 'ar',
                        'content_details' => [
                            [
                                'type' => 'title',
                                'data' => [
                                    'title' => 'ابدأ رحلتك في النجارة'
                                ]
                            ],
                            [
                                'type' => 'text',
                                'data' => [
                                    'text' => 'تمزج النجارة بين الحرفة والدقة. يغطي هذا الدليل اختيار الأخشاب، القياس والتعليم، القطع، الوصلات، الصنفرة، والتشطيب—كل ما تحتاجه للبناء بثقة.'
                                ]
                            ],
                            [
                                'type' => 'list',
                                'data' => [
                                    'items' => [
                                        'اختر الأخشاب الصلبة مثل السنديان والزان للمتانة',
                                        'استخدم أزاميل حادة ومكشطة جيدة ومثلث قياس للدقة',
                                        'تدرّب على الوصلات الكلاسيكية: تعاشيق ذيل الحمامة واللسان والمورتر',
                                        'قم بالصنفرة تدريجياً (120→180→220) لسطح ناعم',
                                        'اختر التشطيب المناسب: زيت، شيلاك، أو بولي يوريثان'
                                    ]
                                ]
                            ],
                            [
                                'type' => 'quote',
                                'data' => [
                                    'quote' => 'قِس مرتين واقطع مرة—الدقة هي قلب النجارة.',
                                    'author' => 'عمر حسن'
                                ]
                            ]
                        ]
                    ]
                ]),
                'category_id' => $articleCategories['lifestyle']->id,
                'is_active' => true,
                'is_featured' => true,
                'is_popular' => true,
                'reading_time' => 8,
                'views' => 980,
                'published_at' => now()->subDays(4),
            ],

            // Technology: CNC and Modern Tools in Woodworking
            [
                'title_en' => 'CNC and Power Tools: Modern Technology in Woodworking',
                'title_ar' => 'التحكم الرقمي والأدوات الكهربائية: التكنولوجيا الحديثة في النجارة',
                'short_description_en' => 'How CNC routers, laser cutters, and precision power tools are transforming carpentry workflows.',
                'short_description_ar' => 'كيف تغيّر ماكينات CNC والليزر والأدوات الكهربائية الدقيقة سير عمل النجار.',
                'author_en' => 'Lina Farouk',
                'author_ar' => 'لينا فاروق',
                'slug' => 'cnc-power-tools-in-woodworking',
                'content' => json_encode([
                    [
                        'language' => 'en',
                        'content_details' => [
                            [
                                'type' => 'title',
                                'data' => [
                                    'title' => 'Precision Meets Craft'
                                ]
                            ],
                            [
                                'type' => 'text',
                                'data' => [
                                    'text' => 'CNC routers automate repetitive cuts and complex patterns, while track saws and routers boost accuracy. Smart dust collection improves safety and air quality.'
                                ]
                            ],
                            [
                                'type' => 'list',
                                'data' => [
                                    'items' => [
                                        'CNC for repeatable cabinet parts and inlays',
                                        'Laser cutting for fine engraving and templates',
                                        'Digital calipers for reliable measurements',
                                        'HEPA dust extraction for cleaner shops'
                                    ]
                                ]
                            ]
                        ]
                    ],
                    [
                        'language' => 'ar',
                        'content_details' => [
                            [
                                'type' => 'title',
                                'data' => [
                                    'title' => 'الدقة تلتقي بالحرفة'
                                ]
                            ],
                            [
                                'type' => 'text',
                                'data' => [
                                    'text' => 'تؤتمت ماكينات CNC عمليات القطع المتكررة والأنماط المعقدة، بينما تزيد المناشير الموجهة والراوترات من الدقة. كما تحسّن أنظمة شفط الغبار الذكية السلامة وجودة الهواء.'
                                ]
                            ],
                            [
                                'type' => 'list',
                                'data' => [
                                    'items' => [
                                        'استخدام CNC لأجزاء الخزائن المتكررة والزخارف',
                                        'الليزر للنقش الدقيق وصناعة القوالب',
                                        'مقاييس رقمية لقياسات موثوقة',
                                        'استخلاص غبار HEPA لورش أنظف'
                                    ]
                                ]
                            ]
                        ]
                    ]
                ]),
                'category_id' => $articleCategories['technology']->id,
                'is_active' => true,
                'is_featured' => false,
                'is_popular' => true,
                'reading_time' => 7,
                'views' => 740,
                'published_at' => now()->subDays(7),
            ],

            // Business: Starting a Small Carpentry Shop
            [
                'title_en' => 'Start and Grow Your Carpentry Business',
                'title_ar' => 'ابدأ ونمِ مشروع النجارة الخاص بك',
                'short_description_en' => 'Pricing, marketing, workflow, and client management for small woodworking shops.',
                'short_description_ar' => 'التسعير، التسويق، سير العمل، وإدارة العملاء لورش النجارة الصغيرة.',
                'author_en' => 'Noura Kamal',
                'author_ar' => 'نورة كمال',
                'slug' => 'start-carpentry-business',
                'content' => json_encode([
                    [
                        'language' => 'en',
                        'content_details' => [
                            [
                                'type' => 'title',
                                'data' => [
                                    'title' => 'From Hobby to Shop'
                                ]
                            ],
                            [
                                'type' => 'text',
                                'data' => [
                                    'text' => 'Define your niche—custom furniture, cabinetry, or installations. Build a repeatable quote template and schedule for design, milling, assembly, and finish.'
                                ]
                            ],
                            [
                                'type' => 'list',
                                'data' => [
                                    'items' => [
                                        'Calculate material and labor costs with a clear margin',
                                        'Showcase projects via social platforms and a simple site',
                                        'Use contracts and change-orders to control scope',
                                        'Ask for testimonials to drive referrals'
                                    ]
                                ]
                            ]
                        ]
                    ],
                    [
                        'language' => 'ar',
                        'content_details' => [
                            [
                                'type' => 'title',
                                'data' => [
                                    'title' => 'من الهواية إلى الورشة'
                                ]
                            ],
                            [
                                'type' => 'text',
                                'data' => [
                                    'text' => 'حدّد تخصّصك—أثاث مخصص أو خزائن أو أعمال تركيب. أنشئ قالب تسعير وجدولاً متكرراً للتصميم والقطع والتجميع والتشطيب.'
                                ]
                            ],
                            [
                                'type' => 'list',
                                'data' => [
                                    'items' => [
                                        'احسب تكاليف المواد والعمالة مع هامش واضح',
                                        'اعرض المشاريع عبر المنصات الاجتماعية وموقع بسيط',
                                        'استخدم العقود وأوامر التغيير لضبط نطاق العمل',
                                        'اطلب آراء العملاء لزيادة الإحالات'
                                    ]
                                ]
                            ]
                        ]
                    ]
                ]),
                'category_id' => $articleCategories['business']->id,
                'is_active' => true,
                'is_featured' => false,
                'is_popular' => false,
                'reading_time' => 6,
                'views' => 420,
                'published_at' => now()->subDays(9),
            ],

            // Health & Wellness: Safety and Ergonomics
            [
                'title_en' => 'Woodshop Safety and Ergonomics for Carpenters',
                'title_ar' => 'السلامة والإرجونومكس في ورش النجارة',
                'short_description_en' => 'Protect your lungs, hearing, and joints with proper PPE, dust control, and ergonomics.',
                'short_description_ar' => 'احمِ رئتيك وسمعك ومفاصلك عبر معدات الوقاية، التحكم بالغبار، والإرجونومكس.',
                'author_en' => 'Dr. Hadi Saleh',
                'author_ar' => 'د. هادي صالح',
                'slug' => 'woodshop-safety-ergonomics',
                'content' => json_encode([
                    [
                        'language' => 'en',
                        'content_details' => [
                            [
                                'type' => 'title',
                                'data' => [
                                    'title' => 'Work Safer, Build Longer'
                                ]
                            ],
                            [
                                'type' => 'list',
                                'data' => [
                                    'items' => [
                                        'Wear P100 respirators when sanding and cutting MDF',
                                        'Use hearing protection above 85 dB tools',
                                        'Set bench height to keep wrists neutral',
                                        'Lift with legs; use carts for sheet goods'
                                    ]
                                ]
                            ]
                        ]
                    ],
                    [
                        'language' => 'ar',
                        'content_details' => [
                            [
                                'type' => 'title',
                                'data' => [
                                    'title' => 'اعمل بأمان وابنِ لوقت أطول'
                                ]
                            ],
                            [
                                'type' => 'list',
                                'data' => [
                                    'items' => [
                                        'ارتدِ مرشّح P100 عند الصنفرة وقطع MDF',
                                        'استخدم حماية السمع مع الأدوات التي تتجاوز 85 ديسيبل',
                                        'اضبط ارتفاع الطاولة لإبقاء الرسغين بوضعية طبيعية',
                                        'ارفع باستخدام الساقين؛ واستخدم عربات للألواح الكبيرة'
                                    ]
                                ]
                            ]
                        ]
                    ]
                ]),
                'category_id' => $articleCategories['health-wellness']->id,
                'is_active' => true,
                'is_featured' => false,
                'is_popular' => false,
                'reading_time' => 5,
                'views' => 360,
                'published_at' => now()->subDays(11),
            ],

            // Education: Joinery Fundamentals
            [
                'title_en' => 'Joinery Fundamentals: Strong Wooden Joints Explained',
                'title_ar' => 'أساسيات الوصلات الخشبية: شرح لأقوى الوصلات',
                'short_description_en' => 'Understand when to use dovetails, mortise-and-tenon, dowels, biscuits, and pocket screws.',
                'short_description_ar' => 'تعرّف متى تستخدم تعاشيق ذيل الحمامة واللسان والمورتر والمسامير المخفية وغيرها.',
                'author_en' => 'Maha Qassem',
                'author_ar' => 'مها قاسم',
                'slug' => 'joinery-fundamentals-strong-joints',
                'content' => json_encode([
                    [
                        'language' => 'en',
                        'content_details' => [
                            [
                                'type' => 'title',
                                'data' => [
                                    'title' => 'Build to Last'
                                ]
                            ],
                            [
                                'type' => 'text',
                                'data' => [
                                    'text' => 'Joint choice affects strength and appearance. Hand-cut dovetails shine in drawers; mortise-and-tenon excels in frames; pocket screws are fast for face frames.'
                                ]
                            ]
                        ]
                    ],
                    [
                        'language' => 'ar',
                        'content_details' => [
                            [
                                'type' => 'title',
                                'data' => [
                                    'title' => 'ابنِ ليستمر طويلاً'
                                ]
                            ],
                            [
                                'type' => 'text',
                                'data' => [
                                    'text' => 'اختيار الوصلة يؤثر على القوة والمظهر. تعاشيق ذيل الحمامة مثالية للأدراج؛ واللسان والمورتر مميز في الإطارات؛ ومسامير الجيب سريعة لإطارات الواجهات.'
                                ]
                            ]
                        ]
                    ]
                ]),
                'category_id' => $articleCategories['education']->id,
                'is_active' => true,
                'is_featured' => true,
                'is_popular' => true,
                'reading_time' => 9,
                'views' => 880,
                'published_at' => now()->subDays(6),
            ],

            // Technology: 3D Printing in Woodworking
            [
                'title_en' => '3D Printing Jigs and Templates for Woodworking',
                'title_ar' => 'طباعة قوالب وأدلة ثلاثية الأبعاد للنجارة',
                'short_description_en' => 'Create custom jigs, templates, and fixtures using 3D printing to enhance precision and repeatability in woodworking projects.',
                'short_description_ar' => 'اصنع قوالب وأدلة وتركيبات مخصصة باستخدام الطباعة ثلاثية الأبعاد لتحسين الدقة والتكرار في مشاريع النجارة.',
                'author_en' => 'Ahmed Khalil',
                'author_ar' => 'أحمد خليل',
                'slug' => '3d-printing-jigs-templates-woodworking',
                'content' => json_encode([
                    [
                        'language' => 'en',
                        'content_details' => [
                            [
                                'type' => 'title',
                                'data' => [
                                    'title' => 'Precision Through Innovation'
                                ]
                            ],
                            [
                                'type' => 'text',
                                'data' => [
                                    'text' => '3D printing revolutionizes woodworking by enabling custom jigs and templates that would be difficult or expensive to create traditionally. From router guides to clamping solutions, printed accessories enhance accuracy and workflow efficiency.'
                                ]
                            ],
                            [
                                'type' => 'list',
                                'data' => [
                                    'items' => [
                                        'Router templates for consistent edge profiles',
                                        'Drilling guides for perfect hole placement',
                                        'Clamping jigs for complex assemblies',
                                        'Measuring aids and marking gauges',
                                        'Dust collection adapters for various tools'
                                    ]
                                ]
                            ],
                            [
                                'type' => 'quote',
                                'data' => [
                                    'quote' => '3D printing bridges the gap between digital design and physical precision in woodworking.',
                                    'author' => 'Ahmed Khalil'
                                ]
                            ]
                        ]
                    ],
                    [
                        'language' => 'ar',
                        'content_details' => [
                            [
                                'type' => 'title',
                                'data' => [
                                    'title' => 'الدقة من خلال الابتكار'
                                ]
                            ],
                            [
                                'type' => 'text',
                                'data' => [
                                    'text' => 'تحدث الطباعة ثلاثية الأبعاد ثورة في النجارة من خلال تمكين إنشاء قوالب وأدلة مخصصة يصعب أو يكلف إنشاؤها بالطرق التقليدية. من أدلة الراوتر إلى حلول التثبيت، تحسن الإكسسوارات المطبوعة الدقة وكفاءة سير العمل.'
                                ]
                            ],
                            [
                                'type' => 'list',
                                'data' => [
                                    'items' => [
                                        'قوالب راوتر للحواف المتسقة',
                                        'أدلة حفر لوضع الثقوب المثالي',
                                        'قوالب تثبيت للتجميعات المعقدة',
                                        'أدوات قياس وأدلة علامات',
                                        'محولات شفط الغبار للأدوات المختلفة'
                                    ]
                                ]
                            ],
                            [
                                'type' => 'quote',
                                'data' => [
                                    'quote' => 'الطباعة ثلاثية الأبعاد تربط بين التصميم الرقمي والدقة المادية في النجارة.',
                                    'author' => 'أحمد خليل'
                                ]
                            ]
                        ]
                    ]
                ]),
                'category_id' => $articleCategories['technology']->id,
                'is_active' => true,
                'is_featured' => false,
                'is_popular' => false,
                'reading_time' => 6,
                'views' => 320,
                'published_at' => now()->subDays(12),
            ],

            // Technology: Smart Workshop Automation
            [
                'title_en' => 'Smart Workshop: IoT and Automation in Modern Woodworking',
                'title_ar' => 'الورشة الذكية: إنترنت الأشياء والأتمتة في النجارة الحديثة',
                'short_description_en' => 'Integrate smart sensors, automated dust collection, and connected tools to create an efficient, safe, and intelligent workshop environment.',
                'short_description_ar' => 'ادمج المستشعرات الذكية وشفط الغبار الآلي والأدوات المتصلة لإنشاء بيئة ورشة فعالة وآمنة وذكية.',
                'author_en' => 'Yara Mansour',
                'author_ar' => 'يارا منصور',
                'slug' => 'smart-workshop-iot-automation-woodworking',
                'content' => json_encode([
                    [
                        'language' => 'en',
                        'content_details' => [
                            [
                                'type' => 'title',
                                'data' => [
                                    'title' => 'The Connected Workshop'
                                ]
                            ],
                            [
                                'type' => 'text',
                                'data' => [
                                    'text' => 'Smart workshops use IoT sensors to monitor air quality, humidity, and tool usage. Automated dust collection systems activate when tools start, while smart lighting adjusts based on work areas and time of day.'
                                ]
                            ],
                            [
                                'type' => 'list',
                                'data' => [
                                    'items' => [
                                        'Air quality sensors with automatic dust collection triggers',
                                        'Smart lighting systems with motion detection',
                                        'Tool usage tracking and maintenance reminders',
                                        'Temperature and humidity monitoring for wood storage',
                                        'Mobile app control for workshop systems'
                                    ]
                                ]
                            ]
                        ]
                    ],
                    [
                        'language' => 'ar',
                        'content_details' => [
                            [
                                'type' => 'title',
                                'data' => [
                                    'title' => 'الورشة المتصلة'
                                ]
                            ],
                            [
                                'type' => 'text',
                                'data' => [
                                    'text' => 'تستخدم الورش الذكية مستشعرات إنترنت الأشياء لمراقبة جودة الهواء والرطوبة واستخدام الأدوات. أنظمة شفط الغبار الآلية تنشط عند بدء تشغيل الأدوات، بينما الإضاءة الذكية تتكيف حسب مناطق العمل ووقت اليوم.'
                                ]
                            ],
                            [
                                'type' => 'list',
                                'data' => [
                                    'items' => [
                                        'مستشعرات جودة الهواء مع محفزات شفط الغبار التلقائية',
                                        'أنظمة إضاءة ذكية مع كشف الحركة',
                                        'تتبع استخدام الأدوات وتذكيرات الصيانة',
                                        'مراقبة الحرارة والرطوبة لتخزين الأخشاب',
                                        'تحكم عبر تطبيق الهاتف لأنظمة الورشة'
                                    ]
                                ]
                            ]
                        ]
                    ]
                ]),
                'category_id' => $articleCategories['technology']->id,
                'is_active' => true,
                'is_featured' => true,
                'is_popular' => false,
                'reading_time' => 8,
                'views' => 450,
                'published_at' => now()->subDays(15),
            ],

            // Business: Pricing Strategies for Woodworking
            [
                'title_en' => 'Pricing Strategies for Custom Woodworking Projects',
                'title_ar' => 'استراتيجيات التسعير لمشاريع النجارة المخصصة',
                'short_description_en' => 'Learn how to calculate fair pricing, handle material costs, and create profitable quotes for custom furniture and woodworking projects.',
                'short_description_ar' => 'تعلّم كيفية حساب التسعير العادل، إدارة تكاليف المواد، وإنشاء عروض أسعار مربحة لمشاريع الأثاث والنجارة المخصصة.',
                'author_en' => 'Khalid Al-Rashid',
                'author_ar' => 'خالد الراشد',
                'slug' => 'pricing-strategies-custom-woodworking',
                'content' => json_encode([
                    [
                        'language' => 'en',
                        'content_details' => [
                            [
                                'type' => 'title',
                                'data' => [
                                    'title' => 'Value Your Craft'
                                ]
                            ],
                            [
                                'type' => 'text',
                                'data' => [
                                    'text' => 'Pricing custom woodworking requires balancing material costs, labor hours, overhead, and profit margins. Consider complexity, client expectations, and market positioning when setting rates.'
                                ]
                            ],
                            [
                                'type' => 'list',
                                'data' => [
                                    'items' => [
                                        'Calculate material costs with 10-15% waste factor',
                                        'Track actual labor hours for accurate pricing',
                                        'Include shop overhead (rent, utilities, tools)',
                                        'Add 20-30% profit margin for sustainability',
                                        'Factor in design time and client consultations'
                                    ]
                                ]
                            ],
                            [
                                'type' => 'quote',
                                'data' => [
                                    'quote' => 'Your time and skill have value—price accordingly to build a sustainable business.',
                                    'author' => 'Khalid Al-Rashid'
                                ]
                            ]
                        ]
                    ],
                    [
                        'language' => 'ar',
                        'content_details' => [
                            [
                                'type' => 'title',
                                'data' => [
                                    'title' => 'قدر حرفتك'
                                ]
                            ],
                            [
                                'type' => 'text',
                                'data' => [
                                    'text' => 'تسعير النجارة المخصصة يتطلب موازنة تكاليف المواد وساعات العمل والنفقات العامة والهوامش الربحية. ضع في الاعتبار التعقيد وتوقعات العميل وموضع السوق عند تحديد الأسعار.'
                                ]
                            ],
                            [
                                'type' => 'list',
                                'data' => [
                                    'items' => [
                                        'احسب تكاليف المواد مع عامل هدر 10-15%',
                                        'تتبع ساعات العمل الفعلية للتسعير الدقيق',
                                        'أدرج النفقات العامة للورشة (إيجار، مرافق، أدوات)',
                                        'أضف هامش ربح 20-30% للاستدامة',
                                        'ضع في الاعتبار وقت التصميم واستشارات العملاء'
                                    ]
                                ]
                            ],
                            [
                                'type' => 'quote',
                                'data' => [
                                    'quote' => 'وقتك ومهارتك لهما قيمة—سعر بناءً على ذلك لبناء عمل مستدام.',
                                    'author' => 'خالد الراشد'
                                ]
                            ]
                        ]
                    ]
                ]),
                'category_id' => $articleCategories['business']->id,
                'is_active' => true,
                'is_featured' => true,
                'is_popular' => false,
                'reading_time' => 7,
                'views' => 580,
                'published_at' => now()->subDays(18),
            ],

            // Business: Marketing for Woodworkers
            [
                'title_en' => 'Digital Marketing for Woodworking Businesses',
                'title_ar' => 'التسويق الرقمي لأعمال النجارة',
                'short_description_en' => 'Build your online presence, showcase projects effectively, and attract clients through social media, websites, and digital marketing strategies.',
                'short_description_ar' => 'ابني حضورك الرقمي، اعرض مشاريعك بفعالية، وجذب العملاء عبر وسائل التواصل الاجتماعي والمواقع الإلكترونية واستراتيجيات التسويق الرقمي.',
                'author_en' => 'Fatima Al-Zahra',
                'author_ar' => 'فاطمة الزهراء',
                'slug' => 'digital-marketing-woodworking-businesses',
                'content' => json_encode([
                    [
                        'language' => 'en',
                        'content_details' => [
                            [
                                'type' => 'title',
                                'data' => [
                                    'title' => 'Showcase Your Craft Online'
                                ]
                            ],
                            [
                                'type' => 'text',
                                'data' => [
                                    'text' => 'Effective digital marketing for woodworkers focuses on visual storytelling, before-and-after photos, and engaging content that demonstrates skill and attention to detail.'
                                ]
                            ],
                            [
                                'type' => 'list',
                                'data' => [
                                    'items' => [
                                        'Instagram and Pinterest for project showcases',
                                        'YouTube tutorials and process videos',
                                        'Professional website with portfolio gallery',
                                        'Google My Business for local visibility',
                                        'Email newsletters with project updates'
                                    ]
                                ]
                            ]
                        ]
                    ],
                    [
                        'language' => 'ar',
                        'content_details' => [
                            [
                                'type' => 'title',
                                'data' => [
                                    'title' => 'اعرض حرفتك على الإنترنت'
                                ]
                            ],
                            [
                                'type' => 'text',
                                'data' => [
                                    'text' => 'التسويق الرقمي الفعال للنجارين يركز على السرد البصري، صور قبل وبعد، ومحتوى جذاب يظهر المهارة والاهتمام بالتفاصيل.'
                                ]
                            ],
                            [
                                'type' => 'list',
                                'data' => [
                                    'items' => [
                                        'إنستغرام وبينتيريست لعرض المشاريع',
                                        'دروس يوتيوب وفيديوهات العملية',
                                        'موقع إلكتروني احترافي مع معرض أعمال',
                                        'Google My Business للظهور المحلي',
                                        'نشرات إخبارية بالبريد مع تحديثات المشاريع'
                                    ]
                                ]
                            ]
                        ]
                    ]
                ]),
                'category_id' => $articleCategories['business']->id,
                'is_active' => true,
                'is_featured' => false,
                'is_popular' => true,
                'reading_time' => 6,
                'views' => 720,
                'published_at' => now()->subDays(21),
            ],

            // Health & Wellness: Mental Health Benefits of Woodworking
            [
                'title_en' => 'Woodworking as Therapy: Mental Health Benefits of Crafting',
                'title_ar' => 'النجارة كعلاج: فوائد الحرف اليدوية للصحة النفسية',
                'short_description_en' => 'Discover how woodworking provides stress relief, mindfulness, and therapeutic benefits for mental well-being and emotional balance.',
                'short_description_ar' => 'اكتشف كيف توفر النجارة تخفيف التوتر واليقظة الذهنية والفوائد العلاجية للصحة النفسية والتوازن العاطفي.',
                'author_en' => 'Dr. Layla Hassan',
                'author_ar' => 'د. ليلى حسن',
                'slug' => 'woodworking-therapy-mental-health-benefits',
                'content' => json_encode([
                    [
                        'language' => 'en',
                        'content_details' => [
                            [
                                'type' => 'title',
                                'data' => [
                                    'title' => 'Craft Your Way to Wellness'
                                ]
                            ],
                            [
                                'type' => 'text',
                                'data' => [
                                    'text' => 'Woodworking offers unique therapeutic benefits through focused attention, creative expression, and tangible accomplishment. The rhythmic nature of hand tools and the satisfaction of creating something beautiful can significantly reduce stress and anxiety.'
                                ]
                            ],
                            [
                                'type' => 'list',
                                'data' => [
                                    'items' => [
                                        'Mindfulness through focused, repetitive motions',
                                        'Stress reduction via creative problem-solving',
                                        'Sense of accomplishment and self-worth',
                                        'Social connection through woodworking communities',
                                        'Improved concentration and attention span'
                                    ]
                                ]
                            ],
                            [
                                'type' => 'quote',
                                'data' => [
                                    'quote' => 'In woodworking, every project is a meditation—a chance to focus the mind and heal the soul.',
                                    'author' => 'Dr. Layla Hassan'
                                ]
                            ]
                        ]
                    ],
                    [
                        'language' => 'ar',
                        'content_details' => [
                            [
                                'type' => 'title',
                                'data' => [
                                    'title' => 'اصنع طريقك للعافية'
                                ]
                            ],
                            [
                                'type' => 'text',
                                'data' => [
                                    'text' => 'توفر النجارة فوائد علاجية فريدة من خلال التركيز المنتبه والتعبير الإبداعي والإنجاز الملموس. الطبيعة الإيقاعية للأدوات اليدوية والرضا من صنع شيء جميل يمكن أن يقلل بشكل كبير من التوتر والقلق.'
                                ]
                            ],
                            [
                                'type' => 'list',
                                'data' => [
                                    'items' => [
                                        'اليقظة الذهنية من خلال الحركات المتكررة المركزة',
                                        'تقليل التوتر عبر حل المشاكل الإبداعي',
                                        'شعور بالإنجاز وقيمة الذات',
                                        'التواصل الاجتماعي من خلال مجتمعات النجارة',
                                        'تحسن التركيز ومدة الانتباه'
                                    ]
                                ]
                            ],
                            [
                                'type' => 'quote',
                                'data' => [
                                    'quote' => 'في النجارة، كل مشروع تأمل—فرصة لتركيز العقل وشفاء الروح.',
                                    'author' => 'د. ليلى حسن'
                                ]
                            ]
                        ]
                    ]
                ]),
                'category_id' => $articleCategories['health-wellness']->id,
                'is_active' => true,
                'is_featured' => false,
                'is_popular' => true,
                'reading_time' => 8,
                'views' => 650,
                'published_at' => now()->subDays(24),
            ],

            // Health & Wellness: Physical Fitness for Woodworkers
            [
                'title_en' => 'Physical Fitness for Woodworkers: Strength and Endurance',
                'title_ar' => 'اللياقة البدنية للنجارين: القوة والتحمل',
                'short_description_en' => 'Maintain physical health and prevent injuries with targeted exercises, stretching routines, and ergonomic practices for woodworkers.',
                'short_description_ar' => 'حافظ على الصحة البدنية وامنع الإصابات بالتمارين المستهدفة وروتينات التمدد والممارسات الإرجونومية للنجارين.',
                'author_en' => 'Coach Samir Nasser',
                'author_ar' => 'المدرب سمير ناصر',
                'slug' => 'physical-fitness-woodworkers-strength-endurance',
                'content' => json_encode([
                    [
                        'language' => 'en',
                        'content_details' => [
                            [
                                'type' => 'title',
                                'data' => [
                                    'title' => 'Build Your Body, Build Your Craft'
                                ]
                            ],
                            [
                                'type' => 'text',
                                'data' => [
                                    'text' => 'Woodworking demands physical strength, endurance, and flexibility. Regular exercise targeting core muscles, back strength, and joint mobility can prevent injuries and improve work performance.'
                                ]
                            ],
                            [
                                'type' => 'list',
                                'data' => [
                                    'items' => [
                                        'Core strengthening for lifting and carrying',
                                        'Back exercises to prevent strain injuries',
                                        'Shoulder and arm flexibility routines',
                                        'Cardio for sustained energy during long projects',
                                        'Proper lifting techniques and posture awareness'
                                    ]
                                ]
                            ]
                        ]
                    ],
                    [
                        'language' => 'ar',
                        'content_details' => [
                            [
                                'type' => 'title',
                                'data' => [
                                    'title' => 'ابنِ جسدك، ابنِ حرفتك'
                                ]
                            ],
                            [
                                'type' => 'text',
                                'data' => [
                                    'text' => 'النجارة تتطلب قوة بدنية وتحمل ومرونة. التمارين المنتظمة المستهدفة للعضلات الأساسية وقوة الظهر ومرونة المفاصل يمكن أن تمنع الإصابات وتحسن أداء العمل.'
                                ]
                            ],
                            [
                                'type' => 'list',
                                'data' => [
                                    'items' => [
                                        'تقوية العضلات الأساسية للرفع والحمل',
                                        'تمارين الظهر لمنع إصابات الإجهاد',
                                        'روتينات مرونة الكتف والذراع',
                                        'تمارين القلب للطاقة المستدامة في المشاريع الطويلة',
                                        'تقنيات الرفع الصحيحة والوعي بالوضعية'
                                    ]
                                ]
                            ]
                        ]
                    ]
                ]),
                'category_id' => $articleCategories['health-wellness']->id,
                'is_active' => true,
                'is_featured' => true,
                'is_popular' => false,
                'reading_time' => 7,
                'views' => 480,
                'published_at' => now()->subDays(27),
            ],

            // Education: Wood Species and Selection
            [
                'title_en' => 'Understanding Wood Species: A Complete Guide to Wood Selection',
                'title_ar' => 'فهم أنواع الأخشاب: دليل شامل لاختيار الخشب',
                'short_description_en' => 'Learn about different wood species, their properties, workability, and best uses for various woodworking projects.',
                'short_description_ar' => 'تعلّم عن أنواع الأخشاب المختلفة وخصائصها وقابليتها للعمل وأفضل استخداماتها لمشاريع النجارة المتنوعة.',
                'author_en' => 'Professor Nabil Farid',
                'author_ar' => 'الأستاذ نبيل فريد',
                'slug' => 'understanding-wood-species-selection-guide',
                'content' => json_encode([
                    [
                        'language' => 'en',
                        'content_details' => [
                            [
                                'type' => 'title',
                                'data' => [
                                    'title' => 'Choose the Right Wood for Your Project'
                                ]
                            ],
                            [
                                'type' => 'text',
                                'data' => [
                                    'text' => 'Wood selection is crucial for project success. Hardwoods like oak and maple offer durability and beauty, while softwoods like pine provide affordability and ease of working. Consider grain pattern, hardness, and stability when choosing.'
                                ]
                            ],
                            [
                                'type' => 'list',
                                'data' => [
                                    'items' => [
                                        'Oak: Strong, durable, excellent for furniture',
                                        'Maple: Hard, fine grain, great for cutting boards',
                                        'Walnut: Rich color, easy to work, premium choice',
                                        'Pine: Soft, affordable, good for beginners',
                                        'Cherry: Beautiful aging, moderate hardness'
                                    ]
                                ]
                            ],
                            [
                                'type' => 'quote',
                                'data' => [
                                    'quote' => 'The right wood choice can make or break a project—understand your material before you begin.',
                                    'author' => 'Professor Nabil Farid'
                                ]
                            ]
                        ]
                    ],
                    [
                        'language' => 'ar',
                        'content_details' => [
                            [
                                'type' => 'title',
                                'data' => [
                                    'title' => 'اختر الخشب المناسب لمشروعك'
                                ]
                            ],
                            [
                                'type' => 'text',
                                'data' => [
                                    'text' => 'اختيار الخشب حاسم لنجاح المشروع. الأخشاب الصلبة مثل السنديان والقيقب توفر المتانة والجمال، بينما الأخشاب اللينة مثل الصنوبر توفر القيمة وسهولة العمل. ضع في الاعتبار نمط الحبوب والصلابة والاستقرار عند الاختيار.'
                                ]
                            ],
                            [
                                'type' => 'list',
                                'data' => [
                                    'items' => [
                                        'السنديان: قوي، متين، ممتاز للأثاث',
                                        'القيقب: صلب، حبوب ناعمة، رائع لألواح التقطيع',
                                        'الجوز: لون غني، سهل العمل، خيار ممتاز',
                                        'الصنوبر: لين، معقول السعر، جيد للمبتدئين',
                                        'الكرز: شيخوخة جميلة، صلابة متوسطة'
                                    ]
                                ]
                            ],
                            [
                                'type' => 'quote',
                                'data' => [
                                    'quote' => 'اختيار الخشب الصحيح يمكن أن ينجح أو يفشل المشروع—افهم مادتك قبل أن تبدأ.',
                                    'author' => 'الأستاذ نبيل فريد'
                                ]
                            ]
                        ]
                    ]
                ]),
                'category_id' => $articleCategories['education']->id,
                'is_active' => true,
                'is_featured' => false,
                'is_popular' => false,
                'reading_time' => 9,
                'views' => 520,
                'published_at' => now()->subDays(30),
            ],

            // Education: Hand Tools Mastery
            [
                'title_en' => 'Mastering Hand Tools: Traditional Woodworking Techniques',
                'title_ar' => 'إتقان الأدوات اليدوية: تقنيات النجارة التقليدية',
                'short_description_en' => 'Develop essential hand tool skills including chiseling, planing, sawing, and sharpening for traditional woodworking mastery.',
                'short_description_ar' => 'طوّر مهارات الأدوات اليدوية الأساسية بما في ذلك النحت والكشط والقطع والشحذ لإتقان النجارة التقليدية.',
                'author_en' => 'Master Craftsman Ibrahim',
                'author_ar' => 'الحرفي الماهر إبراهيم',
                'slug' => 'mastering-hand-tools-traditional-woodworking',
                'content' => json_encode([
                    [
                        'language' => 'en',
                        'content_details' => [
                            [
                                'type' => 'title',
                                'data' => [
                                    'title' => 'The Art of Hand Tool Work'
                                ]
                            ],
                            [
                                'type' => 'text',
                                'data' => [
                                    'text' => 'Hand tools offer precision and control that power tools cannot match. Mastering chisels, hand planes, and saws develops fundamental skills and deep understanding of wood behavior.'
                                ]
                            ],
                            [
                                'type' => 'list',
                                'data' => [
                                    'items' => [
                                        'Sharp chisels for clean, precise cuts',
                                        'Hand planes for smooth, flat surfaces',
                                        'Hand saws for accurate crosscuts and rips',
                                        'Marking and measuring tools for precision',
                                        'Sharpening stones and honing techniques'
                                    ]
                                ]
                            ]
                        ]
                    ],
                    [
                        'language' => 'ar',
                        'content_details' => [
                            [
                                'type' => 'title',
                                'data' => [
                                    'title' => 'فن العمل بالأدوات اليدوية'
                                ]
                            ],
                            [
                                'type' => 'text',
                                'data' => [
                                    'text' => 'الأدوات اليدوية توفر دقة وتحكم لا يمكن للأدوات الكهربائية أن تطابقهما. إتقان الأزاميل والمكاشط اليدوية والمناشير يطور المهارات الأساسية والفهم العميق لسلوك الخشب.'
                                ]
                            ],
                            [
                                'type' => 'list',
                                'data' => [
                                    'items' => [
                                        'أزاميل حادة للقطع النظيف والدقيق',
                                        'مكاشط يدوية للأسطح الملساء والمستوية',
                                        'مناشير يدوية للقطع العرضي والطولي الدقيق',
                                        'أدوات القياس والتعليم للدقة',
                                        'حجارة الشحذ وتقنيات الصقل'
                                    ]
                                ]
                            ]
                        ]
                    ]
                ]),
                'category_id' => $articleCategories['education']->id,
                'is_active' => true,
                'is_featured' => true,
                'is_popular' => true,
                'reading_time' => 10,
                'views' => 750,
                'published_at' => now()->subDays(33),
            ],

            // Lifestyle: Home Workshop Setup
            [
                'title_en' => 'Setting Up Your Home Workshop: Space Planning and Organization',
                'title_ar' => 'إعداد ورشة المنزل: تخطيط المساحة والتنظيم',
                'short_description_en' => 'Transform your garage, basement, or spare room into an efficient woodworking workshop with proper layout, storage, and safety considerations.',
                'short_description_ar' => 'حوّل مرآبك أو قبوك أو غرفتك الإضافية إلى ورشة نجارة فعالة مع التخطيط المناسب والتخزين واعتبارات السلامة.',
                'author_en' => 'Rania Al-Mahmoud',
                'author_ar' => 'رانيا المحمود',
                'slug' => 'home-workshop-setup-space-planning',
                'content' => json_encode([
                    [
                        'language' => 'en',
                        'content_details' => [
                            [
                                'type' => 'title',
                                'data' => [
                                    'title' => 'Create Your Perfect Workshop'
                                ]
                            ],
                            [
                                'type' => 'text',
                                'data' => [
                                    'text' => 'A well-organized workshop maximizes efficiency and safety. Plan for adequate lighting, electrical outlets, dust collection, and tool storage. Consider workflow patterns and safety zones when arranging equipment.'
                                ]
                            ],
                            [
                                'type' => 'list',
                                'data' => [
                                    'items' => [
                                        'Dedicated workbench with proper height and stability',
                                        'Adequate lighting (natural and artificial)',
                                        'Electrical outlets every 4 feet for tool access',
                                        'Dust collection system for air quality',
                                        'Tool storage with easy access and organization'
                                    ]
                                ]
                            ],
                            [
                                'type' => 'quote',
                                'data' => [
                                    'quote' => 'A well-planned workshop is the foundation of successful woodworking projects.',
                                    'author' => 'Rania Al-Mahmoud'
                                ]
                            ]
                        ]
                    ],
                    [
                        'language' => 'ar',
                        'content_details' => [
                            [
                                'type' => 'title',
                                'data' => [
                                    'title' => 'اصنع ورشتك المثالية'
                                ]
                            ],
                            [
                                'type' => 'text',
                                'data' => [
                                    'text' => 'الورشة المنظمة جيداً تزيد الكفاءة والسلامة. خطط لإضاءة كافية ومآخذ كهربائية وشفط الغبار وتخزين الأدوات. ضع في الاعتبار أنماط سير العمل ومناطق السلامة عند ترتيب المعدات.'
                                ]
                            ],
                            [
                                'type' => 'list',
                                'data' => [
                                    'items' => [
                                        'طاولة عمل مخصصة بارتفاع واستقرار مناسبين',
                                        'إضاءة كافية (طبيعية وصناعية)',
                                        'مآخذ كهربائية كل 4 أقدام لوصول الأدوات',
                                        'نظام شفط الغبار لجودة الهواء',
                                        'تخزين الأدوات مع سهولة الوصول والتنظيم'
                                    ]
                                ]
                            ],
                            [
                                'type' => 'quote',
                                'data' => [
                                    'quote' => 'الورشة المخططة جيداً هي أساس مشاريع النجارة الناجحة.',
                                    'author' => 'رانيا المحمود'
                                ]
                            ]
                        ]
                    ]
                ]),
                'category_id' => $articleCategories['lifestyle']->id,
                'is_active' => true,
                'is_featured' => false,
                'is_popular' => false,
                'reading_time' => 8,
                'views' => 420,
                'published_at' => now()->subDays(36),
            ],

            // Lifestyle: Woodworking as a Hobby
            [
                'title_en' => 'Woodworking as a Relaxing Hobby: Finding Balance and Joy',
                'title_ar' => 'النجارة كهواية مريحة: إيجاد التوازن والفرح',
                'short_description_en' => 'Discover how woodworking can become a fulfilling hobby that provides relaxation, creativity, and personal satisfaction in your daily life.',
                'short_description_ar' => 'اكتشف كيف يمكن أن تصبح النجارة هواية مُرضية توفر الاسترخاء والإبداع والرضا الشخصي في حياتك اليومية.',
                'author_en' => 'Mariam Al-Sayed',
                'author_ar' => 'مريم السيد',
                'slug' => 'woodworking-relaxing-hobby-balance-joy',
                'content' => json_encode([
                    [
                        'language' => 'en',
                        'content_details' => [
                            [
                                'type' => 'title',
                                'data' => [
                                    'title' => 'Craft Your Way to Happiness'
                                ]
                            ],
                            [
                                'type' => 'text',
                                'data' => [
                                    'text' => 'Woodworking offers a perfect escape from daily stress, providing a creative outlet and sense of accomplishment. Start with simple projects and gradually build skills while enjoying the meditative qualities of working with wood.'
                                ]
                            ],
                            [
                                'type' => 'list',
                                'data' => [
                                    'items' => [
                                        'Start with simple projects like cutting boards',
                                        'Set aside dedicated time for woodworking',
                                        'Join local woodworking groups or online communities',
                                        'Document your progress and celebrate achievements',
                                        'Share your creations with family and friends'
                                    ]
                                ]
                            ]
                        ]
                    ],
                    [
                        'language' => 'ar',
                        'content_details' => [
                            [
                                'type' => 'title',
                                'data' => [
                                    'title' => 'اصنع طريقك للسعادة'
                                ]
                            ],
                            [
                                'type' => 'text',
                                'data' => [
                                    'text' => 'توفر النجارة هروباً مثالياً من ضغوط الحياة اليومية، وتوفر منفذاً إبداعياً وشعوراً بالإنجاز. ابدأ بمشاريع بسيطة وطوّر المهارات تدريجياً بينما تستمتع بالصفات التأملية للعمل مع الخشب.'
                                ]
                            ],
                            [
                                'type' => 'list',
                                'data' => [
                                    'items' => [
                                        'ابدأ بمشاريع بسيطة مثل ألواح التقطيع',
                                        'خصص وقتاً مخصصاً للنجارة',
                                        'انضم لمجموعات النجارة المحلية أو المجتمعات الإلكترونية',
                                        'وثق تقدمك واحتفل بالإنجازات',
                                        'شارك إبداعاتك مع العائلة والأصدقاء'
                                    ]
                                ]
                            ]
                        ]
                    ]
                ]),
                'category_id' => $articleCategories['lifestyle']->id,
                'is_active' => true,
                'is_featured' => true,
                'is_popular' => true,
                'reading_time' => 7,
                'views' => 680,
                'published_at' => now()->subDays(39),
            ],
        ];

        DB::table('articles')->insert($articles);

        $articles = Article::all();
        foreach ($articles as $article) {
            $article->transformed_content = $article->generateTransformedContent();
            $article->save();
        }

        $this->command->info('Demo articles created successfully!');
        $this->command->info('Created 15 woodworking articles (3 per category) across Technology, Business, Health & Wellness, Education, and Lifestyle.');
        $this->command->info('Articles include diverse content blocks: text, title, quotes, and lists.');
    }
}
