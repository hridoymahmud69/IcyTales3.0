<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Stores admin-uploaded images on the public disk and returns their public path
 * ("/storage/products/abc.jpg"), the same root-relative format the seeded design
 * assets use ("/assets/frontend/..."), so storefront components render either.
 */
class ImageUploadService
{
    public const DISK = 'public';

    public const PREFIX = '/storage/';

    /**
     * Validation rules for an uploaded image field.
     *
     * @return list<string>
     */
    public static function rules(): array
    {
        return ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'];
    }

    public function store(UploadedFile $file, string $folder): string
    {
        return self::PREFIX.$file->store($folder, self::DISK);
    }

    /**
     * Swap $current for a new upload (if any), deleting the old stored file.
     */
    public function replace(?string $current, ?UploadedFile $file, string $folder): ?string
    {
        if (! $file) {
            return $current;
        }

        $path = $this->store($file, $folder);
        $this->delete($current);

        return $path;
    }

    /**
     * Delete a stored upload. Design assets outside /storage are never touched.
     */
    public function delete(?string $publicPath): void
    {
        if ($publicPath && str_starts_with($publicPath, self::PREFIX)) {
            Storage::disk(self::DISK)->delete(Str::after($publicPath, self::PREFIX));
        }
    }
}
