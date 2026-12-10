<?php

namespace App\Support;

use App\Services\SiteContentService;

/**
 * Short reads of admin-editable settings: Site::get('store.shipping_flat').
 * Values come from SiteContentService (saved value, else the config default).
 */
class Site
{
    public static function get(string $path, mixed $default = null): mixed
    {
        [$group, $key] = explode('.', $path, 2);

        return app(SiteContentService::class)->get($group, $key, $default) ?? $default;
    }

    public static function name(): string
    {
        return (string) (static::get('general.shop_name') ?: config('app.name'));
    }
}
