<?php

namespace Database\Seeders;

use App\Models\BlockContent;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BlockContentSeeder extends Seeder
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
                            'text_value' => 'شركة بسّام دلبح لتجارة الأخشاب, لتجارة الأخشاب, خبرة عريقة منذ 1960',
                            'content_key' => 'title',
                        ],
                        [
                            'text_value' => 'نقدم مجموعة متنوعة من الأخشاب الطبيعية والصناعية بأعلى جودة، ونعتمد على نهج استدامة لتقليل الهدر وتلبية احتياجات السوق المحلي والعالمي من خلال شبكة علاقات دولية في أوروبا وآسيا، نوفّر منتجات خشبية مبتكرة تدعم تطوير قطاع النجارة والبناء في فلسطين',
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
                                    'text_value' => 'قيادة التميز في صناعة الأخشاب',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => 'نقدم حلولاً مبتكرة وجودة عالية لنرتقي بتجربة عملائنا ونحقق الريادة في قطاع الأخشاب من خلال التزامنا بالاحترافية والتطوير المستمر.',
                                    'content_key' => 'description',
                                ],
                            ]
                        ],
                        [
                            "list" => [
                                [
                                    'text_value' => 'حلول مبتكرة تلبي تطلعاتك',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => 'نصمم منتجات عصرية بمعايير عالمية لنمنح عملاءنا قيمة استثنائية وخدمة موثوقة تلبي جميع احتياجاتهم في عالم الأخشاب.',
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
                                    'text_value' => 'نؤمن بأهمية الشراكة المستدامة مع عملائنا، ونعمل على تحقيق تطلعاتهم من خلال الشفافية والالتزام بأعلى معايير الجودة.',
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
                            'text_value' => 'نبتكر حلولاً متطورة ونقدم جودة عالية لنكون الخيار الأول لعملائنا في قطاع الأخشاب.',
                            'content_key' => 'first_point',
                        ],
                        [
                            'text_value' => 'نبني علاقات قوية ومستدامة مع عملائنا وشركائنا من خلال الشفافية والالتزام والجودة المستمرة في جميع خدماتنا.',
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
                            "list" => [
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
                            "list" => [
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
                            "list" => [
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
                            "list" => [
                                [
                                    'text_value' => 'أصنافنا',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => '5000+',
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
                            'text_value' => 'منتجاتنا المميزة لحلول خشبية متكاملة',
                            'content_key' => 'title',
                        ],
                        [
                            'text_value' => 'نقدم مجموعة مختارة من الأخشاب عالية الجودة والحلول الخشبية المبتكرة التي تلبي احتياجات المشاريع وتضمن التميز في كل التفاصيل، مع التزامنا بأعلى معايير الصناعة.',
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
                            'text_value' => 'نبتكر حلولاً متطورة ونقدم جودة عالية لنكون الخيار الأول لعملائنا في قطاع الأخشاب.',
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
                                    'text_value' => 'الريادة في صناعة الأخشاب',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => 'نتميز بريادتنا في استيراد وتوريد الأخشاب عالية الجودة، مع التزامنا بتقديم حلول متكاملة تلبي أعلى معايير الصناعة وتفوق توقعات العملاء.',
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
                                    'text_value' => 'نعتمد على فريق عمل محترف يمتلك خبرة واسعة في مجال الأخشاب، ونحرص على تنفيذ المشاريع بدقة وكفاءة لضمان رضا عملائنا.',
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
                                    'text_value' => 'نبني علاقات قوية ومستدامة مع عملائنا وشركائنا من خلال الشفافية والالتزام والجودة المستمرة في جميع خدماتنا.',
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
                                    'text_value' => 'نقدم استشارات فنية متخصصة وحلولاً مبتكرة تلبي احتياجات المشاريع المختلفة، مع دعم فني متواصل لضمان نجاحكم وتفوقكم في السوق.',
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
                            'text_value' => 'Bassam Dalleh Trading for Wood, for Wood, a prestigious experience since 1960',
                            'content_key' => 'title',
                        ],
                        [
                            'text_value' => 'We offer a diverse range of natural and industrial wood at the highest quality, and we rely on a sustainable approach to reduce waste and meet the needs of the local and international markets through international relationships in Europe and Asia, we provide innovative wood products that support the development of the woodworking and construction sectors in Palestine',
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
                            'text_value' => 'From the first carpenter to the leadership in the wood trade... a Palestinian success story that began in 1960',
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
                                    'text_value' => 'We offer innovative solutions and high quality to lead our customers and achieve leadership in the wood industry by adhering to professionalism and continuous development.',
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
                                    'text_value' => 'We design modern products with international standards to give our customers exceptional value and reliable service that meets all their needs in the world of wood.',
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
                                    'text_value' => 'We believe in the importance of a sustainable partnership with our customers, and we work to achieve their expectations through transparency and commitment to the highest quality standards.',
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
                            'text_value' => 'Towards leadership and innovation in the world of wood',
                            'content_key' => 'title',
                        ],
                        [
                            'text_value' => 'We innovate and provide high quality to be the first choice for our customers in the wood industry.',
                            'content_key' => 'first_point',
                        ],
                        [
                            'text_value' => 'We build strong and sustainable relationships with our customers and partners through transparency, commitment, and continuous quality in all our services.',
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
                                    'text_value' => 'Delivery safety rate',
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
                                    'text_value' => '1M+',
                                    'content_key' => 'value',
                                ],
                            ],
                        ],
                        [
                            "list" => [
                                [
                                    'text_value' => 'Countries we serve',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => '9+',
                                    'content_key' => 'value',
                                ],
                            ],
                        ],
                        [
                            "list" => [
                                [
                                    'text_value' => 'Years of experience',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => '25+',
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
                            ],
                            [
                                'text_value' => '5000+',
                                'content_key' => 'value',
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
                            'text_value' => 'We offer a carefully selected range of high-quality wood and innovative wood solutions that meet project needs and ensure excellence in every detail, with our commitment to the highest industry standards.',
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
                            'text_value' => 'Towards leadership and innovation in the world of wood',
                            'content_key' => 'title',
                        ],
                        [
                            'text_value' => 'We innovate and provide high quality to be the first choice for our customers in the wood industry.',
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
                                    'text_value' => 'We excel in importing and supplying high-quality wood, with our commitment to providing comprehensive solutions that meet the highest industry standards and exceed customer expectations.',
                                    'content_key' => 'description',
                                ],
                            ]
                        ],
                        [
                            "list" => [
                                [
                                    'text_value' => 'Professionalism in execution',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => 'We rely on a professional team that has extensive experience in the wood industry, and we ensure that projects are executed with precision and efficiency to ensure customer satisfaction.',
                                    'content_key' => 'description',
                                ],
                            ]
                        ],
                        [
                            "list" => [
                                [
                                    'text_value' => 'Strategic partnerships for long-term success',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => 'We build strong and sustainable relationships with our customers and partners through transparency, commitment, and continuous quality in all our services.',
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
                                    'text_value' => 'We provide specialized technical consultations and innovative solutions that meet the needs of different projects, with continuous technical support to ensure your success and market leadership.',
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
                            'text_value' => 'بدأت رحلتنا عام ١٩٦٠ من ورشة تجارة صغيرة في فلسطين، بقيادة المؤسس بسّام دلبح. تحوّل الشغف إلى تجارة نمت عبر الأجيال، وتوسعت لتشمل علاقات دولية وخطوط إنتاج متقدمة. واليوم، نواصل التزامنا بالجودة والاستدامة لنكون الخيار الأول للأخشاب في فلسطين.',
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

        $aboutUsVisionArabicBlockContents = [
            'page_id' => 2, // About Us Page ID => 2
            'section_id' => 9, // About Us Vision Section ID => 1
            'block_id' => 9, // About Us Vision Block ID => 1
            'language_id' => 2, // (AR)
            'active' => true,
            'position' => 3,
            'details' => json_encode([
                [
                    'key' => 'vision',
                    'type' => 'single',
                    'single_contents' => [
                        [
                            'text_value' => 'جذورنا راسخة ... ورؤيتنا تتفرع نحو المستقبل',
                            'content_key' => 'title',
                        ],
                        [
                            'text_value' => 'نحن أكثر من مجرد شركة أخشاب – نحن إرث عائلي بدأ منذ 1960 بشغف كبير تجاه الخشب. نختار أفضل مصادر الأخشاب من الطبيعة بعناية، ونقود السوق بابتكار وثقة. بقيادة خبراء متخصّصين، نواصل البناء على الجودة والالتزام كل يوم.',
                            'content_key' => 'description',
                        ],
                        [
                            'text_value' => 'الأخشاب تأتي من غابات مُدارة بشكل مستدام لضمان الجودة البيئية والصلابة العالية.',
                            'content_key' => 'left_image_text',
                        ],
                        [
                            'text_value' => 'نؤمن أن كل قطعة خشب نُنتجها تحمل بصمتنا وثقتنا تعرف على الرؤية من داخل الشركة.',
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
                            'text_value' => 'من جذورنا راسخة ... إلى شراكات عالمية',
                            'content_key' => 'title',
                        ],
                        [
                            'text_value' => 'اليوم، تُعد شركة بسّام دلبح وأولاده من أبرز شركات تجارة الأخشاب في فلسطين، بعلاقات دولية ممتدة ومنتجات تُستخدم في جميع مجالات التصميم والبناء..',
                            'content_key' => 'description',
                        ],
                    ],
                ],
            ])
        ];

        $aboutUsTeamArabicBlockContents = [
            'page_id' => 2, // About Us Page ID => 2
            'section_id' => 11, // About Us Team Section ID => 1
            'block_id' => 11, // About Us Team Block ID => 1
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
            'section_id' => 12, // About Us Sustainability Section ID => 1
            'block_id' => 12, // About Us Sustainability Block ID => 1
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
                                    'text_value' => 'الاستفادة من مصادر الطاقة المتجددة مثل الشمس والرياح لتقليل البصمة الكربونية.',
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
                                    'text_value' => 'الاستفادة من مصادر الطاقة المتجددة مثل الشمس والرياح لتقليل البصمة الكربونية.',
                                    'content_key' => 'description',
                                ],
                            ],
                        ],
                        [
                            'list' => [
                                [
                                    'text_value' => 'الاستفادة من مصادر الطاقة المتجددة مثل الشمس والرياح لتقليل البصمة الكربونية.',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => 'الاستفادة من مصادر الطاقة المتجددة مثل الشمس والرياح لتقليل البصمة الكربونية.',
                                    'content_key' => 'description',
                                ],
                            ],
                        ],
                        [
                            'list' => [
                                [
                                    'text_value' => 'الموازنة بين الاستهلاك والزراعة',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => 'نلتزم بزراعة أشجار جديدة لتعويض ما نستخدمه من الموارد الخشبية الطبيعية.',
                                    'content_key' => 'description',
                                ],
                            ],
                        ],
                    ],
                ],
            ])
        ];

        $aboutUsTestimonialsArabicBlockContents = [
            'page_id' => 2, // About Us Page ID => 2
            'section_id' => 13, // About Us Testimonials Section ID => 1
            'block_id' => 13, // About Us Testimonials Block ID => 1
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
                            'text_value' => 'قوتنا الحقيقية تنبع من أشخاص مخلصين يقفون خلف نجاحنا كل يوم, تحية لفريقنا في دلبح للأخشاب.',
                            'content_key' => 'description',
                        ],
                    ],
                ],
            ])
        ];

        $aboutUsContactUsArabicBlockContents = [
            'page_id' => 2, // About Us Page ID => 2
            'section_id' => 14, // About Us Contact Us Section ID => 1
            'block_id' => 14, // About Us Contact Us Block ID => 1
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
        BlockContent::insert($aboutUsVisionArabicBlockContents);
        BlockContent::insert($aboutUsWorldArabicBlockContents);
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
                            'text_value' => 'From a passionate carpenter... to a leading name in the world of wood',
                            'content_key' => 'title',
                        ],
                        [
                            'text_value' => 'Our journey began in 1960 with a small woodworking shop in Palestine, under the leadership of Bassam Dalleh. The passion turned into a business that grew through generations, expanding to include international relationships and advanced production lines. Today, we continue our commitment to quality and sustainability to be the first choice for wood in Palestine.',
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

        $aboutUsVisionEnglishBlockContents = [
            'page_id' => 2, // About Us Page ID => 2
            'section_id' => 9, // About Us Vision Section ID => 1
            'block_id' => 9, // About Us Vision Block ID => 1
            'language_id' => 1, // (EN)
            'active' => true,
            'position' => 3,
            'details' => json_encode([
                [
                    'key' => 'vision',
                    'type' => 'single',
                    'single_contents' => [
                        [
                            'text_value' => 'Our roots are strong ... and our vision branches towards the future',
                            'content_key' => 'title',
                        ],
                        [
                            'text_value' => 'We are more than just a wood company – we are a family heritage that began in 1960 with great passion for wood. We carefully select the best wood sources from nature, and lead the market with innovation and trust. With the guidance of experts, we continue to build on quality and commitment every day.',
                            'content_key' => 'description',
                        ],
                        [
                            'text_value' => 'Wood comes from sustainably managed forests to ensure environmental quality and high durability.',
                            'content_key' => 'left_image_text',
                        ],
                        [
                            'text_value' => 'We believe that every piece of wood we produce carries our trust and our vision can be seen from within the company.',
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
                            'text_value' => 'Today, Bassam Dalleh and his sons are one of the leading wood companies in Palestine, with international relationships and products used in all areas of design and construction..',
                            'content_key' => 'description',
                        ],
                    ],
                ],
            ])
        ];

        $aboutUsTeamEnglishBlockContents = [
            'page_id' => 2, // About Us Page ID => 2
            'section_id' => 11, // About Us Team Section ID => 1
            'block_id' => 11, // About Us Team Block ID => 1
            'language_id' => 1, // (EN)
            'active' => true,
            'position' => 5,
            'details' => json_encode([
                [
                    'key' => 'team',
                    'type' => 'single',
                    'single_contents' => [
                        [
                            'text_value' => 'Our team is one of the experts in the field of wood',
                            'content_key' => 'title',
                        ],
                        [
                            'text_value' => 'Our team is the strength of our',
                            'content_key' => 'description',
                        ],
                    ],
                ]
            ])
        ];

        $aboutUsSustainabilityEnglishBlockContents = [
            'page_id' => 2, // About Us Page ID => 2
            'section_id' => 12, // About Us Sustainability Section ID => 1
            'block_id' => 12, // About Us Sustainability Block ID => 1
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
                                    'text_value' => 'Benefit from renewable energy sources like solar and wind to reduce carbon footprint.',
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
                                    'text_value' => 'Benefit from renewable energy sources like solar and wind to reduce carbon footprint.',
                                    'content_key' => 'description',
                                ],
                            ],
                        ],
                        [
                            'list' => [
                                [
                                    'text_value' => 'Benefit from renewable energy sources like solar and wind to reduce carbon footprint.',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => 'Benefit from renewable energy sources like solar and wind to reduce carbon footprint.',
                                    'content_key' => 'description',
                                ],
                            ],
                        ],
                        [
                            'list' => [
                                [
                                    'text_value' => 'Balance between consumption and planting',
                                    'content_key' => 'title',
                                ],
                                [
                                    'text_value' => 'We commit to planting new trees to compensate for the natural wood resources we use.',
                                    'content_key' => 'description',
                                ],
                            ],
                        ],
                    ],
                ],
            ])
        ];

        $aboutUsTestimonialsEnglishBlockContents = [
            'page_id' => 2, // About Us Page ID => 2
            'section_id' => 13, // About Us Testimonials Section ID => 1
            'block_id' => 13, // About Us Testimonials Block ID => 1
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
            'section_id' => 14, // About Us Contact Us Section ID => 1
            'block_id' => 14, // About Us Contact Us Block ID => 1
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
        BlockContent::insert($aboutUsVisionEnglishBlockContents);
        BlockContent::insert($aboutUsWorldEnglishBlockContents);
        BlockContent::insert($aboutUsTeamEnglishBlockContents);
        BlockContent::insert($aboutUsSustainabilityEnglishBlockContents);
        BlockContent::insert($aboutUsTestimonialsEnglishBlockContents);
        BlockContent::insert($aboutUsContactUsEnglishBlockContents);

        $factoryBannerArabicBlockContents = [
            'page_id' => 4, // Factory Page ID => 3
            'section_id' => 15, // Factory Banner Section ID => 1
            'block_id' => 15, // Factory Banner Block ID => 1
            'language_id' => 2, // (AR)
            'active' => true,
            'position' => 1,
            'details' => json_encode([
                [
                    'key' => 'banner',
                    'type' => 'single',
                    'single_contents' => [
                        [
                            'text_value' => 'مرحبا بك في مصنعنا',
                            'content_key' => 'title',
                        ],
                        [
                            'text_value' => 'هنا تتوفر معلومات مفصلة عن مصنعا, رؤيتنا و مهمتنا. نحن نسعى لتقديم خدمات عالية الجودة والتي تلبي احتياجات السوق المحلي والعالمي.',
                            'content_key' => 'description',
                        ],
                    ],
                ],
            ])
        ];

        $factoryAboutFactoryArabicBlockContents = [
            'page_id' => 4,
            'section_id' => 16,
            'block_id' => 16,
            'language_id' => 2, // (AR)
            'active' => true,
            'position' => 2,
            'details' => json_encode([
                [
                    'key' => 'about_factory',
                    'type' => 'single',
                    'single_contents' => [
                        [
                            'text_value' => 'عن مصنع بسّام دلبح: من فلسطين الى اسواق العالم',
                            'content_key' => 'title',
                        ],
                        [
                            'text_value' => 'تأسس مصنعنا على رؤية راسخة لتقديم منتجات صناعية عالية الجودة تلبي احتياجات السوق المتغيرة. على مر السنين، تطورنا لنصبح روادًا في مجال التصنيع، مدعومين بفريق من الخبراء والتزام لا يتزعزع بالابتكار والتميز. نحن نفخر بتاريخنا الغني ونتطلع إلى مستقبل مشرق من الإنتاج والنمو المستدام.',
                            'content_key' => 'description',
                        ],
                    ],
                ],
            ])
        ];

        BlockContent::insert($factoryAboutFactoryArabicBlockContents);
        BlockContent::insert($factoryBannerArabicBlockContents);

        $factoryBannerEnglishBlockContents = [
            'page_id' => 4,
            'section_id' => 15,
            'block_id' => 15,
            'language_id' => 1, // (EN)
            'active' => true,
            'position' => 1,
            'details' => json_encode([
                [
                    'key' => 'banner',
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

        $factoryAboutFactoryEnglishBlockContents = [
            'page_id' => 4,
            'section_id' => 16,
            'block_id' => 16,
            'language_id' => 1, // (EN)
            'active' => true,
            'position' => 2,
            'details' => json_encode([
                [
                    'key' => 'about_factory',
                    'type' => 'single',
                    'single_contents' => [
                        [
                            'text_value' => 'About Bassam Dallabah & Sons Factory: From Palestine to Global Markets',
                            'content_key' => 'title',
                        ],
                        [
                            'text_value' => 'Our factory was founded on a strong vision to produce high-quality industrial products that meet the changing market needs. Over the years, we have evolved to become pioneers in manufacturing, supported by a team of experts and a commitment that does not waver with innovation and excellence. We are proud of our rich history and look forward to a bright future of production and sustainable growth.',
                            'content_key' => 'description',
                        ],
                    ],
                ],
            ])
        ];

        BlockContent::insert($factoryAboutFactoryEnglishBlockContents);
        BlockContent::insert($factoryBannerEnglishBlockContents);

        $articlesBannerArabicBlockContents = [
            'page_id' => 5,
            'section_id' => 18,
            'block_id' => 17,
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
            'section_id' => 18,
            'block_id' => 17,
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
            'section_id' => 19,
            'block_id' => 18,
            'language_id' => 2, // (AR)
            'active' => true,
            'position' => 1,
            'details' => json_encode([
                [
                    'key' => 'banner',
                    'type' => 'single',
                    'single_contents' => [
                        [
                            'text_value' => 'تشكيلة فئات منتجاتنا الخشبية',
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
            'section_id' => 20,
            'block_id' => 19,
            'language_id' => 2, // (AR)
            'active' => true,
            'position' => 2,
            'details' => json_encode([
                [
                    'key' => 'about_categories',
                    'type' => 'single',
                    'single_contents' => [
                        [
                            'text_value' => 'اكتشف فئات منتجاتنا الخشبية المميزة',
                            'content_key' => 'title',
                        ],
                        [
                            'text_value' => 'تعرّف على تنوع فئاتنا التي تضم أجود المنتجات الخشبية المصممة لتلبي جميع احتياجاتك بأعلى معايير الجودة والابتكار.',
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
            'section_id' => 19,
            'block_id' => 18,
            'language_id' => 1, // (EN)
            'active' => true,
            'position' => 1,
            'details' => json_encode([
                [
                    'key' => 'banner',
                    'type' => 'single',
                    'single_contents' => [
                        [
                            'text_value' => 'Our wooden products categories',
                            'content_key' => 'title',
                        ],
                        [
                            'text_value' => 'Explore a wide range of categories that include the best high-quality wooden products to meet all your needs, from modern designs to classic solutions.',
                            'content_key' => 'description',
                        ],
                    ],
                ],
            ])
        ];

        $categoriesAboutCategoriesEnglishBlockContents = [
            'page_id' => 6,
            'section_id' => 20,
            'block_id' => 19,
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
            'section_id' => 21,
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
                            'text_value' => 'تواصل معنا اليوم – فريقنا جاهز لخدمتك باحترافية!',
                            'content_key' => 'title',
                        ],
                        [
                            'text_value' => 'نحن في وود نهتم بتواصلك ونسعد بالإجابة على جميع استفساراتك وتقديم الدعم الذي تحتاجه بسرعة واحترافية. لا تتردد في التواصل معنا لأي مساعدة أو معلومات إضافية.',
                            'content_key' => 'description',
                        ],
                    ],
                ],
            ])
        ];

        BlockContent::insert($contactUsBannerArabicBlockContents);

        $contactUsBannerEnglishBlockContents = [
            'page_id' => 7,
            'section_id' => 21,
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
