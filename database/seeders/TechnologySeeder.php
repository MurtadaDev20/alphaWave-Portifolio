<?php

namespace Database\Seeders;

use App\Models\Technology;
use Illuminate\Database\Seeder;

class TechnologySeeder extends Seeder
{
    public function run(): void
    {
        $technologies = [
            ['Laravel', 'laravel', '#FF2D20'],
            ['PHP', 'php', '#777BB4'],
            ['MySQL', 'mysql', '#4479A1'],
            ['Livewire', 'livewire', '#FB70A9'],
            ['Tailwind CSS', 'tailwind-css', '#38BDF8'],
            ['Bootstrap', 'bootstrap', '#7952B3'],
            ['JavaScript', 'javascript', '#F7DF1E'],
            ['Alpine.js', 'alpine-js', '#77C1D2'],
            ['REST API', 'rest-api', '#55C878'],
            ['Git', 'git', '#F05032'],
            ['GitHub', 'github', '#FFFFFF'],
            ['Linux', 'linux', '#FCC624'],
            ['Ubuntu', 'ubuntu', '#E95420'],
            ['Nginx', 'nginx', '#009639'],
            ['Apache', 'apache', '#D22128'],
            ['Windows Server', 'windows-server', '#0078D4'],
            ['IIS', 'iis', '#0078D4'],
            ['Cloudflare', 'cloudflare', '#F38020'],
            ['Docker', 'docker', '#2496ED'],
        ];

        foreach ($technologies as $index => [$name, $slug, $color]) {
            Technology::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $name,
                    'logo' => null,
                    'color' => $color,
                    'url' => null,
                    'description' => "تقنية نعتمد عليها في بناء حلول مستقرة وقابلة للتوسع ضمن مشاريع ALPHAWAVE TECH.",
                    'sort_order' => $index + 1,
                    'is_published' => true,
                ],
            );
        }
    }
}
