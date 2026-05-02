<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TestimonialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 10 real testimonials for a logistics delivery company (English & Arabic)
        $testimonials = [
            // Order Preparation and Packaging Testimonials
            [
                'name_en' => 'Nour Jarrar',
                'name_ar' => 'نور جرار',
                'content_en' => 'Dalbah Wood\'s packaging service has elevated our brand image significantly. The custom branded packaging and attention to detail make our products stand out. Our customers often compliment the packaging quality.',
                'content_ar' => 'خدمة التغليف من الدلبح للأخشاب رفعت صورة علامتنا التجارية بشكل كبير. التغليف المخصص بالعلامة التجارية والاهتمام بالتفاصيل يجعل منتجاتنا تبرز. عملاؤنا غالبًا ما يثنون على جودة التغليف.',
                'rating' => 5,
                'position' => 11,
                'job_title' => 'E-commerce Director',
                'active' => true,
                'service_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name_en' => 'Khalil Barakat',
                'name_ar' => 'خليل بركات',
                'content_en' => 'The quality control process at Dalbah Wood is impressive. Every order is carefully inspected before shipping, which has reduced our return rates by 60%. Their packaging for fragile items is exceptional.',
                'content_ar' => 'عملية مراقبة الجودة في الدلبح للأخشاب مثيرة للإعجاب. كل طلب يتم فحصه بعناية قبل الشحن، مما قلل معدلات الإرجاع لدينا بنسبة 60%. تغليفهم للعناصر الهشة استثنائي.',
                'rating' => 5,
                'position' => 12,
                'job_title' => 'Operations Manager',
                'active' => true,
                'service_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name_en' => 'Alaa Shalabi',
                'name_ar' => 'علاء شلبي',
                'content_en' => 'Dalbah Wood\'s packaging options are diverse and professional. We love the eco-friendly materials they offer, and our customers appreciate the sustainable approach. The turnaround time is always impressive.',
                'content_ar' => 'خيارات التغليف في الدلبح للأخشاب متنوعة واحترافية. نحن نحب المواد الصديقة للبيئة التي يقدمونها، وعملاؤنا يقدرون النهج المستدام. وقت التسليم دائمًا مثير للإعجاب.',
                'rating' => 5,
                'position' => 13,
                'job_title' => 'Product Manager',
                'active' => true,
                'service_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name_en' => 'Rami Qawasmi',
                'name_ar' => 'رامي القواسمي',
                'content_en' => 'We handle thousands of orders monthly, and Dalbah Wood\'s order preparation service has been crucial to our success. Their bulk order processing and quality checks ensure consistent customer satisfaction.',
                'content_ar' => 'نحن نتعامل مع آلاف الطلبات شهريًا، وخدمة تحضير الطلبات من الدلبح للأخشاب كانت حاسمة لنجاحنا. معالجة الطلبات المجمعة وفحوصات الجودة لديهم تضمن رضا العملاء المستمر.',
                'rating' => 5,
                'position' => 14,
                'job_title' => 'Supply Chain Director',
                'active' => true,
                'service_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name_en' => 'Hanan Dweik',
                'name_ar' => 'حنان دويك',
                'content_en' => 'The premium packaging solutions from Dalbah Wood perfectly complement our luxury brand positioning. The attention to detail and custom branding options have enhanced our unboxing experience significantly.',
                'content_ar' => 'حلول التغليف المتميزة من الدلبح للأخشاب تكمل بشكل مثالي موضع علامتنا التجارية الفاخرة. الاهتمام بالتفاصيل وخيارات العلامة التجارية المخصصة حسنت تجربة فتح الطرد لدينا بشكل كبير.',
                'rating' => 5,
                'position' => 15,
                'job_title' => 'Marketing Manager',
                'active' => true,
                'service_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Fast Delivery Testimonials
            [
                'name_en' => 'Mahmoud Awad',
                'name_ar' => 'محمود عوض',
                'content_en' => 'Dalbah Wood\'s fast delivery service covers all areas efficiently. Their delivery network is extensive, and the guaranteed delivery times have helped us build trust with our customers. The cash collection service is also excellent.',
                'content_ar' => 'خدمة التوصيل السريع من الدلبح للأخشاب تغطي جميع المناطق بكفاءة. شبكة التوصيل لديهم واسعة، وأوقات التوصيل المضمونة ساعدتنا في بناء الثقة مع عملائنا. خدمة تحصيل النقود ممتازة أيضًا.',
                'rating' => 5,
                'position' => 16,
                'job_title' => 'Distribution Manager',
                'active' => true,
                'service_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name_en' => 'Rania Shaheen',
                'name_ar' => 'رانية شاهين',
                'content_en' => 'The real-time tracking and delivery confirmation system from Dalbah Wood has revolutionized our delivery operations. Our customers love the transparency, and our delivery success rate has improved by 85%.',
                'content_ar' => 'نظام التتبع المباشر وتأكيد التوصيل من الدلبح للأخشاب أحدث ثورة في عمليات التوصيل لدينا. عملاؤنا يحبون الشفافية، ومعدل نجاح التوصيل لدينا تحسن بنسبة 85%.',
                'rating' => 5,
                'position' => 17,
                'job_title' => 'Customer Experience Manager',
                'active' => true,
                'service_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name_en' => 'Samer Abu Laban',
                'name_ar' => 'سامر أبو لبن',
                'content_en' => 'Dalbah Wood\'s fast delivery service is reliable even in remote areas. Their team handles challenging deliveries professionally, and the redelivery attempts ensure customer satisfaction. The financial collection is secure and transparent.',
                'content_ar' => 'خدمة التوصيل السريع من الدلبح للأخشاب موثوقة حتى في المناطق النائية. فريقهم يتعامل مع التوصيلات الصعبة باحترافية، ومحاولات إعادة التوصيل تضمن رضا العملاء. التحصيل المالي آمن وشفاف.',
                'rating' => 5,
                'position' => 18,
                'job_title' => 'Operations Coordinator',
                'active' => true,
                'service_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name_en' => 'Lina Najjar',
                'name_ar' => 'لينا النجار',
                'content_en' => 'Dalbah Wood\'s fast delivery service quality has been consistently excellent. Their coverage of urban and suburban areas is comprehensive, and delivery times are always accurate.',
                'content_ar' => 'جودة خدمة التوصيل السريع من الدلبح للأخشاب كانت ممتازة باستمرار. تغطيتهم للمناطق الحضرية والضواحي شاملة، وأوقات التوصيل دائمًا دقيقة.',
                'rating' => 5,
                'position' => 19,
                'job_title' => 'Logistics Consultant',
                'active' => true,
                'service_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name_en' => 'Tariq Masri',
                'name_ar' => 'طارق المصري',
                'content_en' => 'Dalbah Wood\'s fast delivery service has helped us expand our business reach significantly. The guaranteed delivery times and professional delivery team have made us the preferred choice for time-sensitive deliveries.',
                'content_ar' => 'خدمة التوصيل السريع من الدلبح للأخشاب ساعدتنا في توسيع نطاق أعمالنا بشكل كبير. أوقات التوصيل المضمونة وفريق التوصيل المحترف جعلنا الخيار المفضل للتوصيلات الحساسة للوقت.',
                'rating' => 5,
                'position' => 20,
                'job_title' => 'Service Manager',
                'active' => true,
                'service_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // General Testimonials
            [
                'name_en' => 'John Doe',
                'name_ar' => 'جون دو',
                'content_en' => 'Dalbah Wood transformed our workspace with their premium timber. The attention to detail and personalized service made the entire process seamless. Highly recommended for anyone seeking quality and reliability!',
                'content_ar' => 'الدلبح للأخشاب حولت مكان عملنا بمنتجاتهم الخشبية الفاخرة. الاهتمام بالتفاصيل والخدمة الشخصية جعلت التجربة سلسة للغاية. أنصح بها لكل من يبحث عن الجودة والموثوقية!',
                'rating' => 5,
                'position' => 21,
                'job_title' => 'Business Owner',
                'active' => true,
                'service_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name_en' => 'Jane Smith',
                'name_ar' => 'جين سميث',
                'content_en' => 'From the first call to the final delivery, Dalbah Wood exceeded our expectations. Their team provided expert advice, and the wood arrived on time and in perfect condition. We will definitely work with them again!',
                'content_ar' => 'من أول اتصال حتى التسليم النهائي، فاقت الدلبح للأخشاب توقعاتنا. قدم فريقهم نصائح احترافية، ووصل الخشب في الوقت المحدد وبحالة ممتازة. سنتعامل معهم مجددًا بالتأكيد!',
                'rating' => 5,
                'position' => 22,
                'job_title' => 'Project Supervisor',
                'active' => true,
                'service_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name_en' => 'Omar Khalil',
                'name_ar' => 'عمر خليل',
                'content_en' => 'Dalbah Wood\'s commitment to sustainability and customer satisfaction is unmatched. Their products are not only beautiful but also responsibly sourced. It\'s a pleasure to partner with such a dedicated company.',
                'content_ar' => 'التزام الدلبح للأخشاب بالاستدامة ورضا العملاء لا مثيل له. منتجاتهم جميلة وذات مصادر مسؤولة. من دواعي سروري التعاون مع شركة بهذا التفاني.',
                'rating' => 5,
                'position' => 23,
                'job_title' => 'Procurement Lead',
                'active' => true,
                'service_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name_en' => 'Sara Al Farsi',
                'name_ar' => 'سارة الفارسي',
                'content_en' => 'We chose Dalbah Wood for our latest renovation, and the results were outstanding. The team was responsive, the selection was vast, and the craftsmanship was evident in every piece.',
                'content_ar' => 'اخترنا الدلبح للأخشاب في آخر مشروع تجديد لدينا وكانت النتائج رائعة. الفريق متعاون، والتشكيلة واسعة، وجودة التصنيع واضحة في كل قطعة.',
                'rating' => 5,
                'position' => 24,
                'job_title' => 'Interior Designer',
                'active' => true,
                'service_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($testimonials as $testimonial) {
            DB::table('testimonials')->insert($testimonial);
        }
    }
}
