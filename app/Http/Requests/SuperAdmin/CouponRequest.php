<?php

namespace App\Http\Requests\SuperAdmin;

use App\Models\Coupon;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CouponRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        // Shoppers type codes in any case; the storefront upper-cases them too.
        $this->merge([
            'code' => strtoupper(trim((string) $this->input('code'))),
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:30', 'regex:/^[A-Z0-9_-]+$/', Rule::unique('coupons', 'code')->ignore($this->route('coupon'))],
            'type' => ['required', Rule::in([Coupon::TYPE_PERCENT, Coupon::TYPE_FIXED])],
            'value' => [
                'required', 'numeric', 'min:0.01',
                $this->input('type') === Coupon::TYPE_PERCENT ? 'max:100' : 'max:99999.99',
            ],
            'min_subtotal' => ['nullable', 'numeric', 'min:0', 'max:99999999.99'],
            'max_uses' => ['nullable', 'integer', 'min:1', 'max:1000000'],
            'once_per_customer' => ['boolean'],
            'is_active' => ['boolean'],
            'starts_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'code.regex' => 'Use letters, numbers, dashes or underscores only.',
            'code.unique' => 'Another coupon already uses this code.',
            'value.max' => $this->input('type') === Coupon::TYPE_PERCENT
                ? 'A percentage discount can be at most 100.'
                : 'The amount is too large.',
            'expires_at.after_or_equal' => 'The end date must be after the start date.',
        ];
    }
}
