<?php

namespace App\Observers;

use App\Models\Product;
use App\Models\StockMutation;

class ProductObserver
{
    /**
     * Handle the Product "updated" event.
     */
    public function updated(Product $product): void
    {
        // Hanya eksekusi jika kolom 'stock' berubah
        if ($product->isDirty('stock')) {
            $oldStock = $product->getOriginal('stock');
            $newStock = $product->stock;
            $difference = $newStock - $oldStock;

            // Fetch contextual mutation data if it was attached to the model instance
            $description = $product->mutationDescription ?? 'System Update';
            $reference = $product->mutationReference ?? null;

            StockMutation::create([
                'product_id'    => $product->id,
                'type'          => $difference > 0 ? 'in' : 'out',
                'quantity'      => abs($difference),
                'stock_at_time' => $newStock,
                'description'   => $description,
                'reference'     => $reference,
            ]);
            
            // Clear context after logging
            $product->mutationDescription = null;
            $product->mutationReference = null;
        }
    }

    /**
     * Handle the Product "created" event, optionally logging initial stock.
     */
    public function created(Product $product): void
    {
        if ($product->stock > 0) {
            StockMutation::create([
                'product_id'    => $product->id,
                'type'          => 'in',
                'quantity'      => $product->stock,
                'stock_at_time' => $product->stock,
                'description'   => 'Initial Stock',
                'reference'     => 'System',
            ]);
        }
    }
}
