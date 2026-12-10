<?php

namespace App\Http\Requests\SuperAdmin;

use App\Services\ImageUploadService;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class TestimonialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // TestimonialController authorizes through TestimonialPolicy.
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'role' => ['nullable', 'string', 'max:100'],
            'quote' => ['required', 'string', 'max:1000'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'show_on_home' => ['boolean'],
            'show_on_reviews' => ['boolean'],
            'is_active' => ['boolean'],
            'avatar' => ImageUploadService::rules(),
            'remove_avatar' => ['boolean'],
        ];
    }
}
