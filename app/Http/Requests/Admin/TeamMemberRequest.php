<?php

namespace App\Http\Requests\Admin;

use App\Enums\ContentStatus;
use App\Models\TeamMember;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TeamMemberRequest extends AdminSiteFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

  protected function prepareForValidation(): void
  {
    parent::prepareForValidation();

    if (! $this->filled('name')) {
      return;
    }

    $siteKey = $this->input('site_key');
    $memberId = $this->route('team_member')?->id;
    $base = Str::slug($this->string('name')->toString()) ?: 'team-member';
    $slug = $base;
    $counter = 1;

    while (TeamMember::query()
      ->where('site_key', $siteKey)
      ->where('slug', $slug)
      ->when($memberId, fn ($query) => $query->where('id', '!=', $memberId))
      ->exists()) {
      $slug = $base.'-'.$counter++;
    }

    $this->merge(['slug' => $slug]);
  }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $memberId = $this->route('team_member')?->id;

        return [
            'site_key' => ['required', 'string', 'max:64', Rule::exists('sites', 'site_key')],
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                'alpha_dash',
                Rule::unique('team_members', 'slug')->where('site_key', $this->input('site_key'))->ignore($memberId),
            ],
            'position' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string'],
            'email' => ['nullable', 'email', 'max:255'],
            'linkedin_url' => ['nullable', 'url', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'display_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'status' => ['required', Rule::enum(ContentStatus::class)],
        ];
    }
}
