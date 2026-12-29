<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    /** Sample content only: hidden until it is replaced with real entries from the panel. */
    public function run(): void
    {
        $items = [
            ['شركة مدار الأعمال', 'فريق ألفا ويف تك فهم احتياجنا بسرعة وحوّله إلى نظام عملي قلل الأخطاء اليومية ورفع وضوح التقارير.'],
            ['مؤسسة أفق التشغيل', 'أكثر ما أعجبنا هو التنظيم في التحليل والتسليم. النظام أصبح جزءاً أساسياً من عمل الفريق.'],
            ['مجموعة نمو الرقمية', 'التجربة كانت احترافية من التصميم حتى الإطلاق، والدعم بعد التسليم كان سريعاً وواضحاً.'],
            ['شركة روافد الحلول', 'حصلنا على لوحة تحكم عربية سهلة الاستخدام، مع صلاحيات دقيقة وتقارير ساعدت الإدارة كثيراً.'],
            ['منصة بداية للتجارة', 'المتجر الإلكتروني تم إطلاقه بشكل مستقر وسريع، مع مرونة عالية لإدارة المنتجات والطلبات.'],
        ];

        foreach ($items as $index => [$company, $content]) {
            Testimonial::query()->firstOrCreate(
                ['company' => $company],
                [
                    'client_name' => 'ممثل '.$company,
                    'avatar' => null,
                    'content' => $content,
                    'rating' => 5,
                    'is_published' => false,
                    'sort_order' => $index + 1,
                ],
            );
        }
    }
}
