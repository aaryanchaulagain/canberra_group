<?php

namespace Database\Factories;

use App\Enums\ContentStatus;
use App\Models\Article;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Article>
 */
class ArticleFactory extends Factory
{
    protected $model = Article::class;

    public function definition(): array
    {
        $title = fake()->sentence(4);

        return [
            'site_key' => 'canberra-account',
            'title' => $title,
            'slug' => Str::slug($title),
            'excerpt' => fake()->sentence(),
            'content' => fake()->paragraphs(4, true),
            'image' => null,
            'meta_title' => $title,
            'meta_description' => fake()->sentence(),
            'status' => ContentStatus::Published,
            'published_at' => now(),
        ];
    }
}
