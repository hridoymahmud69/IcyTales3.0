<?php

namespace App\Http\Requests\SuperAdmin;

use App\Services\ImageUploadService;
use App\Services\SiteContentService;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validates one settings group (route parameter {group}), building the rules
 * from the field definitions in config/site_content.php.
 */
class SettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // SettingController authorizes through SettingPolicy.
    }

    /**
     * @return array<string, mixed>
     */
    public function fields(): array
    {
        return app(SiteContentService::class)->fields($this->route('group'));
    }

    protected function prepareForValidation(): void
    {
        // Rows arrive from a form: drop empty repeater rows, and send booleans as booleans.
        $merge = [];
        foreach ($this->fields() as $key => $field) {
            if ($field['type'] === 'repeater') {
                $rows = array_values(array_filter(
                    (array) $this->input($key, []),
                    fn ($row) => is_array($row) && collect($row)->filter(fn ($v) => filled($v))->isNotEmpty(),
                ));
                $merge[$key] = $rows;
            }
            if ($field['type'] === 'boolean') {
                $merge[$key] = $this->boolean($key);
            }
        }
        $this->merge($merge);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [];

        foreach ($this->fields() as $key => $field) {
            if ($field['type'] === 'image') {
                $rules[$key] = $field['rules'] ?? ImageUploadService::rules();
                $rules[$key.'_remove'] = ['boolean'];

                continue;
            }

            if ($field['type'] === 'repeater') {
                $rules[$key] = ['present', 'array', 'max:'.($field['max'] ?? 10)];
                foreach ($field['fields'] as $sub => $subField) {
                    $rules["{$key}.*.{$sub}"] = ['required', ...$this->typeRules($subField['type'])];
                }

                continue;
            }

            $rules[$key] = $field['rules'] ?? ['nullable', ...$this->typeRules($field['type'])];
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        $names = [];
        foreach ($this->fields() as $key => $field) {
            $names[$key] = strtolower($field['label']);
            foreach ($field['fields'] ?? [] as $sub => $subField) {
                $names["{$key}.*.{$sub}"] = strtolower($subField['label']);
            }
        }

        return $names;
    }

    /**
     * @return list<mixed>
     */
    private function typeRules(string $type): array
    {
        return match ($type) {
            'textarea' => ['string', 'max:2000'],
            'email' => ['string', 'email', 'max:255'],
            // http(s) only: never javascript: or data: links on the storefront.
            'url' => ['string', 'url:http,https', 'max:255'],
            'number' => ['integer', 'min:0', 'max:100000'],
            'money' => ['numeric', 'min:0', 'max:99999.99'],
            'boolean' => ['boolean'],
            'coupon' => ['string', Rule::exists('coupons', 'code')],
            default => ['string', 'max:255'],
        };
    }
}
