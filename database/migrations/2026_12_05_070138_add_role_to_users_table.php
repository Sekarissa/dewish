<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // Role column already exists.
    }

    public function down(): void
    {
        // Keep the existing role column.
    }
};