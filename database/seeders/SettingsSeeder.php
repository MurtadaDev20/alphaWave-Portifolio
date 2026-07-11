<?php

namespace Database\Seeders;

use App\Services\SettingsService;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = app(SettingsService::class);

        foreach ($this->defaults() as $group => $items) {
            foreach ($items as $key => $value) {
                $settings->set($key, $value, $group);
            }
        }
    }

    private function defaults(): array
    {
        return [
            'general' => [
                'company_name_ar' => 'ألفا ويف تك',
                'company_name_en' => 'ALPHAWAVE TECH',
                'tagline' => 'نحوّل فكرتك إلى نظام رقمي متكامل',
                'tagline_alt' => 'نصنع أنظمة إلكترونية... وليس مجرد مواقع',
                'about_short' => 'نقدم حلولاً برمجية مبتكرة تلبي احتياجات عملك، مع فريق محترف يركز على الجودة لتحقيق أهدافك الرقمية.',
                'about_long' => 'ALPHAWAVE TECH شركة تقنية تبني مواقع وتطبيقات وأنظمة تشغيلية مخصصة للشركات والجهات التي تحتاج إلى حلول عملية قابلة للتوسع. نبدأ من فهم العمليات، ثم نصمم تجربة واضحة، ونطور بنية مستقرة، ونستمر في التحسين والدعم بعد الإطلاق.',
                'copyright' => 'جميع الحقوق محفوظة',
                'logo' => '/images/logo.svg',
                'favicon' => '/favicon.ico',
                'analytics' => '',
            ],
            'contact' => [
                'phone' => '+966 50 000 0000',
                'whatsapp' => '+966500000000',
                'whatsapp_url' => 'https://wa.me/966500000000',
                'email' => 'hello@alphawave.tech',
                'address' => 'الرياض، المملكة العربية السعودية',
                'working_hours' => 'الأحد - الخميس، 9 صباحاً - 6 مساءً',
            ],
            'appearance' => [
                'theme.bg' => '#020D08',
                'theme.primary' => '#55C878',
                'theme.glow' => '#77E39A',
                'theme.white' => '#FFFFFF',
                'theme.muted' => '#D7DDD9',
                'theme.card' => '#07150E',
                'theme.border' => 'rgba(85, 200, 120, 0.20)',
                'primary_color' => '#55C878',
                'secondary_color' => '#020D08',
                'accent_color' => '#77E39A',
                'card_color' => '#07150E',
                'muted_color' => '#D7DDD9',
                'font_family' => 'IBM Plex Sans Arabic',
                'font_size_base' => 16,
                'font_weight' => 400,
                'enable_animations' => true,
                'enable_network_bg' => true,
                'card_radius' => '1rem',
                'button_radius' => '0.75rem',
            ],
            'seo' => [
                'seo_title' => 'ALPHAWAVE TECH | ألفا ويف تك',
                'seo_description' => 'نحوّل فكرتك إلى نظام رقمي متكامل عبر تطوير المواقع، الأنظمة الإدارية، المتاجر، والاستضافة المدارة.',
                'seo_keywords' => 'تطوير أنظمة, لارافيل, مواقع شركات, متاجر إلكترونية, استضافة, ألفا ويف تك',
            ],
        ];
    }
}
