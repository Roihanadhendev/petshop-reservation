<?php

namespace App\Services;

use App\Models\Customer;

class DiscountService
{
    private const MEMBER_DISCOUNT_RATE = 0.05;

    /**
     * Calculate the discount for a transaction.
     * Members get a 5% discount automatically.
     */
    public function calculateDiscount(float $subtotal, ?Customer $customer): float
    {
        if ($customer && $customer->is_member) {
            return round($subtotal * self::MEMBER_DISCOUNT_RATE, 2);
        }

        return 0;
    }
}
