<?php

namespace Database\Seeders;

use App\Models\OurService;
use Illuminate\Database\Seeder;

class OurServiceUpdatedSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'title_en' => 'Order Preparation',
                'title_ar' => 'تحضير الطلبات',
                'description_en' => ' We provide a comprehensive service for preparing customer orders in Palestine, ensuring that all products reach their destination in optimal condition.',
                'description_ar' => 'نقدّم خدمة متكاملة لتحضير طلبات العملاء في فلسطين، مع الحفاظ على البضاعة لضمان وصولها إلى العملاء بأفضل حالة ممكنة.',
                'slug' => 'order-preparation-delivery',
                'order' => 3,
                // 'stages' => [
                //     [
                //         'title' => 'Stage One: Order Verification',
                //         'language' => 'en',
                //     ],
                //     [
                //         'title' => 'المرحلة الأولى: التحقق من الطلب',
                //         'language' => 'ar',
                //     ],
                //     [
                //         'title' => 'Stage Two: Inventory Allocation',
                //         'language' => 'en',
                //     ],
                //     [
                //         'title' => 'المرحلة الثانية: تخصيص المخزون',
                //         'language' => 'ar',
                //     ],
                //     [
                //         'title' => 'Stage Three: Packaging & Quality Check',
                //         'language' => 'en',
                //     ],
                //     [
                //         'title' => 'المرحلة الثالثة: التغليف وفحص الجودة',
                //         'language' => 'ar',
                //     ],
                //     [
                //         'title' => 'Stage Four: Dispatch & Delivery',
                //         'language' => 'en',
                //     ],
                //     [
                //         'title' => 'المرحلة الرابعة: الشحن والتوصيل',
                //         'language' => 'ar',
                //     ],
                // ],
                // 'steps' => [
                //     [
                //         'title' => 'Order Receipt & Verification',
                //         'description' => 'Receive the order and verify all details and payment status.',
                //         'language' => 'en',
                //     ],
                //     [
                //         'title' => 'استلام الطلب والتحقق',
                //         'description' => 'استلام الطلب والتحقق من جميع التفاصيل وحالة الدفع.',
                //         'language' => 'ar',
                //     ],
                //     [
                //         'title' => 'Product Picking & Inspection',
                //         'description' => 'Pick products from inventory and inspect for quality and damage.',
                //         'language' => 'en',
                //     ],
                //     [
                //         'title' => 'سحب وفحص المنتجات',
                //         'description' => 'سحب المنتجات من المخزون وفحصها من حيث الجودة وعدم وجود تلف.',
                //         'language' => 'ar',
                //     ],
                //     [
                //         'title' => 'Packaging & Labeling',
                //         'description' => 'Package products as required and label for shipping.',
                //         'language' => 'en',
                //     ],
                //     [
                //         'title' => 'تغليف ووضع الملصقات',
                //         'description' => 'تغليف المنتجات حسب الحاجة ووضع ملصقات الشحن.',
                //         'language' => 'ar',
                //     ],
                //     [
                //         'title' => 'Dispatch & Delivery',
                //         'description' => 'Dispatch the package to the delivery partner or arrange customer pickup.',
                //         'language' => 'en',
                //     ],
                //     [
                //         'title' => 'إرسال وتسليم الطلب',
                //         'description' => 'إرسال الطرد لشركة التوصيل أو ترتيب استلام العميل.',
                //         'language' => 'ar',
                //     ],
                // ],
                'features' => [
                    [
                        'title' => 'Fast Order Fulfillment',
                        'description' => 'Preparing orders with speed and accuracy.',
                        'language' => 'en',
                    ],
                    [
                        'title' => 'سرعة التنفيذ',
                        'description' => 'تجهيز الطلبات بسرعة ودقة.',
                        'language' => 'ar',
                    ],
                    [
                        'title' => 'Multiple Product Options',
                        'description' => ' Customized item preparation based on client needs.',
                        'language' => 'en',
                    ],
                    [
                        'title' => 'خيارات متعددة للبضاعة',
                        'description' => 'تحضير الأصناف حسب رغبة العميل.',
                        'language' => 'ar',
                    ],
                    [
                        'title' => 'Guaranteed Quality',
                        'description' => 'Products arrive in the best condition for customers.',
                        'language' => 'en',
                    ],
                    [
                        'title' => 'جودة مضمونة',
                        'description' => 'منتجاتنا تصل بأفضل حالة للعملاء.',
                        'language' => 'ar',
                    ],
                ],
                // 'why_choose_us' => [
                //     [
                //         'title' => 'Professional Quality',
                //         'description' => 'We ensure products reach customers in perfect condition.',
                //         'language' => 'en',
                //     ],
                //     [
                //         'title' => 'جودة احترافية',
                //         'description' => 'نضمن وصول المنتجات للعملاء بحالة مثالية.',
                //         'language' => 'ar',
                //     ],
                //     [
                //         'title' => 'Customization',
                //         'description' => 'Tailored packaging solutions for your brand.',
                //         'language' => 'en',
                //     ],
                //     [
                //         'title' => 'التخصيص',
                //         'description' => 'حلول تغليف مخصصة لعلامتك التجارية.',
                //         'language' => 'ar',
                //     ],
                //     [
                //         'title' => 'Eco-Friendly Options',
                //         'description' => 'Sustainable packaging materials available.',
                //         'language' => 'en',
                //     ],
                //     [
                //         'title' => 'خيارات صديقة للبيئة',
                //         'description' => 'مواد تغليف مستدامة متوفرة.',
                //         'language' => 'ar',
                //     ],
                // ],
                'active' => true,
            ],
            [
                'title_en' => ' Delivery',
                'title_ar' => 'التوصيل',
                'description_en' => 'Reliable delivery service that ensures your orders arrive on time and at the specified location across all areas of the West Bank in Palestine.',
                'description_ar' => 'خدمة توصيل موثوقة تضمن وصول طلباتكم في الوقت المحدد والمكان المطلوب، إلى جميع مناطق الضفة الغربية في فلسطين .',
                'slug' => 'fast-delivery',
                'order' => 4,
                // 'stages' => [
                //     [
                //         'title' => 'Stage One: Package Receipt',
                //         'language' => 'en',
                //     ],
                //     [
                //         'title' => 'المرحلة الأولى: استلام الطرود',
                //         'language' => 'ar',
                //     ],
                //     [
                //         'title' => 'Stage Two: Route Preparation',
                //         'language' => 'en',
                //     ],
                //     [
                //         'title' => 'المرحلة الثانية: تحضير خط التوصيل',
                //         'language' => 'ar',
                //     ],
                //     [
                //         'title' => 'Stage Three: Truck Transport',
                //         'language' => 'en',
                //     ],
                //     [
                //         'title' => 'المرحلة الثالثة: النقل بالشاحنات',
                //         'language' => 'ar',
                //     ],
                //     [
                //         'title' => 'Stage Four: Customer Delivery',
                //         'language' => 'en',
                //     ],
                //     [
                //         'title' => 'المرحلة الرابعة: التسليم للعملاء',
                //         'language' => 'ar',
                //     ],
                // ],
                // 'steps' => [
                //     [
                //         'title' => 'Package Receipt',
                //         'description' => 'Receiving packages and registering them in the system.',
                //         'language' => 'en',
                //     ],
                //     [
                //         'title' => 'استلام الطرود',
                //         'description' => 'استلام الطرود وتسجيلها في النظام.',
                //         'language' => 'ar',
                //     ],
                //     [
                //         'title' => 'Route Preparation',
                //         'description' => 'Preparing delivery routes and determining paths.',
                //         'language' => 'en',
                //     ],
                //     [
                //         'title' => 'تحضير خط التوصيل',
                //         'description' => 'تحضير خط التوصيل وتحديد المسارات.',
                //         'language' => 'ar',
                //     ],
                //     [
                //         'title' => 'Customer Delivery',
                //         'description' => 'Delivery to customers using a specialized team and confirming delivery with immediate support.',
                //         'language' => 'en',
                //     ],
                //     [
                //         'title' => 'التوصيل للعملاء',
                //         'description' => 'التوصيل للعملاء باستخدام فريق متخصص وتأكيد التسليم مع دعم فوري.',
                //         'language' => 'ar',
                //     ],
                //     [
                //         'title' => 'Financial Collection',
                //         'description' => 'Preparing financial collections and delivering them to the merchant.',
                //         'language' => 'en',
                //     ],
                //     [
                //         'title' => 'تجهيز التحصيلات',
                //         'description' => 'تجهيز التحصيلات المالية وتسليمها للتاجر.',
                //         'language' => 'ar',
                //     ],
                // ],
                'features' => [
                    [
                        'title' => 'Fast Execution',
                        'description' => 'Covering all areas effectively.',
                        'language' => 'en',
                    ],
                    [
                        'title' => 'سرعة في الإنجاز',
                        'description' => 'تغطية جميع المناطق بفعالية.',
                        'language' => 'ar',
                    ],
                    [
                        'title' => 'Trusted Delivery Service',
                        'description' => 'A reliable delivery service that ensures your orders arrive on time and at the specified location.',
                        'language' => 'en',
                    ],
                    [
                        'title' => 'خدمة توصيل موثوقة',
                        'description' => 'خدمة توصيل موثوقة تضمن وصول طلباتكم في الوقت المحدد والمكان المطلوب.',
                        'language' => 'ar',
                    ],
                    // [
                    //     'title' => 'Real-time Tracking',
                    //     'description' => 'Complete transparency for merchant and customer.',
                    //     'language' => 'en',
                    // ],
                    // [
                    //     'title' => 'تتبع لحظي',
                    //     'description' => 'شفافية كاملة للتاجر والعميل.',
                    //     'language' => 'ar',
                    // ],
                    // [
                    //     'title' => 'Secure Financial Collection',
                    //     'description' => 'Ensuring payments arrive transparently.',
                    //     'language' => 'en',
                    // ],
                    // [
                    //     'title' => 'تحصيل مالي آمن',
                    //     'description' => 'ضمان وصول المدفوعات بشكل شفاف.',
                    //     'language' => 'ar',
                    // ],
                    // [
                    //     'title' => '24/7 Support',
                    //     'description' => 'Round-the-clock customer support and tracking.',
                    //     'language' => 'en',
                    // ],
                    // [
                    //     'title' => 'دعم 24/7',
                    //     'description' => 'دعم العملاء والتتبع على مدار الساعة.',
                    //     'language' => 'ar',
                    // ],

                ],
                // 'why_choose_us' => [
                //     [
                //         'title' => 'Reliability',
                //         'description' => 'Trusted delivery service.',
                //         'language' => 'en',
                //     ],
                //     [
                //         'title' => 'الموثوقية',
                //         'description' => 'خدمة توصيل موثوقة.',
                //         'language' => 'ar',
                //     ],
                //     [
                //         'title' => 'Speed',
                //         'description' => 'Fast delivery to all areas.',
                //         'language' => 'en',
                //     ],
                //     [
                //         'title' => 'السرعة',
                //         'description' => 'توصيل سريع لجميع المناطق.',
                //         'language' => 'ar',
                //     ],
                //     [
                //         'title' => ' Customer satisfaction with the delivery service',
                //         'description' => 'Attaining top-rated customer satisfaction.',
                //         'language' => 'en',
                //     ],
                //     [
                //         'title' => 'رضا العملاء من خدمة التوصيل',
                //         'description' => 'الحصول على أعلى تقييم لرضى العملاء.',
                //         'language' => 'ar',
                //     ],
                // ],
                'active' => true,
            ],
        ];

        foreach ($services as $service) {
            OurService::create($service);
        }
    }
}
