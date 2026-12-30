<?php

use App\Services\SettingsService;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

if (! function_exists('setting')) {
    function setting(string $key, mixed $default = null): mixed
    {
        return app(SettingsService::class)->get($key, $default);
    }
}

if (! function_exists('whatsapp_url')) {
    /** Builds a wa.me link from the WhatsApp number saved in settings, so the number lives in one place. */
    function whatsapp_url(?string $number = null): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) ($number ?? setting('contact.whatsapp')));

        if (str_starts_with($digits, '00')) {
            $digits = substr($digits, 2);
        } elseif (str_starts_with($digits, '0')) {
            $digits = '964'.substr($digits, 1);
        }

        return $digits !== '' ? 'https://wa.me/'.$digits : null;
    }
}

if (! function_exists('safe_url')) {
    /** Only lets http(s), mailto, tel and local links through, never javascript: or data:. */
    function safe_url(?string $url, string $fallback = '#'): string
    {
        $url = trim((string) $url);

        return preg_match('~^(https?://|mailto:|tel:|/(?![/\\\\])|#)~i', $url) ? $url : $fallback;
    }
}

if (! function_exists('rich_text')) {
    /** Renders admin rich text with dangerous markup removed. Plain text keeps its line breaks. */
    function rich_text(?string $value): HtmlString
    {
        $value = (string) $value;

        return new HtmlString($value === strip_tags($value)
            ? nl2br(e($value))
            : (string) Str::of($value)->sanitizeHtml());
    }
}

if (! function_exists('plain_text')) {
    /** The words of a rich text on their own, for search engines and assistants. */
    function plain_text(?string $value): string
    {
        $value = preg_replace('~<(script|style)\b.*?</\1\s*>~is', ' ', (string) $value);
        $spaced = preg_replace('~<(?:br|/p|/li|/h[1-6]|/div)\b[^>]*>~i', ' ', $value);

        return trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($spaced), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
    }
}

if (! function_exists('theme_color')) {
    /** Hex colour from settings as "r g b", falling back when the saved value is not a valid hex. */
    function theme_color(string $key, string $default): string
    {
        $hex = (string) setting($key, $default);
        $hex = preg_match('/^#[0-9a-f]{6}$/i', $hex) ? $hex : $default;

        return implode(' ', sscanf($hex, '#%02x%02x%02x'));
    }
}
