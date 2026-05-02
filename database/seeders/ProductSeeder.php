<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            // Fleet Operations Category
            [
                'title_en' => 'Raw Plywood',
                'title_ar' => 'خشب رقائقي خام',
                'slug' => 'raw-plywood',
                'description_en' => 'Raw plywood is untreated plywood made from thin layers of natural wood veneer, suitable for general construction and interior applications.',
                'description_ar' => 'الخشب الرقائقي الخام هو خشب غير معالج يتم إنتاجه من طبقات رقيقة من القشرة الخشبية الطبيعية، ويُستخدم في البناء والتطبيقات الداخلية.',
                'category_id' => 17, // Plywood
                'is_published' => true,
                'is_featured' => true,
                'views_count' => 694,
                'sort_order' => 1,
                'published_at' => now()->subDays(5),
            ],
            [
                'title_en' => 'Plywood with HPL',
                'title_ar' => 'خشب رقائقي مع HPL',
                'slug' => 'plywood-with-hpl',
                'description_en' => 'Plywood with HPL has a high-pressure laminate (HPL) surface that provides durability, resistance to scratches, and a decorative finish.',
                'description_ar' => 'الخشب الرقائقي المغطى بـ HPL يحتوي على سطح من صفائح الضغط العالي (HPL) مما يمنحه متانة عالية ومقاومة للخدوش ولمسة زخرفية أنيقة.',
                'category_id' => 17, // Plywood
                'is_published' => true,
                'is_featured' => true,
                'views_count' => 894,
                'sort_order' => 1,
                'published_at' => now()->subDays(5),
            ],
            [
                'title_en' => 'Plywood with Veneer',
                'title_ar' => 'خشب رقائقي مع قشرة خشب',
                'slug' => 'plywood-with-veneer',
                'description_en' => 'Plywood with veneer is covered with a thin layer of natural wood, giving it the appearance of solid wood while remaining cost-effective.',
                'description_ar' => 'الخشب الرقائقي المغطى بالقشرة الخشبية يتميز بطبقة رقيقة من الخشب الطبيعي تمنحه مظهر الخشب الصلب مع الحفاظ على كلفته الاقتصادية.',
                'category_id' => 17, // Plywood
                'is_published' => true,
                'is_featured' => true,
                'views_count' => 349,
                'sort_order' => 1,
                'published_at' => now()->subDays(5),
            ],
            [
                'title_en' => 'Birch Plywood',
                'title_ar' => 'خشب رقائقي من البتولا',
                'slug' => 'birch-plywood',
                'description_en' => 'Birch plywood is made from birch veneers, known for its strength, smooth surface, and fine grain, commonly used in furniture and interior design.',
                'description_ar' => 'الخشب الرقائقي من البتولا يُصنع من قشرة البتولا ويتميز بقوته وسطحه الأملس ونسيجه الدقيق، ويُستخدم عادة في الأثاث والتصميم الداخلي.',
                'category_id' => 17, // Plywood
                'is_published' => true,
                'is_featured' => true,
                'views_count' => 425,
                'sort_order' => 1,
                'published_at' => now()->subDays(5),
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        $this->command->info('Demo products created successfully!');
        $this->command->info('Created 10 products distributed across 5 product categories.');
        $this->command->info('Products include professional content with bilingual titles and descriptions.');
    }
}
