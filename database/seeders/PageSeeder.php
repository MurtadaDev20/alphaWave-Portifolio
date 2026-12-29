<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\PageSection;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            ['about', 'من نحن', 'نحن ALPHA WAVE TECH، فريق يصمم ويبني أنظمة رقمية عملية للشركات التي تريد تشغيل أعمالها بوضوح وكفاءة.', 'about'],
            ['privacy', 'سياسة الخصوصية', 'نحترم خصوصيتك ونستخدم بيانات النماذج فقط للتواصل حول طلبك أو تقديم الخدمة المطلوبة. لا نبيع بياناتك لأي طرف ثالث.', 'privacy'],
            ['terms', 'الشروط والأحكام', 'استخدامك لموقع ALPHA WAVE TECH يعني موافقتك على أن المحتوى تعريفي، وأن عروض الأسعار والالتزامات النهائية تصدر ضمن اتفاق مستقل لكل مشروع.', 'terms'],
        ];

        foreach ($pages as $index => [$slug, $title, $content, $template]) {
            Page::query()->firstOrCreate(
                ['slug' => $slug],
                [
                    'title' => $title,
                    'content' => $content,
                    'cover_image' => null,
                    'template' => $template,
                    'is_published' => true,
                    'sort_order' => $index + 1,
                    'seo_title' => $title.' | ALPHA WAVE TECH',
                    'seo_description' => mb_substr($content, 0, 150),
                ],
            );
        }

        foreach ($this->homeSections() as $index => $section) {
            PageSection::query()->firstOrCreate(
                ['page_id' => null, 'key' => $section['key']],
                $section + ['is_visible' => true, 'sort_order' => $index + 1],
            );
        }
    }

    private function homeSections(): array
    {
        return [
            [
                'key' => 'hero',
                'title' => 'نحوّل فكرتك إلى نظام رقمي متكامل',
                'subtitle' => 'نصنع أنظمة إلكترونية... وليس مجرد مواقع',
                'content' => 'حلول برمجية عربية احترافية للشركات: مواقع، أنظمة إدارية، متاجر، لوحات تحكم، واستضافة مدارة.',
                'buttons' => [
                    ['label' => 'ابدأ مشروعك', 'route' => 'request-project', 'variant' => 'primary'],
                    ['label' => 'استعرض المشاريع', 'route' => 'projects.index', 'variant' => 'secondary'],
                    ['label' => 'تواصل واتساب', 'url' => 'https://wa.me/9647845230250', 'variant' => 'secondary'],
                ],
                'settings' => ['badge' => 'ALPHA WAVE TECH', 'network_bg' => true],
            ],
            [
                'key' => 'about',
                'title' => 'شريك تقني يبني حول احتياجك الحقيقي',
                'subtitle' => 'من الفكرة إلى التشغيل',
                'content' => 'نحلل العمل، نصمم تجربة الاستخدام، نطور النظام، ثم نطلقه وندعمه حتى يصبح جزءاً مستقراً من عملياتك اليومية.',
                'buttons' => [['label' => 'تعرف علينا', 'route' => 'about', 'variant' => 'secondary']],
                'settings' => ['points' => ['تحليل عميق قبل البرمجة', 'تصميم عربي واضح', 'تطوير Laravel مستقر', 'دعم وتحسين بعد الإطلاق']],
            ],
            ['key' => 'services', 'title' => 'خدمات تقنية متكاملة', 'subtitle' => 'كل ما تحتاجه لبناء وتشغيل نظامك', 'content' => 'نغطي مراحل المشروع من الاستشارة والتصميم إلى التطوير والاستضافة والدعم.', 'buttons' => [], 'settings' => []],
            ['key' => 'systems', 'title' => 'أنظمة جاهزة للتخصيص', 'subtitle' => 'حلول قابلة للتطويع حسب مجال عملك', 'content' => 'نملك خبرة في بناء أنظمة تشغيلية وإدارية وتعليمية وطبية وتجارية.', 'buttons' => [], 'settings' => []],
            ['key' => 'projects', 'title' => 'نماذج من أعمالنا', 'subtitle' => 'حلول عملية قابلة للقياس', 'content' => 'مشاريع توضّح طريقة تحويل المشكلة التشغيلية إلى منصة رقمية واضحة.', 'buttons' => [], 'settings' => []],
            [
                'key' => 'why_us',
                'title' => 'لماذا تختار ALPHA WAVE TECH؟',
                'subtitle' => 'جودة في القرار قبل جودة الكود',
                'content' => 'نوازن بين سرعة الإنجاز، وضوح التجربة، واستقرار البنية.',
                'buttons' => [],
                'settings' => ['items' => [
                    ['title' => 'تحليل قبل التنفيذ', 'description' => 'نفهم الإجراءات والصلاحيات والتقارير قبل كتابة الكود.'],
                    ['title' => 'تصميم عربي احترافي', 'description' => 'واجهات RTL واضحة ومناسبة للمستخدمين في المنطقة.'],
                    ['title' => 'بنية قابلة للتوسع', 'description' => 'Laravel وقواعد بيانات منظمة وتكاملات قابلة للنمو.'],
                    ['title' => 'تسليم ودعم', 'description' => 'تدريب، توثيق، وصيانة بعد الإطلاق.'],
                ]],
            ],
            [
                'key' => 'process',
                'title' => 'آلية عمل واضحة من 9 خطوات',
                'subtitle' => 'رحلة منظمة تقلل المفاجآت',
                'content' => 'نقسم المشروع إلى مراحل قابلة للمراجعة حتى تعرف ما يتم بناؤه ومتى.',
                'buttons' => [],
                'settings' => ['steps' => ['الاستقبال', 'تحليل المتطلبات', 'تحديد النطاق', 'تصميم التجربة', 'تصميم الواجهات', 'التطوير', 'الاختبار', 'الإطلاق', 'الدعم والتحسين']],
            ],
            ['key' => 'technologies', 'title' => 'تقنيات موثوقة', 'subtitle' => 'Stack عملي للإنتاج', 'content' => 'نعتمد أدوات وتقنيات مستقرة لبناء حلول آمنة وسريعة وقابلة للصيانة.', 'buttons' => [], 'settings' => []],
            ['key' => 'testimonials', 'title' => 'ماذا يقول عملاؤنا؟', 'subtitle' => 'ثقة مبنية على نتائج', 'content' => 'آراء من جهات تجريبية توضّح أثر الأنظمة على العمل اليومي.', 'buttons' => [], 'settings' => []],
            ['key' => 'faqs', 'title' => 'أسئلة شائعة', 'subtitle' => 'إجابات قبل بداية المشروع', 'content' => 'تعرف على طريقة العمل، المدد، التكلفة، والدعم.', 'buttons' => [], 'settings' => []],
            [
                'key' => 'cta',
                'title' => 'جاهز لتحويل فكرتك إلى نظام؟',
                'subtitle' => 'ابدأ بخطوة واضحة',
                'content' => 'أرسل تفاصيل مشروعك وسنعود لك بخطة مبدئية ونطاق تنفيذ مناسب.',
                'buttons' => [
                    ['label' => 'طلب مشروع', 'route' => 'request-project', 'variant' => 'primary'],
                    ['label' => 'تواصل واتساب', 'url' => 'https://wa.me/9647845230250', 'variant' => 'secondary'],
                ],
                'settings' => [],
            ],
        ];
    }
}
