<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockMutation;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class StockReportService
{
    /**
     * Get the weekly stock recap for all products or a specific product.
     * 
     * @param string $startDate (Y-m-d)
     * @param string $endDate (Y-m-d)
     * @param int|null $productId
     * @return Collection
     */
    public function getWeeklyRecap(string $startDate, string $endDate, ?int $productId = null): Collection
    {
        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->endOfDay();

        $query = Product::with(['category', 'supplier']);
        if ($productId) {
            $query->where('id', $productId);
        }

        $products = $query->get();

        return $products->map(function ($product) use ($start, $end) {
            
            // 1. Get all mutations strictly BEFORE the date range to find True Opening Stock
            // Opening Stock = Sum of all INs prior - Sum of all OUTs prior
            $priorMutations = StockMutation::where('product_id', $product->id)
                ->where('created_at', '<', $start)
                ->get();
                
            $priorIn = $priorMutations->where('type', 'in')->sum('quantity');
            $priorOut = $priorMutations->where('type', 'out')->sum('quantity');
            $openingStock = $priorIn - $priorOut;

            // 2. Get all mutations WITHIN the date range
            $periodMutations = StockMutation::where('product_id', $product->id)
                ->whereBetween('created_at', [$start, $end])
                ->get();
                
            $totalIn = $periodMutations->where('type', 'in')->sum('quantity');
            $totalOut = $periodMutations->where('type', 'out')->sum('quantity');

            // 3. Calculate Closing Stock
            // Expected closing stock based on math: Opening + In - Out
            $closingStock = $openingStock + $totalIn - $totalOut;

            // Check actual DB running absolute value to see if someone manually tampered with the DB
            $lastMutation = $periodMutations->sortByDesc('created_at')->first();
            $dbClosing = $lastMutation ? $lastMutation->stock_at_time : ($priorMutations->isNotEmpty() ? $priorMutations->sortByDesc('created_at')->first()->stock_at_time : $product->stock);
            
            $isBalanced = ($closingStock === $dbClosing);

            return [
                'product_id' => $product->id,
                'name' => $product->name,
                'sku' => $product->sku,
                'category' => $product->category->name ?? '-',
                'opening_stock' => $openingStock,
                'total_in' => $totalIn,
                'total_out' => $totalOut,
                'closing_stock' => $closingStock,
                // Sanity Check
                'is_balanced' => $isBalanced,
            ];
        });
    }
}
