<?php

namespace App\Http\Requests\SuperAdmin;

use App\Models\Product;
use App\Services\ImageUploadService;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public const HEX = 'regex:/^#[0-9A-Fa-f]{6}$/';

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $sizes = collect((array) $this->input('sizes', []))
            ->map(fn ($size) => is_string($size) ? trim($size) : $size)
            ->filter(fn ($size) => $size !== '' && $size !== null)
            ->values()
            ->all();

        $this->merge([
            'slug' => Str::slug((string) ($this->input('slug') ?: $this->input('name'))),
            // An empty list is not sent in multipart form data at all.
            'colors' => array_values((array) $this->input('colors', [])),
            'sizes' => $sizes,
            'is_featured' => $this->boolean('is_featured'),
            'is_best_seller' => $this->boolean('is_best_seller'),
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $creating = $this->route('product') === null;

        return [
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['required', 'string', 'max:140', Rule::unique('products', 'slug')->ignore($this->route('product'))],
            'short_description' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'price' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'compare_at_price' => ['nullable', 'numeric', 'gt:price', 'max:999999.99'],
            'discount_percent' => ['nullable', 'integer', 'min:1', 'max:99'],
            'image' => [$creating ? 'required' : 'nullable', ...array_slice(ImageUploadService::rules(), 1)],
            'card_color' => ['nullable', self::HEX],
            'colors' => ['array', 'max:12'],
            'colors.*.name' => ['required', 'string', 'max:30', 'distinct'],
            'colors.*.hex' => ['required', self::HEX],
            'sizes' => ['array', 'max:12'],
            'sizes.*' => ['string', 'max:10', 'distinct'],
            'is_featured' => ['boolean'],
            'is_best_seller' => ['boolean'],
            'is_active' => ['boolean'],
            'initial_rating' => ['nullable', 'numeric', 'between:0,5'],
            'gallery' => ['nullable', 'array', 'max:10'],
            'gallery.*' => ImageUploadService::rules(),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'slug.unique' => 'Another product already uses this slug.',
            'compare_at_price.gt' => 'The compare-at price must be higher than the price.',
            'card_color.regex' => 'Use a hex colour like #FFE4EC.',
            'colors.*.hex.regex' => 'Use a hex colour like #C62A2A.',
            'colors.*.name.distinct' => 'Each colour needs a different name.',
            'sizes.*.distinct' => 'Each size must be different.',
        ];
    }

    /**
     * Column values for the products table (uploads are handled by the controller).
     *
     * @return array<string, mixed>
     */
    public function productData(): array
    {
        $data = $this->safe()->except(['image', 'gallery']);

        // Empty starting rating: keep the current one (new products default to 0).
        if (($data['initial_rating'] ?? null) === null) {
            unset($data['initial_rating']);
        }

        // Only the keys the storefront reads.
        $data['colors'] = array_map(
            fn (array $color) => ['name' => trim($color['name']), 'hex' => strtoupper($color['hex'])],
            $data['colors'],
        );

        // The "% off" ribbon: the admin's figure, or the saving worked out from the two prices.
        $compareAt = isset($data['compare_at_price']) ? (float) $data['compare_at_price'] : null;
        $data['discount_percent'] = $compareAt === null
            ? null
            : ($data['discount_percent'] ?? Product::discountFor((float) $data['price'], $compareAt));

        return $data;
    }
}
