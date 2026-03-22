<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('stock_mutations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['in', 'out']); // 'in' for restock/correction, 'out' for POS/correction
            $table->integer('quantity');
            $table->integer('stock_at_time'); // Record snapshot of stock at mutation time
            $table->string('reference')->nullable(); // e.g. Invoice Number, Restock ID
            $table->string('description')->nullable(); // Context for the mutation
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_mutations');
    }
};
