<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Services\SettingsService;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = app(SettingsService::class);

        foreach (self::defaults() as $group => $items) {
            foreach ($items as $key => $value) {
                // Never overwrite values already saved from the panel.
                if (! Setting::query()->where('key', $key)->exists()) {
                    $settings->set($key, $value, $group);
                }
            }
        }
    }

    public static function defaults(): array
    {
        return [
            'general' => [
                'company_name_ar' => 'ألفا ويف تك',
                'company_name_en' => 'ALPHA WAVE TECH',
                'tagline' => 'نحوّل فكرتك إلى نظام رقمي متكامل',
                'tagline_alt' => 'نصنع أنظمة إلكترونية... وليس مجرد مواقع',
                'about_short' => 'نقدم حلولاً برمجية مبتكرة تلبي احتياجات عملك، مع فريق محترف يركز على الجودة لتحقيق أهدافك الرقمية.',
                'about_long' => 'ALPHA WAVE TECH شركة تقنية تبني مواقع وتطبيقات وأنظمة تشغيلية مخصصة للشركات والجهات التي تحتاج إلى حلول عملية قابلة للتوسع. نبدأ من فهم العمليات، ثم نصمم تجربة واضحة، ونطور بنية مستقرة، ونستمر في التحسين والدعم بعد الإطلاق.',
                'copyright' => 'جميع الحقوق محفوظة',
            ],
            'contact' => [
                'phone' => '0784 523 0250',
                'whatsapp' => '+9647845230250',
                'email' => null,
                'address' => 'العراق',
                'working_hours' => null,
            ],
            'appearance' => [
                'primary_color' => '#10C76A',
                'accent_color' => '#7CF5B5',
                'secondary_color' => '#04120C',
                'card_color' => '#0B2017',
            ],
            'seo' => [
                'seo_title' => 'ALPHA WAVE TECH | ألفا ويف تك',
                'seo_description' => 'نحوّل فكرتك إلى نظام رقمي متكامل عبر تطوير المواقع، الأنظمة الإدارية، المتاجر، والاستضافة المدارة.',
                'seo_keywords' => 'تطوير أنظمة, لارافيل, مواقع شركات, متاجر إلكترونية, استضافة, ألفا ويف تك',
            ],
        ];
    }
}
