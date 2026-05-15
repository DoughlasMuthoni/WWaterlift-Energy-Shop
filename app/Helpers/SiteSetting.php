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
            'footer_address'  => 'Nairobi, Kenya',
            'footer_phone'    => '+254 700 000 000',
            'footer_email'    => 'info@waterliftenergy.co.ke',
            'footer_tagline'  => 'Your trusted supplier of water and energy solutions in Kenya.',
            'whatsapp_number'   => '254700000000',
            'contact_hours'     => 'Mon – Fri: 8:00 AM – 5:00 PM',
            'contact_maps_embed'=> '',
            'banner_images'     => [],
            'shipping_policy_content' => '',
            'refund_policy_content'   => '',
            'return_policy_content'   => '',
            'promo_banner_enabled'    => false,
            'promo_banner_text'       => '',
            'promo_banner_bg'         => '#ee7f23',
            'promo_banner_link'       => '',
            'promo_banner_link_label' => '',
            'promo_banner_expires_at' => '',
        ];
    }
}
