<?php

namespace App\Http\Requests\SuperAdmin;

use App\Services\ImageUploadService;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class TeamMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // TeamMemberController authorizes through TeamMemberPolicy.
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'role' => ['nullable', 'string', 'max:100'],
            'photo' => ImageUploadService::rules(),
            'remove_photo' => ['boolean'],
            'is_active' => ['boolean'],
            'socials' => ['nullable', 'array:facebook,instagram,youtube'],
            // http(s) only: never javascript: links on the storefront.
            'socials.*' => ['nullable', 'string', 'url:http,https', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'socials.facebook' => 'Facebook link',
            'socials.instagram' => 'Instagram link',
            'socials.youtube' => 'YouTube link',
        ];
    }
}
