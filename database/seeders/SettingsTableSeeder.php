<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingsTableSeeder extends Seeder
{
    public function run()
    {
        $settings = [
            [
                'setting_key' => 'site_title',
                'setting_value' => 'BlogSphere',
                'setting_type' => 'string',
                'setting_group' => 'general',
                'description' => 'Website title',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'setting_key' => 'site_description',
                'setting_value' => 'Your gateway to knowledge and inspiration',
                'setting_type' => 'string',
                'setting_group' => 'general',
                'description' => 'Website description',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'setting_key' => 'site_url',
                'setting_value' => 'https://yourblog.com',
                'setting_type' => 'string',
                'setting_group' => 'general',
                'description' => 'Website URL',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'setting_key' => 'admin_email',
                'setting_value' => 'admin@blogsphere.com',
                'setting_type' => 'string',
                'setting_group' => 'general',
                'description' => 'Administrator email',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'setting_key' => 'posts_per_page',
                'setting_value' => '10',
                'setting_type' => 'number',
                'setting_group' => 'reading',
                'description' => 'Number of posts to show per page',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'setting_key' => 'comment_moderation',
                'setting_value' => '1',
                'setting_type' => 'boolean',
                'setting_group' => 'discussion',
                'description' => 'Require comment moderation',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ];

        DB::table('settings')->insert($settings);
    }
}