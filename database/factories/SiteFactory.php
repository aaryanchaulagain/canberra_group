<?php

namespace Database\Factories;

use App\Enums\SiteStatus;
use App\Models\Site;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Site>
 */
class SiteFactory extends Factory
{
    protected $model = Site::class;

    public function definition(): array
    {
        return [
            'site_key' => fake()->unique()->slug(2),
            'name' => fake()->company(),
            'domain' => null,
            'subdomain' => fake()->slug(),
            'path_prefix' => fake()->slug(),
            'logo' => null,
            'theme_color' => fake()->hexColor(),
            'status' => SiteStatus::Active,
        ];
    }
}
