<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedSettings();
        $this->command->info('DemoDataSeeder — only settings seeded.');
    }

    private function seedSettings(): void
    {
        $settings = [
            'site_name' => 'PEN News',
            'site_tagline' => 'প্রাথমিক শিক্ষার সংবাদ',
            'site_logo' => null,
            'site_favicon' => null,
            'social_facebook' => null,
            'social_twitter' => null,
            'social_youtube' => null,
            'footer_text' => '',
            'footer_email' => '',
            'contact_email' => '',
            'contact_phone' => '',
            'contact_address' => '',
            'about_text' => '',
            'maintenance_mode' => '0',
            'meta_keywords' => '',
            'google_analytics_id' => null,
        ];

        foreach ($settings as $key => $value) {
            Setting::firstOrCreate(['key' => $key], ['value' => $value]);
        }

        $this->command->info('Default settings seeded.');
    }
}
