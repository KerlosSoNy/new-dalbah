<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Faq;
use Illuminate\Database\Seeder;

class ServiceFaqSeeder extends Seeder
{
    public function run(): void
    {
        $faqCategories = Category::where('type', 'faq')->get()->keyBy('slug');

        $serviceFaqs = [
            // Order Preparation and Packaging FAQs
            [
                'question_en' => 'What packaging options do you offer?',
                'question_ar' => 'ما هي خيارات التغليف التي توفروها؟',
                'answer_en' => 'We offer standard packaging, custom branded packaging, and specialized protective packaging for fragile items. We can also source eco-friendly materials and create packaging that matches your brand identity.',
                'answer_ar' => 'نحن نقدم التغليف القياسي، التغليف المخصص بالعلامة التجارية، والتغليف الواقي المتخصص للعناصر الهشة. يمكننا أيضًا توفير مواد صديقة للبيئة وإنشاء تغليف يتطابق مع هوية علامتك التجارية.',
                'category_id' => $faqCategories['our-services']->id,
                'sort_order' => 7,
                'is_active' => true,
                'is_featured' => true,
                'tags' => ['custom-packaging', 'branded-packaging', 'protective-packaging', 'eco-friendly'],
                'service_id' => 1,
                'target' => 'service',
            ],
            [
                'question_en' => 'How quickly can you process and package orders?',
                'question_ar' => 'ما مدى سرعة معالجة وتغليف الطلبات؟',
                'answer_en' => 'Our standard processing time is 24-48 hours for most orders. For urgent orders, we offer same-day processing and packaging. We can also handle bulk orders efficiently with our streamlined processes.',
                'answer_ar' => 'وقت المعالجة القياسي لدينا هو 24-48 ساعة لمعظم الطلبات. للطلبات العاجلة، نحن نقدم معالجة وتغليف في نفس اليوم. يمكننا أيضًا التعامل مع الطلبات المجمعة بكفاءة من خلال عملياتنا المبسطة.',
                'category_id' => $faqCategories['our-services']->id,
                'sort_order' => 8,
                'is_active' => true,
                'is_featured' => true,
                'tags' => ['fast-processing', 'same-day', 'bulk-orders', 'streamlined-processes'],
                'service_id' => 1,
                'target' => 'service',
            ],
            [
                'question_en' => 'Do you provide quality control checks?',
                'question_ar' => 'هل توفروا فحوصات مراقبة الجودة؟',
                'answer_en' => 'Yes, every order goes through our comprehensive quality control process. This includes product inspection, packaging verification, and final quality checks before shipping to ensure customer satisfaction.',
                'answer_ar' => 'نعم، كل طلب يمر عبر عملية مراقبة الجودة الشاملة لدينا. وهذا يشمل فحص المنتج، التحقق من التغليف، وفحوصات الجودة النهائية قبل الشحن لضمان رضا العملاء.',
                'category_id' => $faqCategories['our-services']->id,
                'sort_order' => 9,
                'is_active' => true,
                'is_featured' => true,
                'tags' => ['quality-control', 'product-inspection', 'packaging-verification', 'customer-satisfaction'],
                'service_id' => 1,
                'target' => 'service',
            ],

            // Express Parcel Delivery FAQs
            [
                'question_en' => 'What areas do you cover for express parcel delivery?',
                'question_ar' => 'ما هي المناطق التي تغطونها لتوصيل الطرود السريعة؟',
                'answer_en' => 'We provide fast delivery services across all major cities and regions. Our extensive network covers urban, suburban, and rural areas with guaranteed delivery times based on your location.',
                'answer_ar' => 'نحن نوفر خدمات التوصيل السريع في جميع المدن والمناطق الرئيسية. شبكتنا الواسعة تغطي المناطق الحضرية والضواحي والريفية مع أوقات توصيل مضمونة بناءً على موقعك.',
                'category_id' => $faqCategories['our-services']->id,
                'sort_order' => 10,
                'is_active' => true,
                'is_featured' => true,
                'tags' => ['nationwide-coverage', 'urban-delivery', 'rural-delivery', 'guaranteed-times'],
                'service_id' => 2,
                'target' => 'service',
            ],
            [
                'question_en' => 'How do you handle cash on delivery?',
                'question_ar' => 'كيف تتعاملون مع الدفع عند الاستلام؟',
                'answer_en' => 'We offer secure cash on delivery services with professional collection agents. All payments are collected safely and transferred to merchants within 24-48 hours with detailed transaction reports.',
                'answer_ar' => 'نحن نقدم خدمات دفع آمنة عند الاستلام مع وكلاء تحصيل محترفين. جميع المدفوعات يتم تحصيلها بأمان وتحويلها للتجار خلال 24-48 ساعة مع تقارير معاملات مفصلة.',
                'category_id' => $faqCategories['our-services']->id,
                'sort_order' => 11,
                'is_active' => true,
                'is_featured' => true,
                'tags' => ['cash-on-delivery', 'secure-payment', 'collection-agents', 'transaction-reports'],
                'service_id' => 2,
                'target' => 'service',
            ],
            [
                'question_en' => 'What happens if delivery fails?',
                'question_ar' => 'ماذا يحدث إذا فشل التوصيل؟',
                'answer_en' => 'If delivery fails, we attempt redelivery up to 3 times at no extra cost. We also provide customer support to reschedule deliveries and ensure successful delivery of your packages.',
                'answer_ar' => 'إذا فشل التوصيل، نحن نحاول إعادة التوصيل حتى 3 مرات دون تكلفة إضافية. كما نوفر دعم العملاء لإعادة جدولة التوصيلات وضمان التوصيل الناجح لطرودك.',
                'category_id' => $faqCategories['our-services']->id,
                'sort_order' => 12,
                'is_active' => true,
                'is_featured' => true,
                'tags' => ['redelivery', 'failed-delivery', 'customer-support', 'no-extra-cost'],
                'service_id' => 2,
                'target' => 'service',
            ],
        ];

        foreach ($serviceFaqs as $faq) {
            Faq::create($faq);
        }
    }
}
