<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            LanguagesSeeder::class,
            RoleSeeder::class,
            PermissionSeeder::class,
            UserSeeder::class,
            CategorySeeder::class,
            PageSeeder::class,
            PageSectionSeeder::class,
            SectionBlockSeeder::class,
            // BlockContentSeeder::class,
            BlockContentSeederUpdated::class,
            ArticleSeeder::class,
            ProductionSettingSeeder::class,
            // OurServiceSeeder::class,
            OurServiceUpdatedSeeder::class,
            ProductSeeder::class,
            ServiceFaqSeeder::class,
            TestimonialSeeder::class,
            TeamMemberSeeder::class,
        ]);
    }
}
