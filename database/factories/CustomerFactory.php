<?php

namespace Database\Factories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Customer>
 */
class CustomerFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'wa_number' => fake()->numerify('08##########'),
            'address' => fake()->optional()->address(),
            'is_member' => fake()->boolean(30),
        ];
    }

    public function member(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_member' => true,
        ]);
    }
}
