<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;
use InvalidArgumentException;

/**
 * Admin-editable site content: defaults come from config/site_content.php, the
 * admin's overrides from the `settings` table (type "content"). Overrides are
 * cached per group and the cache is cleared whenever a content setting changes.
 */
class SiteContentService
{
    public const TYPE = 'content';

    public static function cacheKey(string $group): string
    {
        return 'site_content:'.$group;
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function groups(): array
    {
        return config('site_content.groups', []);
    }

    /**
     * Field definitions of one group.
     *
     * @return array<string, array<string, mixed>>
     */
    public function fields(string $group): array
    {
        if (! array_key_exists($group, $this->groups())) {
            throw new InvalidArgumentException("Unknown site content group [{$group}].");
        }

        return $this->groups()[$group]['fields'] ?? [];
    }

    /**
     * Every field of a group: the saved value, or its default.
     *
     * @return array<string, mixed>
     */
    public function group(string $group): array
    {
        $overrides = $this->overrides($group);

        return collect($this->fields($group))
            ->map(fn (array $field, string $key) => array_key_exists($key, $overrides)
                ? $overrides[$key]
                : static::defaultFor($field))
            ->all();
    }

    /**
     * A field's default: its 'default', or the value of its 'config' key.
     *
     * @param  array<string, mixed>  $field
     */
    public static function defaultFor(array $field): mixed
    {
        return isset($field['config']) ? config($field['config']) : ($field['default'] ?? null);
    }

    public function get(string $group, string $key, mixed $default = null): mixed
    {
        return Arr::get($this->group($group), $key, $default);
    }

    /**
     * Save values for a group. Keys that are not fields of the group are ignored.
     *
     * @param  array<string, mixed>  $values
     */
    public function save(string $group, array $values): void
    {
        $fields = $this->fields($group);

        foreach (Arr::only($values, array_keys($fields)) as $key => $value) {
            Setting::updateOrCreate(
                ['type' => self::TYPE, 'group' => $group, 'key' => $key],
                ['value' => json_encode($value)],
            );
        }

        Cache::forget(self::cacheKey($group));
    }

    /**
     * Groups sent to every page as the `site` Inertia prop.
     *
     * @return array<string, array<string, mixed>>
     */
    public function shared(): array
    {
        return collect($this->groups())
            ->filter(fn (array $group) => $group['shared'] ?? false)
            ->keys()
            ->mapWithKeys(fn (string $group) => [$group => $this->group($group)])
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    protected function overrides(string $group): array
    {
        return Cache::rememberForever(self::cacheKey($group), fn () => Setting::query()
            ->where('type', self::TYPE)
            ->where('group', $group)
            ->pluck('value', 'key')
            ->map(fn (?string $value) => $value === null ? null : json_decode($value, true))
            ->all());
    }
}
