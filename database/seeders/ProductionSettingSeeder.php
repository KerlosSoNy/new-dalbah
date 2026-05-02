<?php


namespace Database\Seeders;

use App\Enums\SettingLevelEnum;
use App\Models\BusinessSetting;
use App\Models\SettingLevel;
use Illuminate\Database\Seeder;

class ProductionSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Production Setting Level
        $settingLevel = SettingLevel::create([
            'name' => 'Production Settings',
            'description' => 'Production environment settings for the application',
            'level' => SettingLevelEnum::Production,
            'version' => '1.0.0',
        ]);

        // Define all the business settings based on the form fields
        $businessSettings = [
            // Company Information
            [
                'key_name' => 'business_name_en',
                'value' => 'Bassam Dallabah Sons Company for Wood Trading',
                'settings_type' => 'string',
                'setting_level_id' => $settingLevel->id,
            ],
            [
                'key_name' => 'business_address_en',
                'value' => 'Palestine, West Bank, Jenin, Palestine Street, Dalbah Wood Trading Building',
                'settings_type' => 'string',
                'setting_level_id' => $settingLevel->id,
            ],
            [
                'key_name' => 'work_field_en',
                'value' => 'Wood Trading',
                'settings_type' => 'string',
                'setting_level_id' => $settingLevel->id,
            ],
            [
                'key_name' => 'business_name_ar',
                'value' => 'شركة أبناء بسام دلبح لتجارة الأخشاب',
                'settings_type' => 'string',
                'setting_level_id' => $settingLevel->id,
            ],
            [
                'key_name' => 'business_address_ar',
                'value' => 'فلسطين, الضفة الغربية, جنين, شارع فلسطين, مبنى شركة دلبح للأخشاب',
                'settings_type' => 'string',
                'setting_level_id' => $settingLevel->id,
            ],
            [
                'key_name' => 'work_field_ar',
                'value' => 'تجارة الأخشاب',
                'settings_type' => 'string',
                'setting_level_id' => $settingLevel->id,
            ],
            [
                'key_name' => 'business_contact_number',
                'value' => '00970-599438266',
                'settings_type' => 'string',
                'setting_level_id' => $settingLevel->id,
            ],
            [
                'key_name' => 'business_contact_email',
                'value' => 'dalbahwood@gmail.com',
                'settings_type' => 'string',
                'setting_level_id' => $settingLevel->id,
            ],
            [
                'key_name' => 'business_support_number',
                'value' => '0097042438266',
                'settings_type' => 'string',
                'setting_level_id' => $settingLevel->id,
            ],
            [
                'key_name' => 'business_support_email',
                'value' => 'support@dalbah.com',
                'settings_type' => 'string',
                'setting_level_id' => $settingLevel->id,
            ],
            [
                'key_name' => 'trade_licence_number',
                'value' => '562195909',
                'settings_type' => 'string',
                'setting_level_id' => $settingLevel->id,
            ],
            [
                'key_name' => 'company_copyright_text',
                'value' => '© 2024 Dalbah Company. All rights reserved.',
                'settings_type' => 'string',
                'setting_level_id' => $settingLevel->id,
            ],
            // Social Media Links
            [
                'key_name' => 'facebook_url',
                'value' => 'https://facebook.com/dalbah',
                'settings_type' => 'string',
                'setting_level_id' => $settingLevel->id,
            ],
            [
                'key_name' => 'twitter_url',
                'value' => 'https://twitter.com/dalbah',
                'settings_type' => 'string',
                'setting_level_id' => $settingLevel->id,
            ],
            [
                'key_name' => 'instagram_url',
                'value' => 'https://instagram.com/dalbah',
                'settings_type' => 'string',
                'setting_level_id' => $settingLevel->id,
            ],
            [
                'key_name' => 'linkedin_url',
                'value' => 'https://linkedin.com/company/dalbah',
                'settings_type' => 'string',
                'setting_level_id' => $settingLevel->id,
            ],
            [
                'key_name' => 'youtube_url',
                'value' => 'https://youtube.com/@dalbah',
                'settings_type' => 'string',
                'setting_level_id' => $settingLevel->id,
            ],
            [
                'key_name' => 'tiktok_url',
                'value' => 'https://tiktok.com/@dalbah',
                'settings_type' => 'string',
                'setting_level_id' => $settingLevel->id,
            ],
            // Map Coordinates 32.468559335588026, 35.300215913493304
            [
                'key_name' => 'latitude',
                'value' => '32.468559335588026',
                'settings_type' => 'string',
                'setting_level_id' => $settingLevel->id,
            ],
            [
                'key_name' => 'longitude',
                'value' => '35.300215913493304',
                'settings_type' => 'string',
                'setting_level_id' => $settingLevel->id,
            ],
            // Terms and Conditions
            [
                'key_name' => 'privacy_policy',
                'value' => '<h2>Privacy Policy</h2><p>This Privacy Policy describes how Logica Company ("we," "us," or "our") collects, uses, and shares your personal information when you visit our website or use our services.</p><h3>Information We Collect</h3><p>We collect information you provide directly to us, such as when you create an account, make a purchase, or contact us for support.</p><h3>How We Use Your Information</h3><p>We use the information we collect to provide, maintain, and improve our services, communicate with you, and ensure the security of our platform.</p><h3>Information Sharing</h3><p>We do not sell, trade, or otherwise transfer your personal information to third parties without your consent, except as described in this policy.</p>',
                'settings_type' => 'text',
                'setting_level_id' => $settingLevel->id,
            ],
            [
                'key_name' => 'legal',
                'value' => '<h2>Legal Terms and Conditions</h2><p>By using our website and services, you agree to be bound by these terms and conditions.</p><h3>Acceptance of Terms</h3><p>By accessing and using this website, you accept and agree to be bound by the terms and provision of this agreement.</p><h3>Use License</h3><p>Permission is granted to temporarily download one copy of the materials (information or software) on Logica Company\'s website for personal, non-commercial transitory viewing only.</p><h3>Disclaimer</h3><p>The materials on Logica Company\'s website are provided on an \'as is\' basis. Logica Company makes no warranties, expressed or implied, and hereby disclaims and negates all other warranties including without limitation, implied warranties or conditions of merchantability, fitness for a particular purpose, or non-infringement of intellectual property or other violation of rights.</p>',
                'settings_type' => 'text',
                'setting_level_id' => $settingLevel->id,
            ],
        ];

        // Insert all business settings
        foreach ($businessSettings as $setting) {
            BusinessSetting::create($setting);
        }

        $this->command->info('Production settings seeded successfully!');
        $this->command->info("Created SettingLevel ID: {$settingLevel->id}");
        $this->command->info("Created " . count($businessSettings) . " business settings");
    }
}
