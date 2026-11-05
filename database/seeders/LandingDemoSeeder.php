<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LandingDemoSeeder extends Seeder
{
    public function run(): void
    {
        /*
         * Clearly marked demo settings.
         * Real branding and product content will be entered by admin.
         */
        $settings = [
            'site_name' => [
                'value' => 'Demo Electronics Landing',
                'type' => 'text',
                'group' => 'general',
            ],
            'site_logo' => [
                'value' => null,
                'type' => 'image',
                'group' => 'branding',
            ],
            'site_favicon' => [
                'value' => null,
                'type' => 'image',
                'group' => 'branding',
            ],
            'brand_primary_color' => [
                'value' => '#2563eb',
                'type' => 'color',
                'group' => 'branding',
            ],
            'brand_secondary_color' => [
                'value' => '#0f172a',
                'type' => 'color',
                'group' => 'branding',
            ],
            'currency_symbol' => [
                'value' => 'Rs',
                'type' => 'text',
                'group' => 'commerce',
            ],
            'currency_position' => [
                'value' => 'before',
                'type' => 'text',
                'group' => 'commerce',
            ],
            'default_locale' => [
                'value' => 'en',
                'type' => 'text',
                'group' => 'localization',
            ],
            'arabic_enabled' => [
                'value' => '0',
                'type' => 'boolean',
                'group' => 'localization',
            ],
            'packages_enabled' => [
                'value' => '0',
                'type' => 'boolean',
                'group' => 'commerce',
            ],
            'announcement_enabled' => [
                'value' => '0',
                'type' => 'boolean',
                'group' => 'general',
            ],
            'announcement_text' => [
                'value' => '',
                'type' => 'text',
                'group' => 'general',
            ],
        ];

        foreach ($settings as $key => $setting) {
            DB::table('site_settings')->updateOrInsert(
                ['key' => $key],
                [
                    'value' => $setting['value'],
                    'type' => $setting['type'],
                    'group' => $setting['group'],
                    'is_public' => true,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }

        /*
         * Default landing page sections.
         */
        $sections = [
            ['key' => 'hero', 'name' => 'Hero Section', 'sort_order' => 1],
            ['key' => 'banners', 'name' => 'Promotional Banners', 'sort_order' => 2],
            ['key' => 'product', 'name' => 'Product Details', 'sort_order' => 3],
            ['key' => 'features', 'name' => 'Features and Benefits', 'sort_order' => 4],
            ['key' => 'specifications', 'name' => 'Specifications', 'sort_order' => 5],
            ['key' => 'packages', 'name' => 'Packages and Offers', 'sort_order' => 6],
            ['key' => 'reviews', 'name' => 'Customer Reviews', 'sort_order' => 7],
            ['key' => 'faqs', 'name' => 'Frequently Asked Questions', 'sort_order' => 8],
            ['key' => 'trust_badges', 'name' => 'Trust and Delivery Information', 'sort_order' => 9],
            ['key' => 'order_form', 'name' => 'Cash on Delivery Order Form', 'sort_order' => 10],
        ];

        foreach ($sections as $section) {
            DB::table('landing_sections')->updateOrInsert(
                ['key' => $section['key']],
                [
                    'name' => $section['name'],
                    'is_enabled' => true,
                    'sort_order' => $section['sort_order'],
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }

        /*
         * Demo-only product.
         * No real specifications, discounts or claims are included.
         */
        DB::table('products')->updateOrInsert(
            ['slug' => 'demo-product'],
            [
                'name' => 'Demo Product',
                'sku' => 'DEMO-001',
                'short_description' => 'Demo placeholder. Replace this content from the admin panel.',
                'description' => 'This is sample content for development only. Enter verified product details before publishing.',
                'price' => 0,
                'old_price' => null,
                'stock_status' => 'in_stock',
                'main_image' => null,
                'video_url' => null,
                'is_demo' => true,
                'is_active' => true,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }
}
