<?php

namespace Database\Seeders;

use App\Models\ProjectCategory;
use Illuminate\Database\Seeder;

class ProjectCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['admin-systems', 'أنظمة إدارية', 'حلول لإدارة العمليات الداخلية والموارد والتقارير.', 'briefcase'],
            ['education-systems', 'أنظمة تعليمية', 'منصات للمدارس والجامعات والتدريب.', 'academic-cap'],
            ['medical-systems', 'أنظمة طبية', 'أنظمة للعيادات والمختبرات والصيدليات.', 'heart'],
            ['ecommerce', 'تجارة إلكترونية', 'متاجر ومنصات بيع وخدمات رقمية.', 'shopping-cart'],
            ['company-sites', 'مواقع شركات', 'مواقع تعريفية وبوابات محتوى.', 'globe-alt'],
            ['operational-systems', 'أنظمة تشغيلية', 'حلول متابعة للصيانة والدعم والتشغيل.', 'cog-6-tooth'],
        ];

        foreach ($categories as $index => [$slug, $name, $description, $icon]) {
            ProjectCategory::query()->updateOrCreate(
                ['slug' => $slug],
                compact('name', 'description', 'icon') + ['image' => null, 'is_published' => true, 'sort_order' => $index + 1],
            );
        }
    }
}
