<?php

namespace Database\Seeders;

use App\Models\TeamMember;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TeamMemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $teamMembers = [
            [
                'name_en' => 'Bassam Dallah',
                'name_ar' => 'بسام دلّبه',
                'email' => 'bassam@dellbahwood.com',
                'phone' => '+970 59 234 5678',
                'position' => 'General Manager',
                'department' => 'Management',
                'experience_level' => 'lead',
                'bio' => 'Experienced leader with over 15 years in the wood industry, specializing in strategic planning and team management.',
                'skills' => 'Strategic Planning, Team Leadership, Business Development, Operations Management',
                'linkedin_url' => 'https://linkedin.com/in/bassam-dallah',
                'is_active' => true,
                'is_featured' => true,
            ],
            [
                'name_en' => 'Ahmed Dallah',
                'name_ar' => 'أحمد دلّبه',
                'email' => 'ahmed@dellbahwood.com',
                'phone' => '+970 59 234 5679',
                'position' => 'Production Manager',
                'department' => 'Production',
                'experience_level' => 'senior',
                'bio' => 'Dedicated production manager with expertise in quality control and process optimization.',
                'skills' => 'Quality Control, Process Optimization, Team Management, Wood Processing',
                'linkedin_url' => 'https://linkedin.com/in/ahmed-dallah',
                'is_active' => true,
                'is_featured' => false,
            ],
            [
                'name_en' => 'Sara Al-Masri',
                'name_ar' => 'سارة علي المصري',
                'email' => 'sara@dellbahwood.com',
                'phone' => '+970 59 234 5680',
                'position' => 'Design Specialist',
                'department' => 'Design',
                'experience_level' => 'mid',
                'bio' => 'Creative design specialist with a passion for innovative wood furniture design and customer satisfaction.',
                'skills' => 'Furniture Design, CAD Software, 3D Modeling, Customer Relations',
                'linkedin_url' => 'https://linkedin.com/in/sara-almasri',
                'twitter_url' => 'https://twitter.com/sara_designs',
                'is_active' => true,
                'is_featured' => true,
            ],
            [
                'name_en' => 'Mohammed Hassan',
                'name_ar' => 'محمد حسن',
                'email' => 'mohammed@dellbahwood.com',
                'phone' => '+970 59 234 5681',
                'position' => 'Sales Representative',
                'department' => 'Sales',
                'experience_level' => 'mid',
                'bio' => 'Results-driven sales professional with strong customer relationship skills and deep knowledge of wood products.',
                'skills' => 'Sales, Customer Relations, Product Knowledge, Negotiation',
                'linkedin_url' => 'https://linkedin.com/in/mohammed-hassan',
                'is_active' => true,
                'is_featured' => false,
            ],
            [
                'name_en' => 'Fatima Al-Zahra',
                'name_ar' => 'فاطمة علي الزهراء',
                'email' => 'fatima@dellbahwood.com',
                'phone' => '+970 59 234 5682',
                'position' => 'Quality Assurance Specialist',
                'department' => 'Quality Control',
                'experience_level' => 'senior',
                'bio' => 'Detail-oriented quality assurance specialist ensuring the highest standards in all our wood products.',
                'skills' => 'Quality Assurance, Testing, Standards Compliance, Problem Solving',
                'linkedin_url' => 'https://linkedin.com/in/fatima-alzahra',
                'is_active' => true,
                'is_featured' => false,
            ],
        ];

        foreach ($teamMembers as $member) {
            TeamMember::create($member);
        }
    }
}
