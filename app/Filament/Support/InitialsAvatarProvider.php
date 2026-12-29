<?php

namespace App\Filament\Support;

use Filament\AvatarProviders\Contracts\AvatarProvider;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;

/** Draws avatars locally instead of sending staff names to ui-avatars.com. */
class InitialsAvatarProvider implements AvatarProvider
{
    public function get(Model | Authenticatable $record): string
    {
        $initial = e(mb_strtoupper(mb_substr(trim((string) ($record->name ?? '؟')), 0, 1)));

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64"><rect width="64" height="64" fill="#0A7A44"/>'
            .'<text x="32" y="42" font-size="30" font-family="sans-serif" font-weight="600" fill="#fff" text-anchor="middle">'.$initial.'</text></svg>';

        return 'data:image/svg+xml;base64,'.base64_encode($svg);
    }
}
