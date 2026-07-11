<?php

namespace Database\Seeders;

use App\Models\SocialLink;
use Illuminate\Database\Seeder;

class SocialLinkSeeder extends Seeder
{
    public function run(): void
    {
        $links = [
            ['x', 'https://x.com/alphawavetech', 'x-mark'],
            ['linkedin', 'https://linkedin.com/company/alphawavetech', 'linkedin'],
            ['instagram', 'https://instagram.com/alphawavetech', 'instagram'],
            ['facebook', 'https://facebook.com/alphawavetech', 'facebook'],
            ['youtube', 'https://youtube.com/@alphawavetech', 'youtube'],
        ];

        foreach ($links as $index => [$platform, $url, $icon]) {
            SocialLink::query()->updateOrCreate(
                ['platform' => $platform],
                ['url' => $url, 'icon' => $icon, 'is_visible' => true, 'sort_order' => $index + 1],
            );
        }
    }
}
