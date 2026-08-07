<?php

namespace App\Http\Requests\Admin;

use App\Enums\ContentStatus;
use App\Models\Article;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ArticleRequest extends AdminSiteFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        parent::prepareForValidation();

        $articleId = $this->route('insight')?->id;

        if ($articleId) {
            $existing = Article::query()->find($articleId);

            if ($existing?->slug) {
                $this->merge(['slug' => $existing->slug]);

                return;
            }
        }

        if (! $this->filled('title')) {
            return;
        }

        $siteKey = $this->input('site_key');
        $base = Str::slug($this->string('title')->toString()) ?: 'article';
        $slug = $base;
        $counter = 1;

        while (Article::query()
            ->where('site_key', $siteKey)
            ->where('slug', $slug)
            ->when($articleId, fn ($query) => $query->where('id', '!=', $articleId))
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
        $articleId = $this->route('insight')?->id;

        return [
            'site_key' => ['required', 'string', 'max:64', Rule::exists('sites', 'site_key')],
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                'alpha_dash',
                Rule::unique('articles', 'slug')->where('site_key', $this->input('site_key'))->ignore($articleId),
            ],
            'excerpt' => ['nullable', 'string', 'max:1000'],
            'content' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:4096'],
            'category' => ['nullable', 'string', 'max:100'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', Rule::enum(ContentStatus::class)],
            'is_featured' => ['sometimes', 'boolean'],
            'published_at' => ['nullable', 'date'],
        ];
    }
}
