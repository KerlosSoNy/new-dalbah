<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $pages = [
            [
                'title' => 'Home',
                'key' => 'home',
                'is_published' => true,
                'published_at' => now(),
                'order' => 1,
            ],

            [
                'title' => 'About Us',
                'key' => 'aboutus',
                'is_published' => true,
                'published_at' => now(),
                'order' => 2,
            ],

            [
                'title' => 'Services',
                'key' => 'services',
                'is_published' => true,
                'published_at' => now(),
                'order' => 3,
            ],

            [
                'title' => 'Factory',
                'key' => 'factory',
                'is_published' => true,
                'published_at' => now(),
                'order' => 4,
            ],

            [
                'title' => 'Articles',
                'key' => 'articles',
                'is_published' => true,
                'published_at' => now(),
                'order' => 5,
            ],

            [
                'title' => 'Categories',
                'key' => 'categories',
                'is_published' => true,
                'published_at' => now(),
                'order' => 6,
            ],

            [
                'title' => 'Contact Us',
                'key' => 'contact',
                'is_published' => true,
                'published_at' => now(),
                'order' => 7,
            ],
        ];

        DB::table('pages')->insert($pages);

        $this->command->info('Demo pages created successfully!');
        $this->command->info('Created 3 pages.');
    }
}
