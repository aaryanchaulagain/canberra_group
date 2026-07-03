<?php

namespace App\Http\Requests\Admin;

use App\Enums\ContentStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ServiceRequest extends AdminSiteFormRequest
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
        $serviceId = $this->route('service')?->id;

        return [
            'site_key' => ['required', 'string', 'max:64', Rule::exists('sites', 'site_key')],
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                'alpha_dash',
                Rule::unique('services', 'slug')->where('site_key', $this->input('site_key'))->ignore($serviceId),
            ],
            'short_description' => ['nullable', 'string', 'max:1000'],
            'full_description' => ['nullable', 'string'],
            'icon' => ['nullable', 'string', 'max:64'],
            'display_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'status' => ['required', Rule::enum(ContentStatus::class)],
        ];
    }
}
