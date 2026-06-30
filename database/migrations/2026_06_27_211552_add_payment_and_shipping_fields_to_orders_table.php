<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Check if column exists before adding
            
            // 1. Add order_number (if missing)
            if (!Schema::hasColumn('orders', 'order_number')) {
                $table->string('order_number')->unique()->after('uuid');
            }
            
            // 2. Add customer_id (for guest checkout)
            if (!Schema::hasColumn('orders', 'customer_id')) {
                $table->foreignUuid('customer_id')->nullable()->constrained('customers')->nullOnDelete()->after('user_id');
            }
            
            // 3. Add payment_status
            if (!Schema::hasColumn('orders', 'payment_status')) {
                $table->enum('payment_status', ['pending', 'paid', 'failed', 'refunded'])
                      ->default('pending')->after('status');
            }
            
            // 4. Add payment_method
            if (!Schema::hasColumn('orders', 'payment_method')) {
                $table->string('payment_method')->nullable()->after('transaction_ref');
            }
            
            // 5. Add shipping fields
            if (!Schema::hasColumn('orders', 'shipping_address')) {
                $table->json('shipping_address')->nullable()->after('payment_method');
            }
            
            if (!Schema::hasColumn('orders', 'shipping_method')) {
                $table->string('shipping_method')->nullable()->after('shipping_address');
            }
            
            if (!Schema::hasColumn('orders', 'shipped_at')) {
                $table->timestamp('shipped_at')->nullable()->after('shipping_method');
            }
            
            if (!Schema::hasColumn('orders', 'delivered_at')) {
                $table->timestamp('delivered_at')->nullable()->after('shipped_at');
            }
            
            // 6. Add notes fields
            if (!Schema::hasColumn('orders', 'customer_notes')) {
                $table->text('customer_notes')->nullable()->after('delivered_at');
            }
            
            if (!Schema::hasColumn('orders', 'admin_notes')) {
                $table->text('admin_notes')->nullable()->after('customer_notes');
            }
            
            // 7. Add missing financial fields
            if (!Schema::hasColumn('orders', 'subtotal')) {
                $table->decimal('subtotal', 10, 2)->nullable()->after('customer_id');
            }
            
            if (!Schema::hasColumn('orders', 'shipping_cost')) {
                $table->decimal('shipping_cost', 10, 2)->default(0)->after('subtotal');
            }
            
            if (!Schema::hasColumn('orders', 'tax')) {
                $table->decimal('tax', 10, 2)->default(0)->after('shipping_cost');
            }
            
            if (!Schema::hasColumn('orders', 'discount')) {
                $table->decimal('discount', 10, 2)->default(0)->after('tax');
            }
            
            if (!Schema::hasColumn('orders', 'total_amount')) {
                $table->decimal('total_amount', 10, 2)->nullable()->after('discount');
            }
            
            // 8. Add indexes (check if they exist first)
            if (!Schema::hasIndex('orders', 'orders_order_number_index')) {
                $table->index('order_number');
            }
            
            if (!Schema::hasIndex('orders', 'orders_payment_status_index')) {
                $table->index('payment_status');
            }
            
            if (!Schema::hasIndex('orders', 'orders_paid_at_index')) {
                $table->index('paid_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Drop indexes
            $table->dropIndex(['order_number']);
            $table->dropIndex(['payment_status']);
            $table->dropIndex(['paid_at']);
            
            // Drop foreign key
            $table->dropForeign(['customer_id']);
            
            // Drop columns (in reverse order)
            $table->dropColumn([
                'admin_notes',
                'customer_notes',
                'delivered_at',
                'shipped_at',
                'shipping_method',
                'shipping_address',
                'payment_method',
                'payment_status',
                'customer_id',
                'order_number',
                'total_amount',
                'discount',
                'tax',
                'shipping_cost',
                'subtotal',
            ]);
        });
    }
};