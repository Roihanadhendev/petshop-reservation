<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->string('order_type')->default('pos')->after('customer_id'); // 'pos' or 'online'
            $table->string('delivery_method')->nullable()->after('payment_method'); // 'pickup' or 'delivery'
            $table->decimal('shipping_fee', 10, 2)->default(0)->after('delivery_method');
            $table->text('shipping_address')->nullable()->after('shipping_fee');
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['order_type', 'delivery_method', 'shipping_fee', 'shipping_address']);
        });
    }
};
