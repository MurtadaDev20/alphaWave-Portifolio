<?php

namespace Database\Seeders;

use App\Models\Counter;
use Illuminate\Database\Seeder;

class CounterSeeder extends Seeder
{
    public function run(): void
    {
        $counters = [
            ['completed_projects', 'المشاريع المنجزة', 48, '+', 'briefcase'],
            ['clients', 'العملاء', 35, '+', 'users'],
            ['developed_systems', 'الأنظمة المطورة', 34, '+', 'server'],
            ['experience_years', 'سنوات الخبرة', 7, '+', 'calendar'],
            ['client_satisfaction', 'نسبة رضا العملاء', 98, '%', 'star'],
        ];

        foreach ($counters as $index => [$key, $label, $value, $suffix, $icon]) {
            Counter::query()->updateOrCreate(
                ['key' => $key],
                compact('label', 'value', 'suffix', 'icon') + ['is_visible' => true, 'sort_order' => $index + 1],
            );
        }
    }
}
