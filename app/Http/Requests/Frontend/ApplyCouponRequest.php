<?php

namespace App\Http\Requests\Frontend;

use App\Models\Coupon;
use App\Services\CartService;
use App\Support\Money;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class ApplyCouponRequest extends FormRequest
{
    private ?Coupon $coupon = null;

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
            'code' => ['required', 'string', 'max:50'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $coupon = $this->coupon();
                if (! $coupon) {
                    $validator->errors()->add('code', 'This coupon code is invalid, has expired or has been used up.');

                    return;
                }

                $subtotal = app(CartService::class)->summary()['subtotal'];
                if (! $coupon->meetsMinimum($subtotal)) {
                    $validator->errors()->add(
                        'code',
                        'This coupon needs a subtotal of at least '.Money::format($coupon->min_subtotal).'.'
                    );
                }
            },
        ];
    }

    public function coupon(): ?Coupon
    {
        return $this->coupon ??= Coupon::findRedeemable((string) $this->input('code'));
    }
}
