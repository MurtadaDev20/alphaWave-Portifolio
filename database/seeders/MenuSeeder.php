<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $header = Menu::query()->firstOrCreate(
            ['location' => 'header'],
            ['name' => 'القائمة الرئيسية', 'is_active' => true],
        );

        $footer = Menu::query()->firstOrCreate(
            ['location' => 'footer'],
            ['name' => 'روابط التذييل', 'is_active' => true],
        );

        $headerItems = [
            ['الرئيسية', 'home', '/'],
            ['من نحن', 'about', '/about'],
            ['الخدمات', 'services', '/services'],
            ['الأنظمة', 'systems', '/systems'],
            ['المشاريع', 'projects.index', '/projects'],
            ['الاستضافة والسيرفرات', 'hosting', '/hosting'],
            ['تواصل معنا', 'contact', '/contact'],
        ];

        $footerItems = [
            ['الخدمات', 'services', '/services'],
            ['الأنظمة', 'systems', '/systems'],
            ['المشاريع', 'projects.index', '/projects'],
            ['الاستضافة والسيرفرات', 'hosting', '/hosting'],
            ['آلية العمل', 'process', '/process'],
            ['الأسئلة الشائعة', 'faqs', '/faqs'],
            ['سياسة الخصوصية', 'privacy', '/privacy'],
            ['الشروط والأحكام', 'terms', '/terms'],
        ];

        foreach ($headerItems as $index => [$title, $route, $url]) {
            $header->allItems()->firstOrCreate(
                ['title' => $title],
                ['route_name' => $route, 'url' => $url, 'target' => '_self', 'is_visible' => ! in_array($route, ['home', 'hosting'], true), 'sort_order' => $index + 1],
            );
        }

        foreach ($footerItems as $index => [$title, $route, $url]) {
            $footer->allItems()->firstOrCreate(
                ['title' => $title],
                ['route_name' => $route, 'url' => $url, 'target' => '_self', 'is_visible' => true, 'sort_order' => $index + 1],
            );
        }
    }
}
