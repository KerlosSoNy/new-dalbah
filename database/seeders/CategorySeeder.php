<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Article Categories
        $articleCategories = [
            [
                'name_en' => 'Technology',
                'name_ar' => 'التكنولوجيا',
                'slug' => 'technology',
                'description_en' => 'Latest technology trends, innovations, and digital developments',
                'description_ar' => 'أحدث تقنيات التكنولوجيا, الابتكارات, والتطورات الرقمية',
                'color' => '#3B82F6', // Blue
                'type' => 'article',
                'sort_order' => 1,
            ],
            [
                'name_en' => 'Business',
                'name_ar' => 'الأعمال',
                'slug' => 'business',
                'description_en' => 'Business strategies, entrepreneurship, and market insights',
                'description_ar' => 'استراتيجيات الأعمال, المشاريع الصغيرة, والرؤى السوقية',
                'color' => '#10B981', // Green
                'type' => 'article',
                'sort_order' => 2,
            ],
            [
                'name_en' => 'Health & Wellness',
                'name_ar' => 'الصحة والعافية',
                'slug' => 'health-wellness',
                'description_en' => 'Health tips, wellness advice, and medical insights',
                'description_ar' => 'نصائح الصحة, التوازن الصحي, والرؤى الطبية',
                'color' => '#EF4444', // Red
                'type' => 'article',
                'sort_order' => 3,
            ],
            [
                'name_en' => 'Education',
                'name_ar' => 'التعليم',
                'slug' => 'education',
                'description_en' => 'Educational content, learning resources, and academic insights',
                'description_ar' => 'محتوى تعليمي, الموارد التعليمية, والرؤى التعليمية',
                'color' => '#8B5CF6', // Purple
                'type' => 'article',
                'sort_order' => 4,
            ],
            [
                'name_en' => 'Lifestyle',
                'name_ar' => 'نمط الحياة',
                'slug' => 'lifestyle',
                'description_en' => 'Lifestyle tips, personal development, and life advice',
                'description_ar' => 'نصائح المنطقة الحياتية, التطور الشخصي, والنصائح الحياتية',
                'color' => '#F59E0B', // Amber
                'type' => 'article',
                'sort_order' => 5,
            ],
        ];

        // FAQ Categories
        $faqCategories = [
            [
                'name_en' => 'General Questions',
                'name_ar' => 'الأسئلة العامة',
                'slug' => 'general-questions',
                'description_en' => 'Common questions about our services and company',
                'description_ar' => 'الأسئلة الشائعة حول خدماتنا والشركة',
                'color' => '#6B7280', // Gray
                'type' => 'faq',
                'sort_order' => 1,
            ],
            [
                'name_en' => 'Technical Support',
                'name_ar' => 'الدعم الفني',
                'slug' => 'technical-support',
                'description_en' => 'Technical issues, troubleshooting, and system help',
                'description_ar' => 'المشاكل التقنية, التشخيص, والمساعدة النظامية',
                'color' => '#3B82F6', // Blue
                'type' => 'faq',
                'sort_order' => 2,
            ],
            [
                'name_en' => 'Account & Billing',
                'name_ar' => 'الحساب والفواتير',
                'slug' => 'account-billing',
                'description_en' => 'Account management, billing questions, and payments',
                'description_ar' => 'إدارة الحساب, الأسئلة حول الفواتير, والدفعات',
                'color' => '#10B981', // Green
                'type' => 'faq',
                'sort_order' => 3,
            ],
            [
                'name_en' => 'Product Features',
                'name_ar' => 'ميزات المنتج',
                'slug' => 'product-features',
                'description_en' => 'Questions about product features and capabilities',
                'description_ar' => 'الأسئلة حول ميزات المنتجات والقدرات',
                'color' => '#8B5CF6', // Purple
                'type' => 'faq',
                'sort_order' => 4,
            ],
            [
                'name_en' => 'Privacy & Security',
                'name_ar' => 'الخصوصية والأمان',
                'slug' => 'privacy-security',
                'description_en' => 'Privacy policies, security measures, and data protection',
                'description_ar' => 'سياسات الخصوصية, الإجراءات الأمنية, وحماية البيانات',
                'color' => '#EF4444', // Red
                'type' => 'faq',
                'sort_order' => 5,
            ],
            [
                'name_en' => 'Our Services',
                'name_ar' => 'خدماتنا',
                'slug' => 'our-services',
                'description_en' => 'Questions about our services and how to use them',
                'description_ar' => 'الأسئلة حول خدماتنا وكيفية استخدامها',
                'color' => '#F59E0B', // Amber
                'type' => 'faq',
                'sort_order' => 6,
            ],
        ];

        $galleryCategories = [
            [
                'name_en' => 'Fleet Operations',
                'name_ar' => 'عمليات الأسطول',
                'slug' => 'fleet-operations',
                'description_en' => 'Images showcasing delivery vehicles, drivers, and fleet management.',
                'description_ar' => 'الصور التي تعرض سيارات التسليم, السائقين, وإدارة الأسطول.',
                'color' => '#2563EB', // Indigo
                'type' => 'gallery',
                'sort_order' => 1,
            ],
            [
                'name_en' => 'Warehouse Facilities',
                'name_ar' => 'مرافق المستودعات',
                'slug' => 'warehouse-facilities',
                'description_en' => 'Photos of warehouses, storage solutions, and facility layouts.',
                'description_ar' => 'الصور التي تعرض المستودعات, الحلول التخزينية, وتخطيطات المرافق.',
                'color' => '#F59E42', // Orange
                'type' => 'gallery',
                'sort_order' => 2,
            ],
            [
                'name_en' => 'Technology & Automation',
                'name_ar' => 'التقنية والأتمتة',
                'slug' => 'technology-automation',
                'description_en' => 'Gallery of automated systems, robotics, and logistics technology.',
                'description_ar' => 'معرض الأنظمة المؤتمتة, الروبوتات, وتقنية اللوجستيات.',
                'color' => '#10B981', // Green
                'type' => 'gallery',
                'sort_order' => 3,
            ],
            [
                'name_en' => 'Team & Staff',
                'name_ar' => 'الفريق والموظفون',
                'slug' => 'team-staff',
                'description_en' => 'Images of company staff, teamwork, and training sessions.',
                'description_ar' => 'الصور التي تعرض فريق الشركة, العمل الجماعي, وجلست التدريب.',
                'color' => '#F43F5E', // Pink
                'type' => 'gallery',
                'sort_order' => 4,
            ],
            [
                'name_en' => 'Customer Deliveries',
                'name_ar' => 'تسليمات العملاء',
                'slug' => 'customer-deliveries',
                'description_en' => 'Photos of successful deliveries and customer interactions.',
                'description_ar' => 'الصور التي تعرض التسليمات الناجحة والتفاعلات مع العملاء.',
                'color' => '#FBBF24', // Yellow
                'type' => 'gallery',
                'sort_order' => 5,
            ],
        ];

        $productCategories = [
            [
                'name_en' => 'Plywood',
                'name_ar' => 'خشب رقائقي',
                'slug' => 'plywood',
                'description_en' => 'Plywood is an engineered wood made from thin layers of wood veneer glued together with adjacent layers having their grains rotated up to 90 degrees.',
                'description_ar' => 'الخشب الرقائقي هو خشب مُصنّع يتم إنتاجه من طبقات رقيقة من القشرة الخشبية تُلصق معًا بحيث تكون ألياف كل طبقة متعامدة تقريبًا مع الأخرى.',
                'color' => '#FBBF24',
                'type' => 'product',
                'sort_order' => 5,
            ],
            [
                'name_en' => 'MDF',
                'name_ar' => 'ألواح ألياف متوسطة الكثافة',
                'slug' => 'mdf',
                'description_en' => 'MDF (Medium Density Fiberboard) is made by breaking down hardwood or softwood into fibers, combining them with wax and resin, and pressing them into panels.',
                'description_ar' => 'ألواح MDF (ألواح ألياف متوسطة الكثافة) تُصنع من ألياف الخشب الصلب أو اللين ممزوجة بالشمع والراتنج ثم تُضغط لتشكل ألواحًا متينة.',
                'color' => '#FBBF24',
                'type' => 'product',
                'sort_order' => 5,
            ],
            [
                'name_en' => 'Hardboard',
                'name_ar' => 'ألواح صلبة',
                'slug' => 'hardboard',
                'description_en' => 'Hardboard is a type of fiberboard that is very dense, produced by compressing exploded wood fibers under high pressure and heat.',
                'description_ar' => 'الألواح الصلبة (Hardboard) هي نوع من ألواح الألياف عالية الكثافة يتم إنتاجها بضغط ألياف الخشب تحت ضغط وحرارة مرتفعين.',
                'color' => '#FBBF24',
                'type' => 'product',
                'sort_order' => 5,
            ],
            [
                'name_en' => 'Softboard',
                'name_ar' => 'ألواح لينة',
                'slug' => 'softboard',
                'description_en' => 'Softboard is a lightweight fiberboard made from wood fibers, commonly used for insulation and notice boards.',
                'description_ar' => 'الألواح اللينة (Softboard) هي ألواح خفيفة الوزن تُصنع من ألياف الخشب وتُستخدم غالبًا في العزل أو لوحات الإعلانات.',
                'color' => '#FBBF24',
                'type' => 'product',
                'sort_order' => 5,
            ],
            [
                'name_en' => 'Finger Joint & Solid Panels',
                'name_ar' => 'ألواح الأصابع والألواح الصلبة',
                'slug' => 'finger-joint-solid-panels',
                'description_en' => 'Finger Joint panels are made by joining short pieces of wood with interlocking "finger" cuts, while solid panels are formed from solid pieces of lumber.',
                'description_ar' => 'ألواح الأصابع تُصنع بربط قطع قصيرة من الخشب عبر وصلات متشابكة على شكل "أصابع"، بينما الألواح الصلبة تتكون من قطع خشب صلبة كاملة.',
                'color' => '#FBBF24',
                'type' => 'product',
                'sort_order' => 5,
            ],
            [
                'name_en' => 'Particle Board',
                'name_ar' => 'ألواح خشب حبيبي',
                'slug' => 'particle-board',
                'description_en' => 'Particle board is manufactured from wood chips, sawmill shavings, or even sawdust, bonded together with resin under heat and pressure.',
                'description_ar' => 'الألواح الخشبية الحبيبية تُصنع من رقائق الخشب أو نشارة الخشب وتُدمج باستخدام راتنج تحت ضغط وحرارة.',
                'color' => '#FBBF24',
                'type' => 'product',
                'sort_order' => 5,
            ],
            [
                'name_en' => 'HPL',
                'name_ar' => 'ألواح الضغط العالي (HPL)',
                'slug' => 'hpl',
                'description_en' => 'HPL (High Pressure Laminate) is made by fusing multiple layers of kraft paper with resin under high pressure, commonly used for decorative surfaces.',
                'description_ar' => 'ألواح الضغط العالي (HPL) تُصنع بدمج عدة طبقات من ورق الكرافت المشبع بالراتنج تحت ضغط وحرارة عالية، وتُستخدم غالبًا للأسطح الزخرفية.',
                'color' => '#FBBF24',
                'type' => 'product',
                'sort_order' => 5,
            ],
            [
                'name_en' => 'Veneer',
                'name_ar' => 'قشرة خشب',
                'slug' => 'veneer',
                'description_en' => 'Veneer is a thin layer of natural wood applied to the surface of panels, giving the appearance of solid wood at a lower cost.',
                'description_ar' => 'القشرة الخشبية هي طبقة رقيقة من الخشب الطبيعي تُلصق على سطح الألواح لإعطاء مظهر الخشب الصلب بتكلفة أقل.',
                'color' => '#FBBF24',
                'type' => 'product',
                'sort_order' => 5,
            ],
            [
                'name_en' => 'Maple',
                'name_ar' => 'خشب القيقب',
                'slug' => 'maple',
                'description_en' => 'Maple wood is a strong, fine-textured hardwood commonly used for flooring, furniture, and musical instruments.',
                'description_ar' => 'خشب القيقب هو خشب صلب قوي ذو نسيج ناعم يُستخدم عادة في الأرضيات والأثاث والآلات الموسيقية.',
                'color' => '#FBBF24',
                'type' => 'product',
                'sort_order' => 5,
            ],
            [
                'name_en' => 'Hardwood',
                'name_ar' => 'أخشاب صلبة',
                'slug' => 'hardwood',
                'description_en' => 'Hardwood comes from deciduous trees and is generally denser, making it ideal for furniture, flooring, and structural applications.',
                'description_ar' => 'الأخشاب الصلبة تأتي من الأشجار متساقطة الأوراق وتتميز بكثافة عالية، مما يجعلها مثالية للأثاث والأرضيات والاستخدامات الهيكلية.',
                'color' => '#FBBF24',
                'type' => 'product',
                'sort_order' => 5,
            ],
            [
                'name_en' => 'Softwood',
                'name_ar' => 'أخشاب لينة',
                'slug' => 'softwood',
                'description_en' => 'Softwood comes from coniferous trees and is lighter and easier to work with, often used in construction, furniture, and paper.',
                'description_ar' => 'الأخشاب اللينة تأتي من الأشجار الصنوبرية، وهي أخف وأسهل في التشكيل، وتُستخدم غالبًا في البناء والأثاث وصناعة الورق.',
                'color' => '#FBBF24',
                'type' => 'product',
                'sort_order' => 5,
            ],
            [
                'name_en' => 'OSB',
                'name_ar' => 'ألواح شظايا الخشب (OSB)',
                'slug' => 'osb',
                'description_en' => 'OSB (Oriented Strand Board) is made from compressed wood strands arranged in specific orientations, widely used in construction.',
                'description_ar' => 'ألواح شظايا الخشب (OSB) تُصنع من شرائح خشبية مضغوطة ومرتبة في اتجاهات محددة، وتُستخدم بشكل واسع في البناء.',
                'color' => '#FBBF24',
                'type' => 'product',
                'sort_order' => 5,
            ],
        ];

        DB::table('categories')->insert($articleCategories);
        DB::table('categories')->insert($faqCategories);
        DB::table('categories')->insert($galleryCategories);
        DB::table('categories')->insert($productCategories);

        $this->command->info('Demo categories created successfully!');
        $this->command->info('Created 5 Article categories and 5 FAQ categories and 5 Gallery categories.');
    }
}
