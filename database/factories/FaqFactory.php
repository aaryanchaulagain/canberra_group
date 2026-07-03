<?php

namespace Database\Factories;

use App\Enums\ContentStatus;
use App\Models\Faq;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Faq>
 */
class FaqFactory extends Factory
{
    protected $model = Faq::class;

    public function definition(): array
    {
        return [
            'site_key' => 'main-site',
            'question' => fake()->sentence().'?',
            'answer' => fake()->paragraph(),
            'display_order' => fake()->numberBetween(1, 20),
            'status' => ContentStatus::Published,
        ];
    }
}
