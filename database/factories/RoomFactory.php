<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Room>
 */
class RoomFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $type = fake()->randomElement(['small', 'medium', 'large']);
        $prices = [
            'small' => 50000,
            'medium' => 85000,
            'large' => 120000,
        ];

        return [
            'room_number' => strtoupper(fake()->bothify('RM-###')),
            'type' => $type,
            'price_per_night' => $prices[$type],
            'is_available' => true,
        ];
    }
}
