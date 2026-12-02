<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        try {
            if (!Schema::hasColumn('products', 'course')) {
                Schema::table('products', function (Blueprint $table) {
                    $table->string('course')->nullable()->after('category');
                });
            }
        } catch (\Exception $e) {
            // Ignore if column already exists or other minor error
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('course');
        });
    }
};
