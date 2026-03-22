<?php

namespace Database\Factories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Pet>
 */
class PetFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $species = fake()->randomElement(['Dog', 'Cat', 'Bird', 'Rabbit']);
        $breeds = [
            'Dog' => ['Golden Retriever', 'Pomeranian', 'Husky', 'Beagle'],
            'Cat' => ['Persian', 'Maine Coon', 'Sphynx', 'Siamese'],
            'Bird' => ['Parrot', 'Canary', 'Lovebird'],
            'Rabbit' => ['Angora', 'Holland Lop', 'Flemish Giant'],
        ];

        return [
            'customer_id' => Customer::factory(),
            'name' => fake()->firstName(),
            'species' => $species,
            'breed' => fake()->randomElement($breeds[$species]),
            'medical_notes' => fake()->optional(0.3)->sentence(),
        ];
    }
}
