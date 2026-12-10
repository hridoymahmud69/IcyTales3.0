<?php

namespace App\Http\Controllers\SuperAdmin\Concerns;

use App\Http\Requests\SuperAdmin\SettingsRequest;
use App\Services\ImageUploadService;
use App\Services\SiteContentService;
use Illuminate\Support\Arr;

/**
 * Shared by the Site settings and Pages screens: both edit groups of
 * config/site_content.php through SettingsGroupForm + SettingsRequest.
 */
trait SavesSiteContent
{
    /**
     * A group for the admin form: definitions without validation rules or defaults, plus the current values.
     *
     * @return array<string, mixed>
     */
    protected function formGroup(SiteContentService $content, string $group): array
    {
        $definition = $content->groups()[$group];

        return [
            'label' => $definition['label'],
            'description' => $definition['description'] ?? null,
            'fields' => collect($content->fields($group))
                ->map(fn (array $field) => Arr::only($field, ['type', 'label', 'help', 'placeholder', 'fields', 'max']))
                ->all(),
            'values' => $content->group($group),
        ];
    }

    /**
     * Save a validated group; uploaded images go to the given public-disk folder.
     */
    protected function saveGroup(
        SettingsRequest $request,
        string $group,
        SiteContentService $content,
        ImageUploadService $images,
        string $folder,
    ): void {
        $current = $content->group($group);
        $values = [];

        foreach ($request->fields() as $key => $field) {
            $values[$key] = match ($field['type']) {
                'image' => $request->boolean($key.'_remove')
                    ? $this->removeImage($images, $current[$key] ?? null)
                    : $images->replace($current[$key] ?? null, $request->file($key), $folder),
                'number' => (int) $request->validated($key),
                'money' => round((float) $request->validated($key), 2),
                'repeater' => $this->castRows($field, $request->validated($key) ?? []),
                default => $request->validated($key),
            };
        }

        $content->save($group, $values);
    }

    /**
     * Number columns of repeater rows are stored as integers.
     *
     * @param  array<string, mixed>  $field
     * @param  list<array<string, mixed>>  $rows
     * @return list<array<string, mixed>>
     */
    private function castRows(array $field, array $rows): array
    {
        return array_map(fn (array $row) => collect($field['fields'])
            ->map(fn (array $sub, string $key) => $sub['type'] === 'number' ? (int) ($row[$key] ?? 0) : ($row[$key] ?? null))
            ->all(), $rows);
    }

    private function removeImage(ImageUploadService $images, ?string $path): null
    {
        // Only uploads are deleted; bundled defaults under /assets stay.
        $images->delete($path);

        return null;
    }
}
