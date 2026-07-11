<?php

namespace Database\Seeders;

use App\Models\TeamMember;
use Illuminate\Database\Seeder;

class TeamMemberSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            ['أحمد السالم', 'قائد الحلول البرمجية', ['Laravel', 'Architecture', 'APIs']],
            ['ليان الحربي', 'مصممة تجربة المستخدم', ['UI/UX', 'RTL Design', 'Prototyping']],
            ['مازن العتيبي', 'مهندس نظم وتشغيل', ['Linux', 'Nginx', 'Monitoring']],
            ['نورة القحطاني', 'مديرة مشاريع تقنية', ['Analysis', 'Delivery', 'QA']],
        ];

        foreach ($members as $index => [$name, $jobTitle, $skills]) {
            TeamMember::query()->updateOrCreate(
                ['name' => $name],
                [
                    'job_title' => $jobTitle,
                    'photo' => null,
                    'bio' => 'عضو ضمن فريق ALPHAWAVE TECH يساهم في تحويل المتطلبات إلى حلول رقمية مستقرة وسهلة الاستخدام.',
                    'skills' => $skills,
                    'social_links' => [],
                    'email' => null,
                    'sort_order' => $index + 1,
                    'is_published' => true,
                ],
            );
        }
    }
}
