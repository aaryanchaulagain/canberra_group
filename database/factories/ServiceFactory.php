<?php

namespace Database\Factories;

use App\Enums\ContentStatus;
use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Service>
 */
class ServiceFactory extends Factory
{
    protected $model = Service::class;

    public function definition(): array
    {
        $title = fake()->words(3, true);

        return [
            'site_key' => 'main-site',
            'title' => ucfirst($title),
            'slug' => Str::slug($title),
            'short_description' => fake()->sentence(),
            'full_description' => fake()->paragraphs(2, true),
            'icon' => null,
            'display_order' => fake()->numberBetween(1, 20),
            'status' => ContentStatus::Published,
        ];
    }
}
