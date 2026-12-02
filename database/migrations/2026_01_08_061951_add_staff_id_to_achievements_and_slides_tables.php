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
        Schema::table('achievements', function (Blueprint $table) {
            $table->integer('staff_id')->nullable()->after('id');
        });

        Schema::table('carousel_slides', function (Blueprint $table) {
            $table->integer('staff_id')->nullable()->after('id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('achievements', function (Blueprint $table) {
            $table->dropColumn('staff_id');
        });

        Schema::table('carousel_slides', function (Blueprint $table) {
            $table->dropColumn('staff_id');
        });
    }
};
