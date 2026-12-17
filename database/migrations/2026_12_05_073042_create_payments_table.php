
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('payment_reference')->unique();

            // bank_transfer, qris, e_wallet, cod
            $table->string('payment_method');

            // Nama bank, e-wallet, atau payment gateway
            $table->string('provider')->nullable();

            $table->decimal('amount', 15, 2);

            // pending, waiting_verification, paid,
            // unpaid, failed, expired, refunded
            $table->string('status')->default('pending');

            // Bukti pembayaran manual
            $table->string('proof_image')->nullable();

            // Persiapan integrasi payment gateway
            $table->string('transaction_id')->nullable();
            $table->json('gateway_response')->nullable();
            $table->timestamp('expires_at')->nullable();

            // Verifikasi admin
            $table->foreignId('verified_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('verified_at')->nullable();
            $table->timestamp('paid_at')->nullable();

            $table->text('failure_reason')->nullable();

            $table->timestamps();

            $table->index(['order_id', 'status']);
            $table->index('transaction_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
