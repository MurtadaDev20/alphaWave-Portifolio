<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

class SettingsService
{
    public const CACHE_KEY = 'alphawave.settings';

    public function get(string $key, mixed $default = null): mixed
    {
        $settings = $this->allCached();

        if (array_key_exists($key, $settings)) {
            return $settings[$key]['value'];
        }

        // Views address settings as "group.key" (contact.phone) while rows are stored as "phone".
        if (str_contains($key, '.')) {
            [$group, $name] = explode('.', $key, 2);

            if (isset($settings[$name]) && $settings[$name]['group'] === $group) {
                return $settings[$name]['value'];
            }
        }

        return $default;
    }

    public function set(string $key, mixed $value, string $group = 'general'): Setting
    {
        $setting = Setting::query()->updateOrCreate(
            ['key' => $key],
            [
                'group' => $group,
                'value' => $this->serializeValue($value),
                'type' => $this->detectType($value),
            ],
        );

        Cache::forget(self::CACHE_KEY);

        return $setting;
    }

    public function getGroup(string $group): array
    {
        return collect($this->allCached())
            ->filter(fn (array $setting): bool => $setting['group'] === $group)
            ->mapWithKeys(fn (array $setting, string $key): array => [$key => $setting['value']])
            ->all();
    }

    public function allCached(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, function (): array {
            return Setting::query()
                ->get()
                ->mapWithKeys(fn (Setting $setting): array => [
                    $setting->key => [
                        'group' => $setting->group,
                        'value' => $this->castValue($setting->value, $setting->type),
                        'type' => $setting->type,
                    ],
                ])
                ->all();
        });
    }

    private function serializeValue(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        if (is_array($value)) {
            return json_encode($value);
        }

        if (is_bool($value)) {
            return $value ? '1' : '0';
        }

        return (string) $value;
    }

    private function detectType(mixed $value): string
    {
        return match (true) {
            is_bool($value) => 'boolean',
            is_int($value) => 'integer',
            is_float($value) => 'float',
            is_array($value) => 'json',
            default => 'string',
        };
    }

    private function castValue(?string $value, string $type): mixed
    {
        if ($value === null) {
            return null;
        }

        return match ($type) {
            'boolean' => filter_var($value, FILTER_VALIDATE_BOOLEAN),
            'integer' => (int) $value,
            'float' => (float) $value,
            'json', 'array' => json_decode($value, true),
            default => $value,
        };
    }
}
