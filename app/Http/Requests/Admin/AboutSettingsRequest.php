<?php

namespace App\Http\Requests\Admin;

class AboutSettingsRequest extends AdminSiteFormRequest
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
        return [
            'ceo_name' => ['nullable', 'string', 'max:120'],
            'ceo_title' => ['nullable', 'string', 'max:120'],
            'ceo_company_label' => ['nullable', 'string', 'max:120'],
            'ceo_quote' => ['nullable', 'string', 'max:1000'],
            'ceo_bio' => ['nullable', 'string', 'max:10000'],
            'ceo_signature_text' => ['nullable', 'string', 'max:120'],
            'ceo_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_ceo_image' => ['nullable', 'boolean'],
            'about_hero_eyebrow' => ['nullable', 'string', 'max:120'],
            'about_hero_title' => ['nullable', 'string', 'max:255'],
            'about_hero_description' => ['nullable', 'string', 'max:2000'],
            'about_approach_title' => ['nullable', 'string', 'max:255'],
            'about_approach_content' => ['nullable', 'string', 'max:10000'],
            'about_commitment_title' => ['nullable', 'string', 'max:255'],
            'about_commitment_content' => ['nullable', 'string', 'max:10000'],
        ];
    }
}
