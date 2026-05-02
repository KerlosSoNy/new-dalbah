<?php

namespace Database\Seeders;

use App\Models\SectionBlock;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SectionBlockSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 6 Blocks for Home Page
        $homeSectionBlocks = [
            [
                'page_id' => 1,
                'section_id' => 1,
                'title' => 'Banner',
                'key' => 'banner',
                'position' => 1,
                'is_active' => true,
                'contents' => json_encode([
                    [
                        'key' => 'banner',
                        'type' => 'single',
                        'details' => [
                            ['key' => 'title', 'type' => 'text'],
                            ['key' => 'description', 'type' => 'text'],
                            ['key' => 'first_image', 'type' => 'image'],
                            ['key' => 'second_image', 'type' => 'image'],
                            ['key' => 'third_image', 'type' => 'image'],
                        ],
                    ],
                ]),
            ],
            [
                'page_id' => 1,
                'section_id' => 2,
                'title' => 'About Us',
                'key' => 'about_us',
                'position' => 2,
                'is_active' => true,
                'contents' => json_encode([
                    [
                        'key' => 'about_us_title',
                        'type' => 'single',
                        'details' => [
                            ['key' => 'title', 'type' => 'text'],
                        ],
                    ],
                    [
                        'key' => 'about_us_cards',
                        'type' => 'multiple',
                        'details' => [
                            ['key' => 'title', 'type' => 'text'],
                            ['key' => 'description', 'type' => 'text'],
                        ],
                    ],
                ]),
            ],
            [
                'page_id' => 1,
                'section_id' => 3,
                'title' => 'Achievements',
                'key' => 'achievements',
                'position' => 3,
                'is_active' => true,
                'contents' => json_encode([
                    [
                        'key' => 'achievements',
                        'type' => 'single',
                        'details' => [
                            ['key' => 'right_image', 'type' => 'image'],
                            ['key' => 'left_image', 'type' => 'image'],
                            ['key' => 'title', 'type' => 'text'],
                            ['key' => 'first_point', 'type' => 'text'],
                            ['key' => 'second_point', 'type' => 'text'],
                        ],
                    ],
                ]),
            ],
            [
                'page_id' => 1,
                'section_id' => 4,
                'title' => 'Statistics',
                'key' => 'statistics',
                'position' => 4,
                'is_active' => true,
                'contents' => json_encode([
                    [
                        'key' => 'statistics',
                        'type' => 'multiple',
                        'details' => [
                            ['key' => 'title', 'type' => 'text'],
                            ['key' => 'value', 'type' => 'text'],
                        ],
                    ],
                ]),
            ],
            [
                'page_id' => 1,
                'section_id' => 5,
                'title' => 'Products',
                'key' => 'products',
                'position' => 5,
                'is_active' => true,
                'contents' => json_encode([
                    [
                        'key' => 'products',
                        'type' => 'single',
                        'details' => [
                            ['key' => 'title', 'type' => 'text'],
                            ['key' => 'description', 'type' => 'text'],
                            ['key' => 'image', 'type' => 'image'],
                        ],
                    ],
                ]),
            ],
            [
                'page_id' => 1,
                'section_id' => 6,
                'title' => 'Vision',
                'key' => 'vision',
                'position' => 6,
                'is_active' => true,
                'contents' => json_encode([
                    [
                        'key' => 'vision_title',
                        'type' => 'single',
                        'details' => [
                            ['key' => 'title', 'type' => 'text'],
                            ['key' => 'description', 'type' => 'text'],
                        ],
                    ],
                    [
                        'key' => 'vision_cards',
                        'type' => 'multiple',
                        'details' => [
                            ['key' => 'title', 'type' => 'text'],
                            ['key' => 'description', 'type' => 'text'],
                        ],
                    ],
                ]),
            ],
        ];

        // 9 Blocks for About Us Page
        $aboutSectionBlocks = [
            [
                'page_id' => 2,
                'section_id' => 7,
                'title' => 'Banner',
                'key' => 'banner',
                'position' => 1,
                'is_active' => true,
                'contents' => json_encode([
                    [
                        'key' => 'banner',
                        'type' => 'single',
                        'details' => [
                            ['key' => 'title', 'type' => 'text'],
                            ['key' => 'description', 'type' => 'text'],
                            ['key' => 'image', 'type' => 'image'],
                        ],
                    ],
                ]),
            ],
            [
                'page_id' => 2,
                'section_id' => 8,
                'title' => 'Statistics',
                'key' => 'statistics',
                'position' => 2,
                'is_active' => true,
                'contents' => json_encode([
                    [
                        'key' => 'statistics',
                        'type' => 'multiple',
                        'details' => [
                            ['key' => 'title', 'type' => 'text'],
                            ['key' => 'value', 'type' => 'text'],
                        ],
                    ],
                ]),
            ],
            [
                'page_id' => 2,
                'section_id' => 9,
                'title' => 'About Company',
                'key' => 'about_company',
                'position' => 3,
                'is_active' => true,
                'contents' => json_encode([
                    [
                        'key' => 'about_company',
                        'type' => 'single',
                        'details' => [
                            ['key' => 'title', 'type' => 'text'],
                            ['key' => 'description', 'type' => 'text'],
                            ['key' => 'left_image', 'type' => 'image'],
                            ['key' => 'left_image_text', 'type' => 'text'],
                            ['key' => 'right_image', 'type' => 'image'],
                            ['key' => 'right_image_text', 'type' => 'text'],
                        ],
                    ],
                ]),
            ],
            [
                'page_id' => 2,
                'section_id' => 10,
                'title' => 'World',
                'key' => 'world',
                'position' => 4,
                'is_active' => true,
                'contents' => json_encode([
                    [
                        'key' => 'world',
                        'type' => 'single',
                        'details' => [
                            ['key' => 'title', 'type' => 'text'],
                            ['key' => 'description', 'type' => 'text'],
                        ],
                    ],
                ]),
            ],
            [
                'page_id' => 2,
                'section_id' => 11,
                'title' => 'Vision',
                'key' => 'vision',
                'position' => 5,
                'is_active' => true,
                'contents' => json_encode([
                    [
                        'key' => 'vision_title',
                        'type' => 'single',
                        'details' => [
                            ['key' => 'title', 'type' => 'text'],
                            ['key' => 'description', 'type' => 'text'],
                        ],
                    ],
                    [
                        'key' => 'vision_cards',
                        'type' => 'multiple',
                        'details' => [
                            ['key' => 'title', 'type' => 'text'],
                            ['key' => 'description', 'type' => 'text'],
                        ],
                    ],
                ]),
            ],
            [
                'page_id' => 2,
                'section_id' => 12,
                'title' => 'Team',
                'key' => 'team',
                'position' => 6,
                'is_active' => true,
                'contents' => json_encode([
                    [
                        'key' => 'team',
                        'type' => 'single',
                        'details' => [
                            ['key' => 'title', 'type' => 'text'],
                            ['key' => 'description', 'type' => 'text'],
                        ],
                    ],
                ]),
            ],
            [
                'page_id' => 2,
                'section_id' => 13,
                'title' => 'Sustainability',
                'key' => 'sustainability',
                'position' => 7,
                'is_active' => true,
                'contents' => json_encode([
                    [
                        'key' => 'sustainability_title',
                        'type' => 'single',
                        'details' => [
                            ['key' => 'title', 'type' => 'text'],
                        ],
                    ],
                    [
                        'key' => 'sustainability_cards',
                        'type' => 'multiple',
                        'details' => [
                            ['key' => 'title', 'type' => 'text'],
                            ['key' => 'description', 'type' => 'text'],
                            ['key' => 'icon', 'type' => 'text'],
                        ],
                    ],
                ]),
            ],
            [
                'page_id' => 2,
                'section_id' => 14,
                'title' => 'Testimonials',
                'key' => 'testimonials',
                'position' => 8,
                'is_active' => true,
                'contents' => json_encode([
                    [
                        'key' => 'testimonials',
                        'type' => 'single',
                        'details' => [
                            ['key' => 'title', 'type' => 'text'],
                            ['key' => 'description', 'type' => 'text'],
                        ],
                    ],
                ]),
            ],
            [
                'page_id' => 2,
                'section_id' => 15,
                'title' => 'Contact Us',
                'key' => 'contact_us',
                'position' => 9,
                'is_active' => true,
                'contents' => json_encode([
                    [
                        'key' => 'contact_us',
                        'type' => 'single',
                        'details' => [
                            ['key' => 'title', 'type' => 'text'],
                            ['key' => 'description', 'type' => 'text'],
                        ],
                    ],
                ]),
            ],
        ];

        // 3 Blocks for Factory Page
        $factorySectionBlocks = [
            [
                'page_id' => 4,
                'section_id' => 16,
                'title' => 'Page Header',
                'key' => 'page_header',
                'position' => 1,
                'is_active' => true,
                'contents' => json_encode([
                    [
                        'key' => 'page_header',
                        'type' => 'single',
                        'details' => [
                            ['key' => 'title', 'type' => 'text'],
                            ['key' => 'description', 'type' => 'text'],
                        ],
                    ],
                ]),
            ],
            [
                'page_id' => 4,
                'section_id' => 17,
                'title' => 'Banner',
                'key' => 'banner',
                'position' => 2,
                'is_active' => true,
                'contents' => json_encode([
                    [
                        'key' => 'banner',
                        'type' => 'multiple',
                        'details' => [
                            ['key' => 'image', 'type' => 'image'],
                            ['key' => 'title', 'type' => 'text'],
                            ['key' => 'description', 'type' => 'text'],
                        ],
                    ],
                ]),
            ],
            [
                'page_id' => 4,
                'section_id' => 18,
                'title' => 'About Factory',
                'key' => 'about_factory',
                'position' => 3,
                'is_active' => true,
                'contents' => json_encode([
                    [
                        'key' => 'about_factory',
                        'type' => 'single',
                        'details' => [
                            ['key' => 'title', 'type' => 'text'],
                            ['key' => 'description', 'type' => 'text'],
                            ['key' => 'image', 'type' => 'image'],
                        ],
                    ],
                ]),
            ],
            [
                'page_id' => 4,
                'section_id' => 19,
                'title' => 'Stages',
                'key' => 'stages',
                'position' => 4,
                'is_active' => true,
                'contents' => json_encode([
                    [
                        'key' => 'stages',
                        'type' => 'single',
                        'details' => [
                            ['key' => 'title', 'type' => 'text'],
                        ],
                    ],
                ]),
            ],
        ];

        // 1 Blocks for Articles Page
        $articlesSectionBlocks = [
            [
                'page_id' => 5,
                'section_id' => 20,
                'title' => 'Banner',
                'key' => 'banner',
                'position' => 1,
                'is_active' => true,
                'contents' => json_encode([
                    [
                        'key' => 'banner',
                        'type' => 'single',
                        'details' => [
                            ['key' => 'title', 'type' => 'text'],
                            ['key' => 'description', 'type' => 'text'],
                        ],
                    ],
                ]),
            ],
        ];

        // 2 Blocks for Categories Page
        $categoriesSectionBlocks = [
            [
                'page_id' => 6,
                'section_id' => 21,
                'title' => 'Banner',
                'key' => 'banner',
                'position' => 1,
                'is_active' => true,
                'contents' => json_encode([
                    [
                        'key' => 'banner',
                        'type' => 'single',
                        'details' => [
                            ['key' => 'title', 'type' => 'text'],
                            ['key' => 'description', 'type' => 'text'],
                        ],
                    ],
                ]),
            ],
            [
                'page_id' => 6,
                'section_id' => 22,
                'title' => 'about_categories',
                'key' => 'about_categories',
                'position' => 2,
                'is_active' => true,
                'contents' => json_encode([
                    [
                        'key' => 'about_categories',
                        'type' => 'single',
                        'details' => [
                            ['key' => 'title', 'type' => 'text'],
                            ['key' => 'description', 'type' => 'text'],
                        ],
                    ],
                ]),
            ],
        ];

        // 1 Block for Contact Us Page
        $contactUsSectionBlocks = [
            [
                'page_id' => 7,
                'section_id' => 23,
                'title' => 'Banner',
                'key' => 'banner',
                'position' => 1,
                'is_active' => true,
                'contents' => json_encode([
                    [
                        'key' => 'banner',
                        'type' => 'single',
                        'details' => [
                            ['key' => 'title', 'type' => 'text'],
                            ['key' => 'description', 'type' => 'text'],
                        ],
                    ],
                ]),
            ],
        ];

        SectionBlock::insert($homeSectionBlocks);
        SectionBlock::insert($aboutSectionBlocks);
        SectionBlock::insert($factorySectionBlocks);
        SectionBlock::insert($articlesSectionBlocks);
        SectionBlock::insert($categoriesSectionBlocks);
        SectionBlock::insert($contactUsSectionBlocks);

        $this->command->info('Home section blocks seeded successfully');
    }
}

// Example of contents
// [
// 		{
// 				"key": "banner",
// 				"type": "single",
// 				"details": [
// 						{
// 								"key": "title",
// 								"type": "text"
// 						}
// 				]
// 		}
// ]