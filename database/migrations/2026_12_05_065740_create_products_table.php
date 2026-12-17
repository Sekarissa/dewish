
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            $table->foreignId('store_id')
                ->constrained()->cascadeOnDelete();

            $table->foreignId('category_id')
                ->constrained()->restrictOnDelete();

            $table->foreignId('brand_id')->nullable()
                ->constrained()->nullOnDelete();

            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();

            $table->decimal('price', 12, 2);
            $table->decimal('old_price', 12, 2)->nullable();

            $table->string('image')->nullable();
            $table->unsignedInteger('stock')->default(0);
            $table->unsignedInteger('sold_count')->default(0);

            $table->string('status')->default('draft');
            $table->boolean('is_featured')->default(false);

            $table->timestamps();

            $table->index(['store_id', 'status']);
            $table->index(['category_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
