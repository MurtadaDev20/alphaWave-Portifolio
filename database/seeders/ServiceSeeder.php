<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['systems-analysis', 'تحليل الأنظمة والمتطلبات', 'clipboard-document-list', 'نحلل فكرة المشروع واحتياجات العمل ونحدد أفضل الحلول التقنية المناسبة.', ['ورش تحليل', 'توثيق المتطلبات', 'اختيار التقنية']],
            ['ui-ux-design', 'تصميم واجهات وتجربة المستخدم', 'sparkles', 'نصمم واجهات حديثة وسهلة الاستخدام ومتوافقة مع هوية المشروع.', ['نماذج أولية', 'تصميم RTL', 'اختبارات استخدام']],
            ['website-development', 'تطوير المواقع الإلكترونية', 'globe-alt', 'نطور مواقع تعريفية وتجارية سريعة ومتجاوبة مع مختلف الأجهزة.', ['مواقع شركات', 'صفحات هبوط', 'تهيئة SEO']],
            ['web-systems', 'تطوير أنظمة الويب', 'cpu-chip', 'نطور أنظمة إدارية وتشغيلية متكاملة حسب احتياجات كل مؤسسة.', ['صلاحيات', 'تقارير', 'سير عمل']],
            ['saas-platforms', 'تطوير منصات SaaS', 'cloud', 'ننشئ أنظمة سحابية متعددة الاشتراكات والعملاء وقابلة للتوسع.', ['تعدد العملاء', 'اشتراكات', 'فواتير']],
            ['admin-panels', 'تطوير لوحات التحكم', 'squares-2x2', 'ننشئ لوحات تحكم لإدارة البيانات والمستخدمين والتقارير والإعدادات.', ['Filament', 'تقارير', 'إدارة محتوى']],
            ['api-integration', 'ربط الأنظمة وواجهات API', 'link', 'نربط الأنظمة مع خدمات الدفع، الرسائل، التطبيقات والخدمات الخارجية.', ['REST API', 'Webhooks', 'بوابات دفع']],
            ['maintenance', 'صيانة وتطوير الأنظمة', 'wrench-screwdriver', 'نقدم خدمات الصيانة، إصلاح الأخطاء، تطوير الخصائص وتحسين الأداء.', ['تحديثات أمنية', 'إصلاح أعطال', 'تحسين أداء']],
            ['security', 'حماية وتأمين الأنظمة', 'shield-check', 'نطبق أفضل ممارسات حماية التطبيقات والبيانات وإدارة الصلاحيات.', ['مراجعة أمنية', 'صلاحيات دقيقة', 'نسخ احتياطي']],
            ['deployment', 'رفع وتشغيل المواقع', 'rocket-launch', 'نقوم برفع وتشغيل المواقع والأنظمة على السيرفرات والاستضافات المناسبة.', ['نشر إنتاج', 'SSL', 'مراقبة']],
            ['linux-servers', 'إدارة سيرفرات Linux', 'server-stack', 'إعداد وتهيئة سيرفرات Linux وتشغيل مشاريع الويب عليها.', ['Ubuntu', 'Nginx', 'PHP-FPM']],
            ['windows-servers', 'إدارة Windows Server', 'computer-desktop', 'رفع وتشغيل الأنظمة على Windows Server وإعداد IIS وقواعد البيانات.', ['IIS', 'SQL Server', 'مهام مجدولة']],
            ['hosting', 'حجز الاستضافة', 'building-library', 'توفير وإعداد الاستضافات المناسبة للمواقع والأنظمة.', ['Shared', 'VPS', 'Cloud']],
            ['domains', 'حجز وربط الدومينات', 'globe-americas', 'حجز أسماء النطاقات وربطها بالموقع وإعداد DNS وSSL.', ['DNS', 'Email', 'SSL']],
            ['backup-monitoring', 'النسخ الاحتياطي والمراقبة', 'circle-stack', 'إعداد نسخ احتياطية دورية ومراقبة حالة النظام والسيرفر.', ['Backup', 'Monitoring', 'تنبيهات']],
        ];

        foreach ($services as $index => [$slug, $name, $icon, $short, $features]) {
            Service::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $name,
                    'icon' => $icon,
                    'image' => null,
                    'short_description' => $short,
                    'description' => $short.' نعمل وفق مراحل واضحة تبدأ بالتحليل وتنتهي بإطلاق مستقر مدعوم بتوثيق ودعم فني.',
                    'features' => $features,
                    'is_published' => true,
                    'show_on_homepage' => true,
                    'sort_order' => $index + 1,
                    'seo_title' => $name.' | ALPHAWAVE TECH',
                    'seo_description' => $short,
                ],
            );
        }

        // Hide legacy demo services that are not part of the official catalog.
        Service::query()
            ->whereNotIn('slug', collect($services)->pluck(0)->all())
            ->update(['is_published' => false, 'show_on_homepage' => false]);
    }
}
