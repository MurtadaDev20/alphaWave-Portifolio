<?php

namespace Database\Seeders;

use App\Models\SocialLink;
use Illuminate\Database\Seeder;

class SocialLinkSeeder extends Seeder
{
    public function run(): void
    {
        $links = [
            ['instagram', 'https://www.instagram.com/alph.awave', 'instagram'],
        ];

        foreach ($links as $index => [$platform, $url, $icon]) {
            SocialLink::query()->firstOrCreate(
                ['platform' => $platform],
                ['url' => $url, 'icon' => $icon, 'is_visible' => true, 'sort_order' => $index + 1],
            );
        }
    }
}
