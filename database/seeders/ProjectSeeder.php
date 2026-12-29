<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\Technology;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $categoryIds = ProjectCategory::query()->pluck('id', 'slug');
        $technologyIds = Technology::query()->pluck('id', 'slug');

        $projects = [
            ['debts-markets-system', 'نظام إدارة الديون والأسواق', 'admin-systems', true, ['laravel', 'php', 'mysql', 'livewire', 'tailwind-css'], 'تشتت سجلات الديون بين دفاتر وملفات يصعب مراجعتها.', 'منصة مركزية لإدارة العملاء والمديونيات والدفعات والتنبيهات.'],
            ['tickets-support-system', 'نظام التذاكر والدعم الفني', 'operational-systems', true, ['laravel', 'livewire', 'mysql', 'rest-api'], 'طلبات الدعم كانت تصل عبر قنوات مختلفة دون تتبع أو أولوية واضحة.', 'نظام تذاكر يصنف البلاغات ويقيس زمن الاستجابة ويرفع جودة الخدمة.'],
            ['hr-attendance-system', 'نظام الموارد البشرية والحضور', 'admin-systems', true, ['laravel', 'mysql', 'alpine-js', 'tailwind-css'], 'إدارة الحضور والإجازات والرواتب كانت تستهلك وقتاً كبيراً شهرياً.', 'حل HR متكامل يربط ملفات الموظفين بالحضور والطلبات والتقارير.'],
            ['electronic-archive-system', 'نظام الأرشفة الإلكترونية', 'admin-systems', false, ['laravel', 'mysql', 'livewire', 'cloudflare'], 'صعوبة الوصول للوثائق ومخاطر فقدان النسخ الورقية.', 'أرشيف رقمي بصلاحيات دقيقة وبحث سريع وتصنيفات مرنة.'],
            ['inventory-system', 'نظام إدارة المخازن', 'operational-systems', true, ['laravel', 'php', 'mysql', 'bootstrap'], 'عدم وضوح الكميات والحركات بين المستودعات أدى إلى أخطاء تشغيلية.', 'نظام مخازن يتابع الجرد والحركات والتنبيهات وتقارير التكلفة.'],
            ['schools-platform', 'منصة إدارة المدارس', 'education-systems', false, ['laravel', 'livewire', 'mysql', 'tailwind-css'], 'توزع بيانات الطلاب والحضور والدرجات بين ملفات متعددة.', 'منصة موحدة للطلاب والمعلمين والدرجات والتواصل مع أولياء الأمور.'],
            ['clinics-management-system', 'نظام إدارة العيادات', 'medical-systems', false, ['laravel', 'mysql', 'rest-api', 'alpine-js'], 'تنظيم المواعيد والملفات الطبية والفواتير كان يحتاج إلى ربط أوضح.', 'نظام عيادات يدير رحلة المريض من الحجز حتى الفاتورة والتقرير.'],
            ['complete-ecommerce-store', 'متجر إلكتروني متكامل', 'ecommerce', true, ['laravel', 'mysql', 'tailwind-css', 'cloudflare'], 'الحاجة إلى قناة بيع إلكترونية قابلة للإدارة والتوسع.', 'متجر متكامل للمنتجات والطلبات والدفع والشحن ولوحات التقارير.'],
        ];

        foreach ($projects as $index => [$slug, $name, $categorySlug, $featured, $techSlugs, $problem, $solution]) {
            $project = Project::query()->firstOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $categoryIds[$categorySlug] ?? null,
                    'name' => $name,
                    'short_description' => $solution,
                    'description' => 'مشروع تجريبي يعرض طريقة ALPHA WAVE TECH في تحويل الاحتياج التشغيلي إلى نظام رقمي واضح، آمن، وقابل للتطوير مع تجربة عربية احترافية.',
                    'problem' => $problem,
                    'solution' => $solution,
                    'goals' => ['توحيد البيانات', 'تقليل العمل اليدوي', 'رفع جودة التقارير', 'تحسين تجربة المستخدم'],
                    'results' => 'تحسن وضوح العمليات، وتسارعت المتابعة اليومية، وأصبحت الإدارة قادرة على قياس الأداء من لوحة واحدة.',
                    'client_name' => 'عميل تجريبي',
                    'show_client_name' => false,
                    'duration' => ($index + 6).' أسابيع',
                    'status' => 'completed',
                    'live_url' => null,
                    'demo_url' => null,
                    'github_url' => null,
                    'is_featured' => $featured,
                    'is_published' => true,
                    'sort_order' => $index + 1,
                    'views_count' => 0,
                    'seo_title' => $name.' | أعمال ALPHA WAVE TECH',
                    'seo_description' => $solution,
                    'og_image' => null,
                ],
            );

            $project->technologies()->sync(collect($techSlugs)->map(fn (string $slug) => $technologyIds[$slug] ?? null)->filter()->values()->all());

            foreach (['تحليل العمليات', 'لوحة تحكم عربية', 'صلاحيات وتقارير', 'جاهزية للتوسع'] as $featureIndex => $feature) {
                $project->features()->firstOrCreate(
                    ['title' => $feature],
                    [
                        'description' => 'ميزة أساسية ضمن '.$name.' تساعد الفريق على إدارة العمل اليومي بكفاءة أعلى.',
                        'sort_order' => $featureIndex + 1,
                    ],
                );
            }
        }
    }
}
