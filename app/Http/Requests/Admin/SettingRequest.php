<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SettingRequest extends FormRequest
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
        $settingId = $this->route('setting')?->id;

        return [
            'site_key' => ['required', 'string', 'max:64', Rule::exists('sites', 'site_key')],
            'key' => [
                'required',
                'string',
                'max:255',
                Rule::unique('settings', 'key')->where('site_key', $this->input('site_key'))->ignore($settingId),
            ],
            'value' => ['nullable', 'string', 'max:5000'],
        ];
    }
}
