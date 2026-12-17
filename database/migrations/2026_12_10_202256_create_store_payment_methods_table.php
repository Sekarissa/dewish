
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('store_payment_methods', function (Blueprint $table) {
            $table->id();

            $table->foreignId('store_id')
                ->constrained('stores')
                ->cascadeOnDelete();

            // bank_transfer atau qris
            $table->string('method_type', 30);

            // Contoh: BCA, BNI, Mandiri
            $table->string('provider', 100)->nullable();

            // Nama rekening atau label metode pembayaran
            $table->string('account_name', 150)->nullable();
            $table->string('account_number', 100)->nullable();

            // Lokasi file gambar QRIS
            $table->string('qr_image')->nullable();

            $table->string('label', 150)->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index(['store_id', 'method_type']);
            $table->index(['store_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('store_payment_methods');
    }
};
