
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->foreignId('seller_order_id')
                ->nullable()
                ->unique()
                ->after('order_id')
                ->constrained('seller_orders')
                ->cascadeOnDelete();

            // Snapshot rekening atau QRIS yang digunakan
            // saat pelanggan melakukan checkout.
            $table->json('payment_details_snapshot')
                ->nullable()
                ->after('provider');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['seller_order_id']);
            $table->dropUnique(['seller_order_id']);
            $table->dropColumn([
                'seller_order_id',
                'payment_details_snapshot',
            ]);
        });
    }
};
