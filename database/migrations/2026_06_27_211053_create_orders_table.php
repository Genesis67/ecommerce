<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            // Primary (internal)
            $table->id();
            
            // Public identifiers
            $table->uuid('uuid')->unique();
            $table->string('order_number')->unique();
            
            // Relationships
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
        $table->uuid('customer_id');
        $table->foreign('customer_id')->references('id')->on('customers')->restrictOnDelete();
         
            
            // Order details
            $table->decimal('subtotal', 10, 2);
            $table->decimal('shipping_cost', 10, 2)->default(0);
            $table->decimal('tax', 10, 2)->default(0);
            $table->decimal('discount', 10, 2)->default(0);
            $table->decimal('total_amount', 10, 2);
            $table->string('currency')->default('NGN');
            
            // Fulfillment status
            $table->enum('status', [
                'pending', 
                'processing', 
                'shipped', 
                'delivered', 
                'cancelled'
            ])->default('pending');
            
            // Payment status
            $table->enum('payment_status', [
                'pending', 
                'paid', 
                'failed', 
                'refunded'
            ])->default('pending');
            
            // Payment details
            $table->string('transaction_ref')->unique()->nullable();
            $table->string('payment_method')->nullable();
            $table->timestamp('paid_at')->nullable();
            
            // Shipping
            $table->json('shipping_address');
            $table->string('shipping_method')->nullable();
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            
            // Customer notes
            $table->text('customer_notes')->nullable();
            $table->text('admin_notes')->nullable();
            
            // Timestamps
            $table->timestamps();
            
            // Indexes for performance
            $table->index('order_number');
            $table->index('uuid');
            $table->index('status');
            $table->index('payment_status');
            $table->index('transaction_ref');
            $table->index('paid_at');
        });
        

       
    }

    public function down(): void
    {
       
        Schema::dropIfExists('orders');
    }
};