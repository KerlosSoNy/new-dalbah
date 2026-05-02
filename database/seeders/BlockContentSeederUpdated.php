<?php

namespace Database\Seeders;

use App\Models\BlockContent;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BlockContentSeederUpdated extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // EN => Language ID => 1
        // AR => Language ID => 2
        //
        $homeBannerArabicBlockContents = [
            'page_id' => 1, // Home Page ID => 1
            'section_id' => 1, // Home Banner Section ID => 1
            'block_id' => 1, // Home Banner Block ID => 1
            'language_id' => 2, // (AR)
            'active' => true,
            'position' => 1,
            'details' => json_encode([
                [
                    'key' => 'banner',
                    'type' => 'single',
                    'single_contents' => [
                        [
                            'text_value' => 'شركة بسّام دلبح لتجارة الأخشاب, خبرة عريقة منذ 1960',
                            'content_key' => 'title',
                        ],
                        [
                            'text_value' => 'نقدم مجموعة متنوعة من الأخشاب الطبيعية بأعلى جودة، ونعتمد على نهج استدامة لتقليل الهدر وتلبية احتياجات السوق المحلي من خلال شبكة علاقات دولية مع أكبر موردي الخشب على مستوى العالم ، نوفّر منتجات خشبية متنوعة تدعم تطوير قطاع النجارة والبناء في فلسطين',
                            'content_key' => 'description',
                        ],
                    ],
                ],
            ])
        ];

        $homeAboutUsSingleArabicBlockContents = [
            'page_id' => 1, // Home Page ID => 1
            'section_id' => 2, // Home About Us Section ID => 2
            'block_id' => 2, // Home About Us Block ID => 2
            'language_id' => 2, // (AR)
            'active' => true,
            'position' => 2,
            'details' => json_encode([
                [
                    'key' => 'about_us_title',
                    'type' => 'single',
                    'single_contents' => [
                        [
                            'text_value' => 'من النجار الأول إلى الريادة في تجارة الأخشاب... قصة نجاح فلسطينية بدأت منذ 1960',
                            'content_key' => 'title',
                        ],
                    ],
                ],
            ])
        ];

        $homeAboutUsMultipleArabicBlockContents = [
            'page_id' => 1, // Home Page ID => 1
            'section_id' => 2, // Home About Us Section ID => 2
            'block_id' => 2, // Home About Us Block ID => 2
            'language_id' => 2, // (AR)
            'active' => true,
            'position' => 3,
            'details' => json_encode([
                [
                    'key' => 'about_us_cards',
                    'type' => 'multiple',
                    'multiple_contents' => [
                        [
                            "list" => [
                                [
                                    'text_value' => 'قيادة التميز في قطاع الأخشاب في فلسطين',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => 'نقدم أصناف متنوعة وحلولاً مبتكرة لنرتقي بتجربة عملائنا ونحقق الريادة في قطاع الأخشاب في فلسطين من خلال التزامنا بالاحترافية والتطوير المستمر.',
                                    'content_key' => 'description',
                                ],
                            ]
                        ],
                        [
                            "list" => [
                                [
                                    'text_value' => 'أصناف مبتكرة تلبي تطلعاتك',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => 'نوفر أصناف خشبية بمعايير عالمية لنمنح عملاءنا قيمة استثنائية وخدمة موثوقة تلبي جميع احتياجاتهم في قطاع الأخشاب في فلسطين.',
                                    'content_key' => 'description',
                                ],
                            ]
                        ],
                        [
                            "list" => [
                                [
                                    'text_value' => 'شراكة مبنية على الثقة والجودة',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => 'نؤمن بأهمية الشراكة المستدامة مع عملائنا وموردينا، ونعمل على تحقيق تطلعاتهم من خلال الشفافية والالتزام بأعلى معايير الجودة.',
                                    'content_key' => 'description',
                                ],
                            ]
                        ],
                    ],
                ],
            ])
        ];

        $homeOurAchievementsArabicBlockContents = [
            'page_id' => 1, // Home Page ID => 1
            'section_id' => 3, // Home Our Achievements Section ID => 3
            'block_id' => 3, // Home Our Achievements Block ID => 3
            'language_id' => 2, // (AR)
            'active' => true,
            'position' => 4,
            'details' => json_encode([
                [
                    'key' => 'achievements',
                    'type' => 'single',
                    'single_contents' => [
                        [
                            'text_value' => 'نحو الريادة والابتكار في عالم الأخشاب',
                            'content_key' => 'title',
                        ],
                        [
                            'text_value' => 'نوفر منتجات وحلولا مبتكرة في قطاع الأخشاب لنكون الخيار الأول لعملائنا في فلسطين.',
                            'content_key' => 'first_point',
                        ],
                        [
                            'text_value' => 'نبني علاقات قوية ومستدامة مع عملائنا وموردينا من خلال الشفافية والالتزام والجودة المستمرة في جميع خدماتنا.',
                            'content_key' => 'second_point',
                        ],
                    ],
                ],
            ])
        ];

        $homeOurStatisticsArabicBlockContents = [
            'page_id' => 1, // Home Page ID => 1
            'section_id' => 4, // Home Our Statistics Section ID => 4
            'block_id' => 4, // Home Our Statistics Block ID => 4
            'language_id' => 2, // (AR)
            'active' => true,
            'position' => 5,
            'details' => json_encode([
                [
                    'key' => 'statistics',
                    'type' => 'multiple',
                    'multiple_contents' => [
                        [
                            "list" => [
                                [
                                    'text_value' => 'الالتزام بالوقت',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => '99%',
                                    'content_key' => 'value',
                                ],
                            ],
                        ],
                        [
                            "list" => [
                                [
                                    'text_value' => 'عميل راض',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => '3,000+',
                                    'content_key' => 'value',
                                ],
                            ],
                        ],
                        [
                            "list" => [
                                [
                                    'text_value' => 'موردين حول العالم',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => '100+',
                                    'content_key' => 'value',
                                ],
                            ],
                        ],
                        [
                            "list" => [
                                [
                                    'text_value' => 'سنوات الخبرة',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => '60+',
                                    'content_key' => 'value',
                                ],
                            ],
                        ],
                        [
                            "list" => [
                                [
                                    'text_value' => 'أصنافنا',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => '5,000+',
                                    'content_key' => 'value',
                                ],
                            ],
                        ],
                    ],
                ],
            ])
        ];

        $homeOurProductsArabicBlockContents = [
            'page_id' => 1, // Home Page ID => 1
            'section_id' => 5, // Home Our Products Section ID => 5
            'block_id' => 5, // Home Our Products Block ID => 5
            'language_id' => 2, // (AR)
            'active' => true,
            'position' => 6,
            'details' => json_encode([
                [
                    'key' => 'products',
                    'type' => 'single',
                    'single_contents' => [
                        [
                            'text_value' => 'أصنافنا المميزة لحلول خشبية متكاملة',
                            'content_key' => 'title',
                        ],
                        [
                            'text_value' => 'نقدم مجموعة مختارة من الأخشاب عالية الجودة والحلول الخشبية المبتكرة التي تلبي احتياجات عملائنا وتضمن التميز في كل التفاصيل، مع التزامنا بتوفير كل ما هو جديد في قطاع الخشب العالمي.',
                            'content_key' => 'description',
                        ],
                    ],
                ],
            ])
        ];

        $homeOurVisionArabicBlockContents = [
            'page_id' => 1, // Home Page ID => 1
            'section_id' => 6, // Home Our Vision Section ID => 6
            'block_id' => 6, // Home Our Vision Block ID => 6
            'language_id' => 2, // (AR)
            'active' => true,
            'position' => 7,
            'details' => json_encode([
                [
                    'key' => 'vision_title',
                    'type' => 'single',
                    'single_contents' => [
                        [
                            'text_value' => 'نحو الريادة والابتكار في عالم الأخشاب',
                            'content_key' => 'title',
                        ],
                        [
                            'text_value' => 'نوفر حلولاً متطورة ومنتجات خشبية متنوعة لنكون الخيار الأول لعملائنا في قطاع الأخشاب في فلسطين.',
                            'content_key' => 'description',
                        ],
                    ],
                ],
            ])
        ];

        $homeOurVisionCardsArabicBlockContents = [
            'page_id' => 1, // Home Page ID => 1
            'section_id' => 6, // Home Our Vision Cards Section ID => 7
            'block_id' => 6, // Home Our Vision Cards Block ID => 7
            'language_id' => 2, // (AR)
            'active' => true,
            'position' => 8,
            'details' => json_encode([
                [
                    'key' => 'vision_cards',
                    'type' => 'multiple',
                    'multiple_contents' => [
                        [
                            "list" => [
                                [
                                    'text_value' => 'الريادة في سوق الأخشاب الفلسطيني',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => ' ريادتنا في استيراد وتوزيع الأخشاب تجعلنا الخيار الأول في السوق الفلسطيني، بفضل تنوّع منتجاتنا وجودتها العالية ، مع التزامنا بتقديم حلول متكاملة تستجيب لجميع متطلبات قطاع الأخشاب في فلسطين وتفوق تطلعات العملاء.',
                                    'content_key' => 'description',
                                ],
                            ]
                        ],
                        [
                            "list" => [
                                [
                                    'text_value' => 'الاحترافية في التنفيذ',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => 'فريقنا المحترف هو سر تميزنا في قطاع الأخشاب، حيث نلتزم بأعلى درجات الدقة والكفاءة لضمان تجربة مثالية لعملائنا.',
                                    'content_key' => 'description',
                                ],
                            ]
                        ],
                        [
                            "list" => [
                                [
                                    'text_value' => 'شراكات استراتيجية طويلة الأمد',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => 'نبني علاقات قوية ومستدامة مع عملائنا وموردينا من خلال الشفافية والالتزام بالمواعيد والجودة المستمرة في جميع خدماتنا.',
                                    'content_key' => 'description',
                                ],
                            ]
                        ],
                        [
                            "list" => [
                                [
                                    'text_value' => 'حلول مبتكرة تدعم نجاحكم',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => 'نقدم استشارات فنية متخصصة وحلولاً مبتكرة تلبي احتياجات النجارين وأصحاب المشاريع في السوق الفلسطيني.',
                                    'content_key' => 'description',
                                ],
                            ]
                        ]
                    ],
                ]
            ])
        ];

        // Home Page Arabic Block Contents
        BlockContent::insert($homeBannerArabicBlockContents);
        BlockContent::insert($homeAboutUsSingleArabicBlockContents);
        BlockContent::insert($homeAboutUsMultipleArabicBlockContents);
        BlockContent::insert($homeOurAchievementsArabicBlockContents);
        BlockContent::insert($homeOurStatisticsArabicBlockContents);
        BlockContent::insert($homeOurProductsArabicBlockContents);
        BlockContent::insert($homeOurVisionArabicBlockContents);
        BlockContent::insert($homeOurVisionCardsArabicBlockContents);

        $homeBannerEnglishBlockContents = [
            'page_id' => 1, // Home Page ID => 1
            'section_id' => 1, // Home Banner Section ID => 1
            'block_id' => 1, // Home Banner Block ID => 1
            'language_id' => 1, // (EN)
            'active' => true,
            'position' => 1,
            'details' => json_encode([
                [
                    'key' => 'banner',
                    'type' => 'single',
                    'single_contents' => [
                        [
                            'text_value' => 'Bassam Dalbah Sons Co. for Wood Trading, a prestigious experience since 1960',
                            'content_key' => 'title',
                        ],
                        [
                            'text_value' => 'We offer a diverse range of high-quality natural wood products, guided by a sustainable approach that minimizes waste and meets the evolving needs of the local market. Through our robust international partnerships, we deliver innovative solutions that contribute to the growth the woodworking and construction sectors in Palestine',
                            'content_key' => 'description',
                        ],
                    ],
                ],
            ])
        ];

        $homeAboutUsSingleEnglishBlockContents = [
            'page_id' => 1, // Home Page ID => 1
            'section_id' => 2, // Home About Us Section ID => 2
            'block_id' => 2, // Home About Us Block ID => 2
            'language_id' => 1, // (EN)
            'active' => true,
            'position' => 2,
            'details' => json_encode([
                [
                    'key' => 'about_us_title',
                    'type' => 'single',
                    'single_contents' => [
                        [
                            'text_value' => 'From a carpenter to a leader in the wood trade... a Palestinian success story that began in 1960',
                            'content_key' => 'title',
                        ],
                    ],
                ],
            ])
        ];

        $homeAboutUsMultipleEnglishBlockContents = [
            'page_id' => 1, // Home Page ID => 1
            'section_id' => 2, // Home About Us Section ID => 2
            'block_id' => 2, // Home About Us Block ID => 2
            'language_id' => 1, // (EN)
            'active' => true,
            'position' => 3,
            'details' => json_encode([
                [
                    'key' => 'about_us_cards',
                    'type' => 'multiple',
                    'multiple_contents' => [
                        [
                            "list" => [
                                [
                                    'text_value' => 'Leadership in the wood industry',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => 'We offer a wide range of high-quality wood products, aiming to guide our customers and lead the Palestinian market through professionalism and continuous development.',
                                    'content_key' => 'description',
                                ],
                            ]
                        ],
                        [
                            "list" => [
                                [
                                    'text_value' => 'Innovative solutions meet your expectations',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => 'We offer top-tier wood products in the local market, crafted to meet international standards. Our commitment is to deliver exceptional value and reliable service that fulfills every need in the world of wood.',
                                    'content_key' => 'description',
                                ],
                            ]
                        ],
                        [
                            "list" => [
                                [
                                    'text_value' => 'Partnership built on trust and quality',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => 'We believe in building sustainable partnerships with our customers and suppliers, driven by transparency and a steadfast commitment to the highest quality standards to consistently meet and exceed expectations.',
                                    'content_key' => 'description',
                                ],
                            ]
                        ],
                    ],
                ],
            ])
        ];

        $homeOurAchievementsEnglishBlockContents = [
            'page_id' => 1, // Home Page ID => 1
            'section_id' => 3, // Home Our Achievements Section ID => 3
            'block_id' => 3, // Home Our Achievements Block ID => 3
            'language_id' => 1, // (EN)
            'active' => true,
            'position' => 4,
            'details' => json_encode([
                [
                    'key' => 'achievements',
                    'type' => 'single',
                    'single_contents' => [
                        [
                            'text_value' => 'Pioneering leadership and innovation in the world of wood',
                            'content_key' => 'title',
                        ],
                        [
                            'text_value' => 'We provide innovative wood products to become the first choice for customers in Palestine’s wood industry.',
                            'content_key' => 'first_point',
                        ],
                        [
                            'text_value' => 'We build strong, sustainable relationships with our customers and suppliers through transparency, unwavering commitment, and consistent quality across all our services.',
                            'content_key' => 'second_point',
                        ],
                    ],
                ],
            ])
        ];

        $homeOurStatisticsEnglishBlockContents = [
            'page_id' => 1, // Home Page ID => 1
            'section_id' => 4, // Home Our Statistics Section ID => 4
            'block_id' => 4, // Home Our Statistics Block ID => 4
            'language_id' => 1, // (EN)
            'active' => true,
            'position' => 5,
            'details' => json_encode([
                [
                    'key' => 'statistics',
                    'type' => 'multiple',
                    'multiple_contents' => [
                        [
                            "list" => [
                                [
                                    'text_value' => 'Time Commitment',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => '99%',
                                    'content_key' => 'value',
                                ],
                            ],
                        ],
                        [
                            "list" => [
                                [
                                    'text_value' => 'Satisfied customer',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => '3,000+',
                                    'content_key' => 'value',
                                ],
                            ],
                        ],
                        [
                            "list" => [
                                [
                                    'text_value' => 'Global Suppliers Network',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => '100+',
                                    'content_key' => 'value',
                                ],
                            ],
                        ],
                        [
                            "list" => [
                                [
                                    'text_value' => 'Years of Expertise',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => '60+',
                                    'content_key' => 'value',
                                ],
                            ],
                        ],
                        [
                            "list" => [
                                [
                                    'text_value' => 'Our Products',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => '5,000+',
                                    'content_key' => 'value',
                                ],
                            ],
                        ],
                    ],
                ],
            ])
        ];

        $homeOurProductsEnglishBlockContents = [
            'page_id' => 1, // Home Page ID => 1
            'section_id' => 5, // Home Our Products Section ID => 5
            'block_id' => 5, // Home Our Products Block ID => 5
            'language_id' => 1, // (EN)
            'active' => true,
            'position' => 6,
            'details' => json_encode([
                [
                    'key' => 'products',
                    'type' => 'single',
                    'single_contents' => [
                        [
                            'text_value' => 'Our exceptional products for comprehensive wood solutions',
                            'content_key' => 'title',
                        ],
                        [
                            'text_value' => 'We offer a carefully curated selection of premium wood products and innovative solutions tailored to meet diverse project needs. With a steadfast commitment to the highest industry standards, we ensure excellence in every detail.',
                            'content_key' => 'description',
                        ],
                    ],
                ],
            ])
        ];

        $homeOurVisionEnglishBlockContents = [
            'page_id' => 1, // Home Page ID => 1
            'section_id' => 6, // Home Our Vision Section ID => 6
            'block_id' => 6, // Home Our Vision Block ID => 6
            'language_id' => 1, // (EN)
            'active' => true,
            'position' => 7,
            'details' => json_encode([
                [
                    'key' => 'vision_title',
                    'type' => 'single',
                    'single_contents' => [
                        [
                            'text_value' => 'To lead the Palestinian wood industry through innovation, excellence, and sustainable growth',
                            'content_key' => 'title',
                        ],
                        [
                            'text_value' => ' To be the first choice for customers in Palestine’s wood industry by fulfilling their needs and consistently exceeding expectations.',
                            'content_key' => 'description',
                        ],
                    ],
                ],
            ])
        ];

        $homeOurVisionCardsEnglishBlockContents = [
            'page_id' => 1, // Home Page ID => 1
            'section_id' => 6, // Home Our Vision Cards Section ID => 7
            'block_id' => 6, // Home Our Vision Cards Block ID => 7
            'language_id' => 1, // (EN)
            'active' => true,
            'position' => 8,
            'details' => json_encode([
                [
                    'key' => 'vision_cards',
                    'type' => 'multiple',
                    'multiple_contents' => [
                        [
                            "list" => [
                                [
                                    'text_value' => 'Leadership in the wood industry',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => 'We excel in importing a wide range of products and supplying our customers with high-quality wood tailored to meet their specific needs.',
                                    'content_key' => 'description',
                                ],
                            ]
                        ],
                        [
                            "list" => [
                                [
                                    'text_value' => 'Excellence in Execution',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => 'We rely on a highly skilled team with extensive experience in the wood industry, ensuring every project is executed with precision and efficiency to deliver exceptional customer satisfaction.',
                                    'content_key' => 'description',
                                ],
                            ]
                        ],
                        [
                            "list" => [
                                [
                                    'text_value' => 'Empowering Success with Global Partnerships',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => 'We cultivate strong, sustainable relationships with our customers and international suppliers.',
                                    'content_key' => 'description',
                                ],
                            ]
                        ],
                        [
                            "list" => [
                                [
                                    'text_value' => 'Innovative solutions support your success',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => 'We deliver specialized consultations and innovative solutions tailored to diverse project needs—empowering your success and driving market leadership.',
                                    'content_key' => 'description',
                                ],
                            ]
                        ]
                    ],
                ]
            ])
        ];

        // Home Page English Block Contents
        BlockContent::insert($homeBannerEnglishBlockContents);
        BlockContent::insert($homeAboutUsSingleEnglishBlockContents);
        BlockContent::insert($homeAboutUsMultipleEnglishBlockContents);
        BlockContent::insert($homeOurAchievementsEnglishBlockContents);
        BlockContent::insert($homeOurStatisticsEnglishBlockContents);
        BlockContent::insert($homeOurProductsEnglishBlockContents);
        BlockContent::insert($homeOurVisionEnglishBlockContents);
        BlockContent::insert($homeOurVisionCardsEnglishBlockContents);

        // About Us Page Block Contents
        $aboutUsBannerArabicBlockContents = [
            'page_id' => 2, // About Us Page ID => 2
            'section_id' => 7, // About Us Banner Section ID => 1
            'block_id' => 7, // About Us Banner Block ID => 1
            'language_id' => 2, // (AR)
            'active' => true,
            'position' => 1,
            'details' => json_encode([
                [
                    'key' => 'banner',
                    'type' => 'single',
                    'single_contents' => [
                        [
                            'text_value' => 'من نجار شغوف.. إلى اسم رائد في عالم الأخشاب',
                            'content_key' => 'title',
                        ],
                        [
                            'text_value' => 'بدأت رحلتنا عام ١٩٦٠ من ورشة نجارة صغيرة في فلسطين، بقيادة المؤسس بسّام دلبح. تحوّل الشغف إلى تجارة نمت عبر الأجيال، وتوسعت لتشمل علاقات دولية وخطوط إنتاج متقدمة. واليوم، نواصل التزامنا بالجودة والاستدامة لنكون الخيار الأول للأخشاب في فلسطين.',
                            'content_key' => 'description',
                        ],
                    ],
                ],
            ])
        ];

        $aboutUsStatisticsArabicBlockContents = [
            'page_id' => 2, // About Us Page ID => 2
            'section_id' => 8, // About Us Statistics Section ID => 1
            'block_id' => 8, // About Us Statistics Block ID => 1
            'language_id' => 2, // (AR)
            'active' => true,
            'position' => 2,
            'details' => json_encode([
                [
                    'key' => 'statistics',
                    'type' => 'multiple',
                    'multiple_contents' => [
                        [
                            'list' => [
                                [
                                    'text_value' => 'معدل التسليم بأمان',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => '99%',
                                    'content_key' => 'value',
                                ],
                            ],
                        ],
                        [
                            'list' => [
                                [
                                    'text_value' => 'عميل راضي',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => '1M+',
                                    'content_key' => 'value',
                                ],
                            ],
                        ],
                        [
                            'list' => [
                                [
                                    'text_value' => 'دولة نخدمها',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => '9+',
                                    'content_key' => 'value',
                                ],
                            ],
                        ],
                        [
                            'list' => [
                                [
                                    'text_value' => 'سنوات الخبرة',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => '25+',
                                    'content_key' => 'value',
                                ],
                            ],
                        ],
                        [
                            'list' => [
                                [
                                    'text_value' => 'سنوات الخبرة',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => '25+',
                                    'content_key' => 'value',
                                ],
                            ],
                        ],
                    ],
                ],
            ])
        ];

        $aboutUsAboutCompanyArabicBlockContents = [
            'page_id' => 2, // About Us Page ID => 2
            'section_id' => 9, // About Us About Company Section ID => 1
            'block_id' => 9, // About Us About Company Block ID => 1
            'language_id' => 2, // (AR)
            'active' => true,
            'position' => 3,
            'details' => json_encode([
                [
                    'key' => 'about_company',
                    'type' => 'single',
                    'single_contents' => [
                        [
                            'text_value' => 'جذورنا راسخة ... ورؤيتنا تتفرع نحو المستقبل',
                            'content_key' => 'title',
                        ],
                        [
                            'text_value' => 'لسنا مجرد شركة أخشاب، بل إرثٌ عائليٌ عريق بدأ عام 1960 بشغفٍ عميق تجاه عالم الخشب. ننتقي أفضل مصادر الأخشاب بعناية فائقة، ونقود السوق بابتكار وثقة. بقيادة نخبة من الخبراء المتخصصين، نواصل يومًا بعد يوم ترسيخ معايير الجودة والالتزام في كل ما نقدمه',
                            'content_key' => 'description',
                        ],
                        [
                            'text_value' => ' نختار مصادرنا بعناية من نخبة الموردين العالميين وفق ممارسات مستدامة تضمن جودة بيئية فائقة.',
                            'content_key' => 'left_image_text',
                        ],
                        [
                            'text_value' => ' نؤمن أن كل قطعة خشب نستوردها تجسّد هويتنا، وتحمل بصمة ثقتنا وجودتنا التي لا تُساوم.',
                            'content_key' => 'right_image_text',
                        ],
                    ],
                ],
            ])
        ];

        $aboutUsWorldArabicBlockContents = [
            'page_id' => 2, // About Us Page ID => 2
            'section_id' => 10, // About Us World Section ID => 1
            'block_id' => 10, // About Us World Block ID => 1
            'language_id' => 2, // (AR)
            'active' => true,
            'position' => 4,
            'details' => json_encode([
                [
                    'key' => 'world',
                    'type' => 'single',
                    'single_contents' => [
                        [
                            'text_value' => 'من جذور راسخة ... إلى شراكات عالمية',
                            'content_key' => 'title',
                        ],
                        [
                            'text_value' => 'اليوم، تُعد شركة أبناء بسّام دلبح من أبرز شركات تجارة الأخشاب في فلسطين، بعلاقات دولية ممتدة ومنتجات تُستخدم في جميع مجالات التصميم والبناء..',
                            'content_key' => 'description',
                        ],
                    ],
                ],
            ])
        ];

        $aboutUsOurVisionArabicBlockContents = [
            'page_id' => 2, // About Us Page ID => 2
            'section_id' => 11, // About Us Our Vision Section ID => 9
            'block_id' => 11, // About Us Our Vision Block ID => 9
            'language_id' => 2, // (AR)
            'active' => true,
            'position' => 7,
            'details' => json_encode([
                [
                    'key' => 'vision_title',
                    'type' => 'single',
                    'single_contents' => [
                        [
                            'text_value' => 'نحو الريادة والابتكار في عالم الأخشاب',
                            'content_key' => 'title',
                        ],
                        [
                            'text_value' => 'نوفر حلولاً متطورة ومنتجات خشبية متنوعة لنكون الخيار الأول لعملائنا في قطاع الأخشاب في فلسطين.',
                            'content_key' => 'description',
                        ],
                    ],
                ],
            ])
        ];

        $aboutUsOurVisionCardsArabicBlockContents = [
            'page_id' => 2, // About Us Page ID => 2
            'section_id' => 11, // About Us Our Vision Cards Section ID => 11
            'block_id' => 11, // About Us Our Vision Cards Block ID => 11
            'language_id' => 2, // (AR)
            'active' => true,
            'position' => 8,
            'details' => json_encode([
                [
                    'key' => 'vision_cards',
                    'type' => 'multiple',
                    'multiple_contents' => [
                        [
                            "list" => [
                                [
                                    'text_value' => 'الريادة في سوق الأخشاب الفلسطيني',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => ' ريادتنا في استيراد وتوزيع الأخشاب تجعلنا الخيار الأول في السوق الفلسطيني، بفضل تنوّع منتجاتنا وجودتها العالية ، مع التزامنا بتقديم حلول متكاملة تستجيب لجميع متطلبات قطاع الأخشاب في فلسطين وتفوق تطلعات العملاء.',
                                    'content_key' => 'description',
                                ],
                            ]
                        ],
                        [
                            "list" => [
                                [
                                    'text_value' => 'الاحترافية في التنفيذ',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => 'فريقنا المحترف هو سر تميزنا في قطاع الأخشاب، حيث نلتزم بأعلى درجات الدقة والكفاءة لضمان تجربة مثالية لعملائنا.',
                                    'content_key' => 'description',
                                ],
                            ]
                        ],
                        [
                            "list" => [
                                [
                                    'text_value' => 'شراكات استراتيجية طويلة الأمد',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => 'نبني علاقات قوية ومستدامة مع عملائنا وموردينا من خلال الشفافية والالتزام بالمواعيد والجودة المستمرة في جميع خدماتنا.',
                                    'content_key' => 'description',
                                ],
                            ]
                        ],
                        [
                            "list" => [
                                [
                                    'text_value' => 'حلول مبتكرة تدعم نجاحكم',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => 'نقدم استشارات فنية متخصصة وحلولاً مبتكرة تلبي احتياجات النجارين وأصحاب المشاريع في السوق الفلسطيني.',
                                    'content_key' => 'description',
                                ],
                            ]
                        ]
                    ],
                ]
            ])
        ];

        $aboutUsTeamArabicBlockContents = [
            'page_id' => 2, // About Us Page ID => 2
            'section_id' => 12, // About Us Team Section ID => 1
            'block_id' => 12, // About Us Team Block ID => 1
            'language_id' => 2, // (AR)
            'active' => true,
            'position' => 5,
            'details' => json_encode([
                [
                    'key' => 'team',
                    'type' => 'single',
                    'single_contents' => [
                        [
                            'text_value' => 'فريقنا من أبرز الخبراء في مجال الأخشاب',
                            'content_key' => 'title',
                        ],
                        [
                            'text_value' => 'فريقنا هو سر صلابتنا',
                            'content_key' => 'description',
                        ],
                    ],
                ]
            ])
        ];

        $aboutUsSustainabilityArabicBlockContents = [
            'page_id' => 2, // About Us Page ID => 2
            'section_id' => 13, // About Us Sustainability Section ID => 13
            'block_id' => 13, // About Us Sustainability Block ID => 13
            'language_id' => 2, // (AR)
            'active' => true,
            'position' => 6,
            'details' => json_encode([
                [
                    'key' => 'sustainability_title',
                    'type' => 'single',
                    'single_contents' => [
                        [
                            'text_value' => 'نلتزم ببناء مستقبل أكثر خضرة واستدامة، من خلال',
                            'content_key' => 'title',
                        ],
                    ],
                ],
                [
                    'key' => 'sustainability_cards',
                    'type' => 'multiple',
                    'multiple_contents' => [
                        [
                            'list' => [
                                [
                                    'text_value' => 'تقليل المخلفات',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => 'نلتزم بتطبيق كافة إجراءات الجودة التي تضمن تقليل المخلفات الناتجة عن التصنيع، وإعادة تدوير المنتجات الخشبية، وإعادة استخدام بعض الأصناف، انطلاقًا من حرصنا على حماية البيئة والحد من التلوث.',
                                    'content_key' => 'description',
                                ],
                            ],
                        ],
                        [
                            'list' => [
                                [
                                    'text_value' => 'الطاقة النظيفة',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => 'نعتمد ممارسات تهدف إلى الحد من بصمتنا الكربونية، من خلال استخدام الطاقة البديلة في شركتنا ومصنعنا، بالإضافة إلى استبدال الرافعات العاملة بالوقود بأخرى كهربائية، وذلك انطلاقًا من التزامنا بالاستدامة البيئية',
                                    'content_key' => 'description',
                                ],
                            ],
                        ],
                        // [
                        //     'list' => [
                        //         [
                        //             'text_value' => 'الاستفادة من مصادر الطاقة المتجددة مثل الشمس والرياح لتقليل البصمة الكربونية.',
                        //             'content_key' => 'title',
                        //         ],
                        //         [
                        //             'text_value' => 'الاستفادة من مصادر الطاقة المتجددة مثل الشمس والرياح لتقليل البصمة الكربونية',
                        //             'content_key' => 'description',
                        //         ],
                        //     ],
                        // ],
                        // [
                        //     'list' => [
                        //         [
                        //             'text_value' => 'الموازنة بين الاستهلاك والزراعة',
                        //             'content_key' => 'title',
                        //         ],
                        //         [
                        //             'text_value' => 'نلتزم بزراعة أشجار جديدة لتعويض ما نستخدمه من الموارد الخشبية الطبيعية',
                        //             'content_key' => 'description',
                        //         ],
                        //     ],
                        // ],
                    ],
                ],
            ])
        ];

        $aboutUsTestimonialsArabicBlockContents = [
            'page_id' => 2, // About Us Page ID => 2
            'section_id' => 14, // About Us Testimonials Section ID => 1
            'block_id' => 14, // About Us Testimonials Block ID => 1
            'language_id' => 2, // (AR)
            'active' => true,
            'position' => 7,
            'details' => json_encode([
                [
                    'key' => 'testimonials',
                    'type' => 'single   ',
                    'single_contents' => [
                        [
                            'text_value' => 'قوتنا الحقيقية تنبع من أشخاص مخلصين يقفون خلف نجاحنا كل يوم, تحية لفريقنا في دلبح للأخشاب.',
                            'content_key' => 'title',
                        ],
                        [
                            'text_value' => 'قوتنا الحقيقية تنبع من أشخاص مخلصين يقفون خلف نجاحنا كل يوم, تحية لفريقنا في دلبح للأخشاب',
                            'content_key' => 'description',
                        ],
                    ],
                ],
            ])
        ];

        $aboutUsContactUsArabicBlockContents = [
            'page_id' => 2, // About Us Page ID => 2
            'section_id' => 15, // About Us Contact Us Section ID => 1
            'block_id' => 15, // About Us Contact Us Block ID => 1
            'language_id' => 2, // (AR)
            'active' => true,
            'position' => 8,
            'details' => json_encode([
                [
                    'key' => 'contact_us',
                    'type' => 'single',
                    'single_contents' => [
                        [
                            'text_value' => 'تواصل معنا اليوم – فريقنا جاهز لخدمتك!',
                            'content_key' => 'title',
                        ],
                        [
                            'text_value' => 'نحن هنا للإجابة على جميع استفساراتك وتقديم الدعم الذي تحتاجه بسرعة واحترافية. لا تتردد في التواصل معنا لأي مساعدة أو معلومات إضافية.',
                            'content_key' => 'description',
                        ],
                    ],
                ],
            ])
        ];

        BlockContent::insert($aboutUsBannerArabicBlockContents);
        BlockContent::insert($aboutUsStatisticsArabicBlockContents);
        BlockContent::insert($aboutUsAboutCompanyArabicBlockContents);
        BlockContent::insert($aboutUsWorldArabicBlockContents);
        BlockContent::insert($aboutUsOurVisionArabicBlockContents);
        BlockContent::insert($aboutUsOurVisionCardsArabicBlockContents);
        BlockContent::insert($aboutUsTeamArabicBlockContents);
        BlockContent::insert($aboutUsSustainabilityArabicBlockContents);
        BlockContent::insert($aboutUsTestimonialsArabicBlockContents);
        BlockContent::insert($aboutUsContactUsArabicBlockContents);

        // About Us Page Block Contents
        $aboutUsBannerEnglishBlockContents = [
            'page_id' => 2, // About Us Page ID => 2
            'section_id' => 7, // About Us Banner Section ID => 1
            'block_id' => 7, // About Us Banner Block ID => 1
            'language_id' => 1, // (EN)
            'active' => true,
            'position' => 1,
            'details' => json_encode([
                [
                    'key' => 'banner',
                    'type' => 'single',
                    'single_contents' => [
                        [
                            'text_value' => 'Born from passion, built with craftsmanship—now a leading name in wood ',
                            'content_key' => 'title',
                        ],
                        [
                            'text_value' => 'Our journey began in 1960 with a humble woodworking shop in Palestine, led by the visionary Bassam Dalbah. What started as a passion soon evolved into a legacy—growing through generations, forging international partnerships, and embracing advanced production technologies. Today, we proudly uphold our commitment to quality, sustainability, and innovation, striving to remain the first choice for wood in Palestine.',
                            'content_key' => 'description',
                        ],
                    ],
                ],
            ])
        ];

        $aboutUsStatisticsEnglishBlockContents = [
            'page_id' => 2, // About Us Page ID => 2
            'section_id' => 8, // About Us Statistics Section ID => 1
            'block_id' => 8, // About Us Statistics Block ID => 1
            'language_id' => 1, // (EN)
            'active' => true,
            'position' => 2,
            'details' => json_encode([
                [
                    'key' => 'statistics',
                    'type' => 'multiple',
                    'multiple_contents' => [
                        [
                            'list' => [
                                [
                                    'text_value' => 'Delivery Safety Rate',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => '99%',
                                    'content_key' => 'value',
                                ],
                            ],
                        ],
                        [
                            'list' => [
                                [
                                    'text_value' => 'Happy Customer',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => '1M+',
                                    'content_key' => 'value',
                                ],
                            ],
                        ],
                        [
                            'list' => [
                                [
                                    'text_value' => 'Countries Served',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => '9+',
                                    'content_key' => 'value',
                                ],
                            ],
                        ],
                        [
                            'list' => [
                                [
                                    'text_value' => 'Years of Experience',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => '25+',
                                    'content_key' => 'value',
                                ],
                            ],
                        ],
                        [
                            'list' => [
                                [
                                    'text_value' => 'Years of Experience',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => '25+',
                                    'content_key' => 'value',
                                ],
                            ],
                        ],
                    ],
                ],
            ])
        ];

        $aboutUsAboutCompanyEnglishBlockContents = [
            'page_id' => 2, // About Us Page ID => 2
            'section_id' => 9, // About Us About Company Section ID => 9
            'block_id' => 9, // About Us About Company Block ID => 9
            'language_id' => 1, // (EN)
            'active' => true,
            'position' => 3,
            'details' => json_encode([
                [
                    'key' => 'about_company',
                    'type' => 'single',
                    'single_contents' => [
                        [
                            'text_value' => 'Our roots are strong ... and our vision branches toward the future',
                            'content_key' => 'title',
                        ],
                        [
                            'text_value' => 'We are not merely a wood company—we are a proud family legacy that began in 1960, driven by a deep passion for the world of wood. With meticulous care, we select only the finest wood sources and lead the market with innovation and confidence. Guided by a team of seasoned experts, we continue—day after day—to reinforce the highest standards of quality and commitment in everything we offer.',
                            'content_key' => 'description',
                        ],
                        [
                            'text_value' => ' We carefully select our sources from a distinguished network of global suppliers, adhering to sustainable practices that ensure exceptional environmental quality.',
                            'content_key' => 'left_image_text',
                        ],
                        [
                            'text_value' => ' Every piece of wood we import is a reflection of our identity—marked by our deep-rooted trust and uncompromising commitment to quality.',
                            'content_key' => 'right_image_text',
                        ],
                    ],
                ],
            ])
        ];

        $aboutUsWorldEnglishBlockContents = [
            'page_id' => 2, // About Us Page ID => 2
            'section_id' => 10, // About Us World Section ID => 1
            'block_id' => 10, // About Us World Block ID => 1
            'language_id' => 1, // (EN)
            'active' => true,
            'position' => 4,
            'details' => json_encode([
                [
                    'key' => 'world',
                    'type' => 'single',
                    'single_contents' => [
                        [
                            'text_value' => 'From strong roots ... to global partnerships',
                            'content_key' => 'title',
                        ],
                        [
                            'text_value' => 'Today, Bassam Dalbah Sons stands as one of Palestine’s leading wood trading companies, with an extensive network of international partnerships and products used across all fields of design and construction..',
                            'content_key' => 'description',
                        ],
                    ],
                ],
            ])
        ];

        $aboutUsOurVisionEnglishBlockContents = [
            'page_id' => 2, // About Us Page ID => 2
            'section_id' => 11, // About Us Our Vision Section ID => 11
            'block_id' => 11, // About Us Our Vision Block ID => 11
            'language_id' => 1, // (EN)
            'active' => true,
            'position' => 7,
            'details' => json_encode([
                [
                    'key' => 'vision_title',
                    'type' => 'single',
                    'single_contents' => [
                        [
                            'text_value' => 'To lead the Palestinian wood industry through innovation, excellence, and sustainable growth',
                            'content_key' => 'title',
                        ],
                        [
                            'text_value' => ' To be the first choice for customers in Palestine’s wood industry by fulfilling their needs and consistently exceeding expectations.',
                            'content_key' => 'description',
                        ],
                    ],
                ],
            ])
        ];

        $aboutUsOurVisionCardsEnglishBlockContents = [
            'page_id' => 2, // About Us Page ID => 2
            'section_id' => 11, // About Us Our Vision Cards Section ID => 11
            'block_id' => 11, // About Us Our Vision Cards Block ID => 11
            'language_id' => 1, // (EN)
            'active' => true,
            'position' => 8,
            'details' => json_encode([
                [
                    'key' => 'vision_cards',
                    'type' => 'multiple',
                    'multiple_contents' => [
                        [
                            "list" => [
                                [
                                    'text_value' => 'Leadership in the wood industry',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => 'We excel in importing a wide range of products and supplying our customers with high-quality wood tailored to meet their specific needs.',
                                    'content_key' => 'description',
                                ],
                            ]
                        ],
                        [
                            "list" => [
                                [
                                    'text_value' => 'Excellence in Execution',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => 'We rely on a highly skilled team with extensive experience in the wood industry, ensuring every project is executed with precision and efficiency to deliver exceptional customer satisfaction.',
                                    'content_key' => 'description',
                                ],
                            ]
                        ],
                        [
                            "list" => [
                                [
                                    'text_value' => 'Empowering Success with Global Partnerships',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => 'We cultivate strong, sustainable relationships with our customers and international suppliers.',
                                    'content_key' => 'description',
                                ],
                            ]
                        ],
                        [
                            "list" => [
                                [
                                    'text_value' => 'Innovative solutions support your success',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => 'We deliver specialized consultations and innovative solutions tailored to diverse project needs—empowering your success and driving market leadership.',
                                    'content_key' => 'description',
                                ],
                            ]
                        ]
                    ],
                ]
            ])
        ];

        $aboutUsTeamEnglishBlockContents = [
            'page_id' => 2, // About Us Page ID => 2
            'section_id' => 12, // About Us Team Section ID => 12
            'block_id' => 12, // About Us Team Block ID => 12
            'language_id' => 1, // (EN)
            'active' => true,
            'position' => 5,
            'details' => json_encode([
                [
                    'key' => 'team',
                    'type' => 'single',
                    'single_contents' => [
                        [
                            'text_value' => 'Our team is made up of leading experts in the wood industry',
                            'content_key' => 'title',
                        ],
                        [
                            'text_value' => '"Our team is the driving force behind our strength and success.',
                            'content_key' => 'description',
                        ],
                    ],
                ]
            ])
        ];

        $aboutUsSustainabilityEnglishBlockContents = [
            'page_id' => 2, // About Us Page ID => 2
            'section_id' => 13, // About Us Sustainability Section ID => 13
            'block_id' => 13, // About Us Sustainability Block ID => 13
            'language_id' => 1, // (EN)
            'active' => true,
            'position' => 6,
            'details' => json_encode([
                [
                    'key' => 'sustainability_title',
                    'type' => 'single',
                    'single_contents' => [
                        [
                            'text_value' => 'We commit to building a future more green and sustainable, through',
                            'content_key' => 'title',
                        ],
                    ],
                ],
                [
                    'key' => 'sustainability_cards',
                    'type' => 'multiple',
                    'multiple_contents' => [
                        [
                            'list' => [
                                [
                                    'text_value' => 'Reduce Waste',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => 'We are dedicated to applying rigorous quality standards that reduce manufacturing waste, support the recycling of wood products, and promote the responsible reuse of selected materials—all in alignment with our commitment to environmental stewardship and minimizing our footprint.',
                                    'content_key' => 'description',
                                ],
                            ],
                        ],
                        [
                            'list' => [
                                [
                                    'text_value' => 'Clean Energy',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => 'We adopt practices aimed at reducing our carbon footprint by utilizing alternative energy sources across our company and factory operations, and by replacing fuel-powered forklifts with electric ones—driven by our unwavering commitment to environmental sustainability.',
                                    'content_key' => 'description',
                                ],
                            ],
                        ],
                        // [
                        //     'list' => [
                        //         [
                        //             'text_value' => 'Benefit from renewable energy sources like solar and wind to reduce carbon footprint.',
                        //             'content_key' => 'title',
                        //         ],
                        //         [
                        //             'text_value' => 'Benefit from renewable energy sources like solar and wind to reduce carbon footprint.',
                        //             'content_key' => 'description',
                        //         ],
                        //     ],
                        // ],
                        // [
                        //     'list' => [
                        //         [
                        //             'text_value' => 'Balance between consumption and planting',
                        //             'content_key' => 'title',
                        //         ],
                        //         [
                        //             'text_value' => 'We commit to planting new trees to compensate for the natural wood resources we use.',
                        //             'content_key' => 'description',
                        //         ],
                        //     ],
                        // ],
                    ],
                ],
            ])
        ];

        $aboutUsTestimonialsEnglishBlockContents = [
            'page_id' => 2, // About Us Page ID => 2
            'section_id' => 14, // About Us Testimonials Section ID => 14
            'block_id' => 14, // About Us Testimonials Block ID => 14
            'language_id' => 1, // (EN)
            'active' => true,
            'position' => 7,
            'details' => json_encode([
                [
                    'key' => 'testimonials',
                    'type' => 'single   ',
                    'single_contents' => [
                        [
                            'text_value' => 'Our true strength comes from dedicated people who stand behind our success every day, a salute to our team at Dellbah Wood.',
                            'content_key' => 'title',
                        ],
                        [
                            'text_value' => 'Our true strength comes from dedicated people who stand behind our success every day, a salute to our team at Dellbah Wood.',
                            'content_key' => 'description',
                        ],
                    ],
                ],
            ])
        ];

        $aboutUsContactUsEnglishBlockContents = [
            'page_id' => 2, // About Us Page ID => 2
            'section_id' => 15, // About Us Contact Us Section ID => 15
            'block_id' => 15, // About Us Contact Us Block ID => 15
            'language_id' => 1, // (EN)
            'active' => true,
            'position' => 8,
            'details' => json_encode([
                [
                    'key' => 'contact_us',
                    'type' => 'single',
                    'single_contents' => [
                        [
                            'text_value' => 'Contact us today – our team is ready to serve you!',
                            'content_key' => 'title',
                        ],
                        [
                            'text_value' => 'We are here to answer all your questions and provide the support you need with speed and professionalism. Feel free to contact us for any assistance or additional information.',
                            'content_key' => 'description',
                        ],
                    ],
                ],
            ])
        ];

        BlockContent::insert($aboutUsBannerEnglishBlockContents);
        BlockContent::insert($aboutUsStatisticsEnglishBlockContents);
        BlockContent::insert($aboutUsAboutCompanyEnglishBlockContents);
        BlockContent::insert($aboutUsWorldEnglishBlockContents);
        BlockContent::insert($aboutUsOurVisionEnglishBlockContents);
        BlockContent::insert($aboutUsOurVisionCardsEnglishBlockContents);
        BlockContent::insert($aboutUsTeamEnglishBlockContents);
        BlockContent::insert($aboutUsSustainabilityEnglishBlockContents);
        BlockContent::insert($aboutUsTestimonialsEnglishBlockContents);
        BlockContent::insert($aboutUsContactUsEnglishBlockContents);

        $factoryPageHeaderArabicBlockContents = [
            'page_id' => 4,
            'section_id' => 16,
            'block_id' => 16,
            'language_id' => 2, // (AR)
            'active' => true,
            'position' => 1,
            'details' => json_encode([
                [
                    'key' => 'page_header',
                    'type' => 'single',
                    'single_contents' => [
                        [
                            'text_value' => 'مرحبا بك في مصنعنا',
                            'content_key' => 'title',
                        ],
                        [
                            'text_value' => 'هنا تتوفر معلومات مفصلة عن مصنعا. نحن نسعى لتقديم خدمات عالية الجودة والتي تلبي احتياجات السوق المحلي.',
                            'content_key' => 'description',
                        ],
                    ],
                ],
            ])
        ];

        $factoryBannerArabicBlockContents = [
            'page_id' => 4, // Factory Page ID => 3
            'section_id' => 17, // Factory Banner Section ID => 17
            'block_id' => 17, // Factory Banner Block ID => 17
            'language_id' => 2, // (AR)
            'active' => true,
            'position' => 2,
            'details' => json_encode([
                [
                    'key' => 'banner',
                    'type' => 'multiple',
                    'multiple_contents' => [
                        [
                            "list" => [
                                [
                                    'text_value' => 'عنوان افتراضي للصورة',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => 'عنوان افتراضي للصورة',
                                    'content_key' => 'description',
                                ],
                            ],
                        ],
                        [
                            "list" => [
                                [
                                    'text_value' => 'عنوان افتراضي للصورة',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => 'عنوان افتراضي للصورة',
                                    'content_key' => 'description',
                                ],
                            ],
                        ],
                        [
                            "list" => [
                                [
                                    'text_value' => 'عنوان افتراضي للصورة',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => 'عنوان افتراضي للصورة',
                                    'content_key' => 'description',
                                ],
                            ],
                        ],
                    ],
                ],
            ])
        ];

        $factoryAboutFactoryArabicBlockContents = [
            'page_id' => 4,
            'section_id' => 18,
            'block_id' => 18,
            'language_id' => 2, // (AR)
            'active' => true,
            'position' => 3,
            'details' => json_encode([
                [
                    'key' => 'about_factory',
                    'type' => 'single',
                    'single_contents' => [
                        [],
                        [
                            'text_value' => 'عن مصنع أبناء بسّام دلبح: الاحترافية في تلبيس قشرة الخشب الطبيعية',
                            'content_key' => 'title',
                        ],
                        [
                            'text_value' => 'انطلق مصنعنا من رؤية واضحة ترتكز على تقديم منتجات خشبية عالية الجودة تلبي احتياجات السوق المحلي بكفاءة. وعلى مدار السنوات، رسّخنا مكانتنا كروّاد في مجال تلبيس قشرة الخشب الطبيعية بمختلف أنواعها، بجودة يشهد لها في فلسطين. نحرص على استيراد القشرة الخشبية من نخبة الموردين حول العالم، حيث يتم اختيارها بعناية فائقة من قبل خبرائنا لضمان تقديم أفضل مستوى من الجودة لعملائنا، مما يعزز تميّزنا وريادتنا في السوق الفلسطينية',
                            'content_key' => 'description',
                        ],
                    ],
                ],
            ])
        ];

        $factoryStagesArabicBlockContents = [
            'page_id' => 4,
            'section_id' => 19,
            'block_id' => 19,
            'language_id' => 2, // (AR)
            'active' => true,
            'position' => 4,
            'details' => json_encode([
                [
                    'key' => 'stages',
                    'type' => 'single',
                    'single_contents' => [
                        [
                            'text_value' => 'مراحل التصنيع تسير وفق معايير صارمة لضمان الجودة، من التجهيز حتى التسليم.',
                            'content_key' => 'title',
                        ],
                    ],
                ],
            ])
        ];

        BlockContent::insert($factoryPageHeaderArabicBlockContents);
        BlockContent::insert($factoryBannerArabicBlockContents);
        BlockContent::insert($factoryAboutFactoryArabicBlockContents);
        BlockContent::insert($factoryStagesArabicBlockContents);

        $factoryPageHeaderEnglishBlockContents = [
            'page_id' => 4,
            'section_id' => 16,
            'block_id' => 16,
            'language_id' => 1, // (EN)
            'active' => true,
            'position' => 1,
            'details' => json_encode([
                [
                    'key' => 'page_header',
                    'type' => 'single',
                    'single_contents' => [
                        [
                            'text_value' => 'Welcome to our factory',
                            'content_key' => 'title',
                        ],
                        [
                            'text_value' => 'Here you can find detailed information about our factory, our vision and our mission. We strive to provide high-quality services that meet the needs of the local and international markets.',
                            'content_key' => 'description',
                        ],
                    ],
                ],
            ])
        ];

        $factoryBannerEnglishBlockContents = [
            'page_id' => 4, // Factory Page ID => 3
            'section_id' => 17, // Factory Banner Section ID => 17
            'block_id' => 17, // Factory Banner Block ID => 17
            'language_id' => 1, // (EN)
            'active' => true,
            'position' => 2,
            'details' => json_encode([
                [
                    'key' => 'banner',
                    'type' => 'multiple',
                    'multiple_contents' => [
                        [
                            "list" => [
                                [
                                    'text_value' => 'Default image title',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => 'Default image description',
                                    'content_key' => 'description',
                                ],
                            ],
                        ],
                        [
                            "list" => [
                                [
                                    'text_value' => 'Default image title',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => 'Default image description',
                                    'content_key' => 'description',
                                ],
                            ],
                        ],
                        [
                            "list" => [
                                [
                                    'text_value' => 'Default image title',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => 'Default image description',
                                    'content_key' => 'description',
                                ],
                            ],
                        ],
                    ],
                ],
            ])
        ];

        $factoryAboutFactoryEnglishBlockContents = [
            'page_id' => 4,
            'section_id' => 18,
            'block_id' => 18,
            'language_id' => 1, // (EN)
            'active' => true,
            'position' => 2,
            'details' => json_encode([
                [
                    'key' => 'about_factory',
                    'type' => 'single',
                    'single_contents' => [
                        [
                            'text_value' => 'About Bassam Dalbah Sons Factory: Masters of Natural Wood Veneer Lamination ',
                            'content_key' => 'title',
                        ],
                        [
                            'text_value' => 'Our factory was established with a steadfast vision: to provide premium wood products that precisely meet the demands of the local market. Over the years, we have emerged as industry leaders in the lamination of natural wood veneers of all varieties—earning a distinguished reputation for quality throughout Palestine. We source our veneers from elite global suppliers, carefully selected by our expert team to ensure exceptional standards. This commitment to excellence continues to define our leadership and set us apart in the Palestinian wood industry.',
                            'content_key' => 'description',
                        ],
                    ],
                ],
            ])
        ];

        $factoryStagesEnglishBlockContents = [
            'page_id' => 4,
            'section_id' => 19,
            'block_id' => 19,
            'language_id' => 1, // (EN)
            'active' => true,
            'position' => 3,
            'details' => json_encode([
                [
                    'key' => 'stages',
                    'type' => 'single',
                    'single_contents' => [
                        [
                            'text_value' => 'The manufacturing process follows strict standards to ensure quality, from preparation to delivery.',
                            'content_key' => 'title',
                        ],
                    ],
                ],
            ])
        ];

        BlockContent::insert($factoryPageHeaderEnglishBlockContents);
        BlockContent::insert($factoryBannerEnglishBlockContents);
        BlockContent::insert($factoryAboutFactoryEnglishBlockContents);
        BlockContent::insert($factoryStagesEnglishBlockContents);

        $articlesBannerArabicBlockContents = [
            'page_id' => 5,
            'section_id' => 20,
            'block_id' => 20,
            'language_id' => 2, // (AR)
            'active' => true,
            'position' => 1,
            'details' => json_encode([
                [
                    'key' => 'banner',
                    'type' => 'single',
                    'single_contents' => [
                        [
                            'text_value' => 'اكتشف عالم المعرفة: أحدث مقالاتنا وأخبار الصناعة',
                            'content_key' => 'title',
                        ],
                        [
                            'text_value' => 'اكتشف أحدث المقالات والأخبار حول منتجاتنا وخدماتنا. نقدم لك تحليلات، نصائح، وأفكار ملهمة في عالم الصناعة والأخشاب.',
                            'content_key' => 'description',
                        ],
                    ],
                ],
            ])
        ];

        BlockContent::insert($articlesBannerArabicBlockContents);

        $articlesBannerEnglishBlockContents = [
            'page_id' => 5,
            'section_id' => 20,
            'block_id' => 20,
            'language_id' => 1, // (EN)
            'active' => true,
            'position' => 1,
            'details' => json_encode([
                [
                    'key' => 'banner',
                    'type' => 'single',
                    'single_contents' => [
                        [
                            'text_value' => 'Our Articles',
                            'content_key' => 'title',
                        ],
                        [
                            'text_value' => 'Discover the world of knowledge: our latest articles and industry news',
                            'content_key' => 'description',
                        ],
                    ],
                ],
            ])
        ];

        BlockContent::insert($articlesBannerEnglishBlockContents);

        $categoriesBannerArabicBlockContents = [
            'page_id' => 6,
            'section_id' => 21,
            'block_id' => 21,
            'language_id' => 2, // (AR)
            'active' => true,
            'position' => 1,
            'details' => json_encode([
                [
                    'key' => 'banner',
                    'type' => 'single',
                    'single_contents' => [
                        [
                            'text_value' => 'تشكيلة أصنافنا الخشبية',
                            'content_key' => 'title',
                        ],
                        [
                            'text_value' => 'استكشف مجموعة واسعة من الفئات التي تضم أفضل المنتجات الخشبية عالية الجودة لتلبية جميع احتياجاتك، من التصاميم العصرية إلى الحلول الكلاسيكية.',
                            'content_key' => 'description',
                        ],
                    ],
                ],
            ])
        ];

        $categoriesAboutCategoriesArabicBlockContents = [
            'page_id' => 6,
            'section_id' => 22,
            'block_id' => 22,
            'language_id' => 2, // (AR)
            'active' => true,
            'position' => 2,
            'details' => json_encode([
                [
                    'key' => 'about_categories',
                    'type' => 'single',
                    'single_contents' => [
                        [
                            'text_value' => 'اكتشف مجموعة أصنافنا الخشبية المميزة',
                            'content_key' => 'title',
                        ],
                        [
                            'text_value' => 'تعرّف على تنوع أصنافنا التي تضم أجود المنتجات الخشبية المصممة لتلبي جميع احتياجات السوق المحلي الفلسطيني بأعلى معايير الجودة والابتكار.',
                            'content_key' => 'description',
                        ],
                    ],
                ],
            ])
        ];

        BlockContent::insert($categoriesBannerArabicBlockContents);
        BlockContent::insert($categoriesAboutCategoriesArabicBlockContents);

        $categoriesBannerEnglishBlockContents = [
            'page_id' => 6,
            'section_id' => 21,
            'block_id' => 21,
            'language_id' => 1, // (EN)
            'active' => true,
            'position' => 1,
            'details' => json_encode([
                [
                    'key' => 'banner',
                    'type' => 'single',
                    'single_contents' => [
                        [
                            'text_value' => 'Our Wooden product categories',
                            'content_key' => 'title',
                        ],
                        [
                            'text_value' => 'We offer a comprehensive range of high-quality wood products tailored to the specific demands of the local market, spanning modern innovations and traditional craftsmanship.',
                            'content_key' => 'description',
                        ],
                    ],
                ],
            ])
        ];

        $categoriesAboutCategoriesEnglishBlockContents = [
            'page_id' => 6,
            'section_id' => 22,
            'block_id' => 22,
            'language_id' => 1, // (EN)
            'active' => true,
            'position' => 2,
            'details' => json_encode([
                [
                    'key' => 'about_categories',
                    'type' => 'single',
                    'single_contents' => [
                        [
                            'text_value' => 'Discover our unique wooden product categories',
                            'content_key' => 'title',
                        ],
                        [
                            'text_value' => 'Discover our unique wooden product categories',
                            'content_key' => 'description',
                        ],
                    ],
                ],
            ])
        ];

        BlockContent::insert($categoriesBannerEnglishBlockContents);
        BlockContent::insert($categoriesAboutCategoriesEnglishBlockContents);

        $contactUsBannerArabicBlockContents = [
            'page_id' => 7,
            'section_id' => 23,
            'block_id' => 23,
            'language_id' => 2, // (AR)
            'active' => true,
            'position' => 1,
            'details' => json_encode([
                [
                    'key' => 'banner',
                    'type' => 'single',
                    'single_contents' => [
                        [
                            'text_value' => 'تواصل معنا اليوم – فريقنا جاهز لخدمتك باحترافية!',
                            'content_key' => 'title',
                        ],
                        [
                            'text_value' => 'نولي اهتمامًا كبيرًا لتواصلك معنا، ونحرص على الرد على استفساراتك وتقديم الدعم الذي تحتاجه بسرعة وكفاءة عالية. لا تتردد في التواصل معنا لأي معلومات إضافية أو مساعدة، فنحن دائمًا هنا لخدمتك.',
                            'content_key' => 'description',
                        ],
                    ],
                ],
            ])
        ];

        BlockContent::insert($contactUsBannerArabicBlockContents);

        $contactUsBannerEnglishBlockContents = [
            'page_id' => 7,
            'section_id' => 23,
            'block_id' => 23,
            'language_id' => 1, // (EN)
            'active' => true,
            'position' => 1,
            'details' => json_encode([
                [
                    'key' => 'banner',
                    'type' => 'single',
                    'single_contents' => [
                        [
                            'text_value' => 'Contact us today – our team is ready to serve you with professionalism!',
                            'content_key' => 'title',
                        ],
                        [
                            'text_value' => 'We are here to answer all your questions and provide the support you need with speed and professionalism. Feel free to contact us for any assistance or additional information.',
                            'content_key' => 'description',
                        ],
                    ],
                ],
            ])
        ];

        BlockContent::insert($contactUsBannerEnglishBlockContents);

        $this->command->info('Block contents seeded successfully');
    }
}
