<?php

namespace App\Helpers;

class SiteSetting
{
    private static function path(): string
    {
        return storage_path('app/site_settings.json');
    }

    public static function all(): array
    {
        if (!file_exists(self::path())) {
            return self::defaults();
        }
        return array_merge(self::defaults(), json_decode(file_get_contents(self::path()), true) ?? []);
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return self::all()[$key] ?? $default;
    }

    public static function set(array $values): void
    {
        $current = self::all();
        file_put_contents(self::path(), json_encode(array_merge($current, $values), JSON_PRETTY_PRINT));
    }

    private static function defaults(): array
    {
        return [
            'footer_address' => 'Nairobi, Kenya',
            'footer_phone'   => '+254 700 000 000',
            'footer_email'   => 'info@waterliftenergy.co.ke',
            'footer_tagline' => 'Your trusted supplier of water and energy solutions in Kenya.',
        ];
    }
}
