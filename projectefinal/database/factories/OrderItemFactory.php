<?php

namespace Database\Factories;

Use App\Models\Order;
Use App\Models\Pizza;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\OrderItem>
 */
class OrderItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $pizza = Pizza::inRandomOrder()->first();
        return [
            'order_id' => Order::inRandomOrder()->first()->id,
            'pizza_id' => $pizza->id,
            'quantity' => fake()->numberBetween(1,3),
            'price' => $pizza->price,
        ];
    }
}
