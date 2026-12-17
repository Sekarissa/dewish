
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('seller_applications', function (Blueprint $table) {
            $table->string('store_type')->default('reseller');

            $table->string('brand_name')->nullable();
            $table->text('office_address')->nullable();
            $table->text('factory_address')->nullable();

            $table->string('bpom_document')->nullable();
            $table->string('copyright_document')->nullable();
            $table->string('business_permit_document')->nullable();

            $table->string('ceo_name')->nullable();
            $table->string('office_phone')->nullable();
            $table->string('office_email')->nullable();
        });

        Schema::table('stores', function (Blueprint $table) {
            $table->string('store_type')->default('reseller');
        });

        Schema::table('brands', function (Blueprint $table) {
            $table->foreignId('store_id')
                ->nullable()
                ->unique()
                ->constrained('stores')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('brands', function (Blueprint $table) {
            $table->dropForeign(['store_id']);
            $table->dropUnique(['store_id']);
            $table->dropColumn('store_id');
        });

        Schema::table('stores', function (Blueprint $table) {
            $table->dropColumn('store_type');
        });

        Schema::table('seller_applications', function (Blueprint $table) {
            $table->dropColumn([
                'store_type',
                'brand_name',
                'office_address',
                'factory_address',
                'bpom_document',
                'copyright_document',
                'business_permit_document',
                'ceo_name',
                'office_phone',
                'office_email',
            ]);
        });
    }
};
