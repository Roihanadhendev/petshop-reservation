<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Transaction>
 */
class TransactionFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $totalPrice = fake()->numberBetween(10000, 500000);
        $discountAmount = 0;

        return [
            'user_id' => User::factory(),
            'customer_id' => Customer::factory(),
            'invoice_number' => 'INV-' . now()->format('Ymd') . '-' . strtoupper(fake()->unique()->bothify('####')),
            'total_price' => $totalPrice,
            'discount_amount' => $discountAmount,
            'final_price' => $totalPrice - $discountAmount,
            'payment_method' => fake()->randomElement(['cash', 'transfer', 'qris']),
            'status' => 'completed',
        ];
    }
}
