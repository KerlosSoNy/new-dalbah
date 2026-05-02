<?php

namespace Database\Seeders;

use App\Models\PageSection;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PageSectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 6 Sections for Home Page
        $homePageSections = [
            [
                'page_id' => 1,
                'title' => 'Banner',
                'key' => 'banner',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'page_id' => 1,
                'title' => 'About Us',
                'key' => 'about_us',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'page_id' => 1,
                'title' => 'Our Achievements',
                'key' => 'our_achievements',
                'order' => 3,
                'is_active' => true,
            ],
            [
                'page_id' => 1,
                'title' => 'Our Statistics',
                'key' => 'our_statistics',
                'order' => 4,
                'is_active' => true,
            ],
            [
                'page_id' => 1,
                'title' => 'Our Products',
                'key' => 'our_products',
                'order' => 5,
                'is_active' => true,
            ],
            [
                'page_id' => 1,
                'title' => 'Our Vision',
                'key' => 'our_vision',
                'order' => 6,
                'is_active' => false,
            ],
        ];

        // 9 Sections for About Us Page (Total 6 + 9 = 15)
        // From 7 to 15
        $aboutUsPageSections = [
            [
                'page_id' => 2,
                'title' => 'Banner',
                'key' => 'banner',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'page_id' => 2,
                'title' => 'Statistics',
                'key' => 'statistics',
                'order' => 2,
                'is_active' => false,
            ],
            [
                'page_id' => 2,
                'title' => 'About Company',
                'key' => 'about_company',
                'order' => 3,
                'is_active' => true,
            ],
            [
                'page_id' => 2,
                'title' => 'World',
                'key' => 'world',
                'order' => 4,
                'is_active' => true,
            ],
            [
                'page_id' => 2,
                'title' => 'Vision',
                'key' => 'vision',
                'order' => 5,
                'is_active' => true,
            ],
            [
                'page_id' => 2,
                'title' => 'Team',
                'key' => 'team',
                'order' => 6,
                'is_active' => true,
            ],
            [
                'page_id' => 2,
                'title' => 'Sustainability',
                'key' => 'sustainability',
                'order' => 7,
                'is_active' => true,
            ],
            [
                'page_id' => 2,
                'title' => 'Testimonials',
                'key' => 'testimonials',
                'order' => 8,
                'is_active' => false,
            ],
            [
                'page_id' => 2,
                'title' => 'Contact Us',
                'key' => 'contact_us',
                'order' => 9,
                'is_active' => true,
            ],
        ];

        // 4 Sections for Factory Page (Total 6 + 9 + 4 = 19)
        // From 16 to 19
        $factoryPageSections = [
            [
                'page_id' => 4,
                'title' => 'Page Header',
                'key' => 'page_header',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'page_id' => 4,
                'title' => 'Banner',
                'key' => 'banner',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'page_id' => 4,
                'title' => 'About Factory',
                'key' => 'about_factory',
                'order' => 3,
                'is_active' => true,
            ],
            [
                'page_id' => 4,
                'title' => 'Stages',
                'key' => 'stages',
                'order' => 4,
                'is_active' => true,
            ],
        ];

        // 1 Sections for Articles Page (Total 6 + 9 + 4 + 1 = 20)
        // From 20 to 20
        $articlesPageSections = [
            [
                'page_id' => 5,
                'title' => 'Banner',
                'key' => 'banner',
                'order' => 1,
                'is_active' => true,
            ],
        ];

        // 2 Sections for Categories Page (Total 6 + 9 + 4 + 1 + 2 = 22)
        // From 21 to 22
        $categoriesPageSections = [
            [
                'page_id' => 6,
                'title' => 'Banner',
                'key' => 'banner',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'page_id' => 6,
                'title' => 'about_categories',
                'key' => 'about_categories',
                'order' => 2,
                'is_active' => true,
            ],
        ];

        // 1 Section for Contact Us Page (Total 6 + 9 + 4 + 1 + 2 + 1 = 23)
        // From 23 to 23
        $contactUsPageSections = [
            [
                'page_id' => 7,
                'title' => 'Banner',
                'key' => 'banner',
                'order' => 1,
                'is_active' => true,
            ],
        ];

        PageSection::insert($homePageSections);
        PageSection::insert($aboutUsPageSections);
        PageSection::insert($factoryPageSections);
        PageSection::insert($articlesPageSections);
        PageSection::insert($categoriesPageSections);
        PageSection::insert($contactUsPageSections);

        $this->command->info('Demo page sections created successfully!');
        $this->command->info('Created 6 page sections.');
    }
}
