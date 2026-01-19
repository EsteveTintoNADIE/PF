<?php

namespace Database\Factories;

Use App\Models\User;
Use App\Models\Pizza;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Review>
 */
class ReviewFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::inRandomOrder()->first()->id,
            'pizza_id' => Pizza::inRandomOrder()->first()->id,
            'rating' => fake()->numberBetween(1,5),
            'comment' => fake()->optional()->sentence(),
        ];
    }
}
