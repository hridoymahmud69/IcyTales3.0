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

    /**
     * Editable copy of one storefront page (group "page_<name>" of config/site_content.php),
     * sent to the page as its `content` prop.
     *
     * @return array<string, mixed>
     */
    public static function page(string $name): array
    {
        return app(SiteContentService::class)->group('page_'.$name);
    }

    public static function name(): string
    {
        return (string) (static::get('general.shop_name') ?: config('app.name'));
    }
}
