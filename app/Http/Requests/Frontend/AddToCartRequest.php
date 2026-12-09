<?php

namespace App\Http\Requests\Frontend;

use App\Models\Product;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class AddToCartRequest extends FormRequest
{
    private ?Product $product = null;

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'product_id' => ['required', 'integer', Rule::exists('products', 'id')->where('is_active', true)],
            'quantity' => ['sometimes', 'integer', 'min:1', 'max:'.config('shop.max_quantity')],
            'color' => ['nullable', 'string', 'max:50'],
            'size' => ['nullable', 'string', 'max:10'],
        ];
    }

    /**
     * The chosen colour / size must be one the product actually offers.
     */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                $product = $this->product();
                if (! $product) {
                    return;
                }
                if ($this->filled('color') && ! in_array($this->input('color'), $product->colorNames(), true)) {
                    $validator->errors()->add('color', 'Please choose one of the available colours.');
                }
                if ($this->filled('size') && ! in_array($this->input('size'), $product->sizes ?? [], true)) {
                    $validator->errors()->add('size', 'Please choose one of the available sizes.');
                }
            },
        ];
    }

    public function product(): ?Product
    {
        return $this->product ??= Product::active()->find($this->input('product_id'));
    }
}
