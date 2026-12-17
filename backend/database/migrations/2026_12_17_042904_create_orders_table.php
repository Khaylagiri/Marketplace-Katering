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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('merchant_id')->constrained()->cascadeOnDelete();
            $table->string('order_number')->unique();
            $table->date('delivery_date');
            $table->text('delivery_address');
            $table->text('notes')->nullable();
            $table->decimal('total_price', 12, 2)->default(0);
            $table->enum('status', [
                'pending',
                'confirmed',
                'processing',
                'completed',
                'cancelled'
                ])->default('pending');
                $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
