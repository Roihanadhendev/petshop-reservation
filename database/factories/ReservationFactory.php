<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Pet;
use App\Models\Room;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Reservation>
 */
class ReservationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $isGrooming = fake()->boolean(70); // 70% chance of grooming

        $customer = Customer::factory()->create();
        $pet = Pet::factory()->create(['customer_id' => $customer->id]);

        $data = [
            'customer_id' => $customer->id,
            'pet_id' => $pet->id,
            'service_type' => $isGrooming ? 'grooming' : 'hotel',
            'status' => fake()->randomElement(['pending', 'confirmed', 'completed']),
            'notes' => fake()->optional(0.3)->sentence(),
        ];

        if ($isGrooming) {
            $data['scheduled_date'] = fake()->dateTimeBetween('now', '+2 weeks')->format('Y-m-d');
            $data['room_id'] = null;
            $data['check_in_at'] = null;
            $data['check_out_at'] = null;
        } else {
            $checkIn = fake()->dateTimeBetween('now', '+1 month');
            $checkOut = (clone $checkIn)->modify('+' . fake()->numberBetween(1, 5) . ' days');
            
            $data['scheduled_date'] = null;
            $data['room_id'] = Room::factory();
            $data['check_in_at'] = $checkIn->format('Y-m-d');
            $data['check_out_at'] = $checkOut->format('Y-m-d');
        }

        return $data;
    }
}
