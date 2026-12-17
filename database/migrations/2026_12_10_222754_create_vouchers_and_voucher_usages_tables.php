
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();

            // Voucher dibuat oleh admin atau seller
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('creator_role', 20);

            // Null = voucher global dari admin
            // Berisi store_id = voucher khusus toko
            $table->foreignId('store_id')
                ->nullable()
                ->constrained('stores')
                ->cascadeOnDelete();

            $table->string('code', 50)->unique();
            $table->string('name');

            // product atau shipping
            $table->enum('type', ['product', 'shipping']);

            // percent, fixed, free_shipping,
            // shipping_fixed, shipping_percent
            $table->string('discount_type', 30);

            $table->decimal('discount_value', 15, 2)->default(0);
            $table->decimal('minimum_purchase', 15, 2)->default(0);
            $table->decimal('maximum_discount', 15, 2)->nullable();

            $table->unsignedInteger('quota')->nullable();
            $table->unsignedInteger('usage_count')->default(0);
            $table->unsignedInteger('per_user_limit')->nullable();

            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();

            $table->boolean('is_active')->default(true);
            $table->text('description')->nullable();

            $table->timestamps();

            $table->index(['type', 'is_active']);
            $table->index(['store_id', 'is_active']);
            $table->index(['starts_at', 'ends_at']);
        });

        Schema::create('voucher_usages', function (Blueprint $table) {
            $table->id();

            $table->foreignId('voucher_id')
                ->constrained('vouchers')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnDelete();

            $table->decimal('discount_amount', 15, 2)->default(0);

            $table->timestamp('redeemed_at')->useCurrent();

            $table->timestamps();

            // Satu voucher yang sama hanya dicatat sekali per order.
            $table->unique(['voucher_id', 'order_id']);

            $table->index(['voucher_id', 'user_id']);
            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('voucher_usages');
        Schema::dropIfExists('vouchers');
    }
};
