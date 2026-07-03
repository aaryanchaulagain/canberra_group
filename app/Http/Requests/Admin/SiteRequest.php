<?php

namespace App\Http\Requests\Admin;

use App\Enums\SiteStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SiteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $siteId = $this->route('site')?->id;

        return [
            'site_key' => [
                'required',
                'string',
                'max:64',
                'alpha_dash',
                Rule::unique('sites', 'site_key')->ignore($siteId),
            ],
            'name' => ['required', 'string', 'max:255'],
            'domain' => ['nullable', 'string', 'max:255'],
            'subdomain' => ['nullable', 'string', 'max:255'],
            'path_prefix' => ['nullable', 'string', 'max:64'],
            'logo' => ['nullable', 'image', 'max:2048'],
            'theme_color' => ['nullable', 'string', 'max:32'],
            'status' => ['required', Rule::enum(SiteStatus::class)],
        ];
    }
}
