
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('store_conversations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('store_id')
                ->constrained('stores')
                ->cascadeOnDelete();

            $table->foreignId('customer_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->timestamp('last_message_at')->nullable();

            $table->timestamps();

            $table->unique(
                ['store_id', 'customer_id'],
                'store_conversations_store_customer_unique'
            );

            $table->index(['customer_id', 'last_message_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('store_conversations');
    }
};
