<?php

namespace Database\Factories;

use App\Enums\ContentStatus;
use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Testimonial>
 */
class TestimonialFactory extends Factory
{
    protected $model = Testimonial::class;

    public function definition(): array
    {
        return [
            'site_key' => 'main-site',
            'name' => fake()->name(),
            'position' => fake()->jobTitle(),
            'company' => fake()->company(),
            'review' => fake()->paragraph(),
            'rating' => fake()->numberBetween(4, 5),
            'status' => ContentStatus::Published,
        ];
    }
}
