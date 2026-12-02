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
            $table->string('course')->nullable()->after('full_description');
            $table->string('supervisor')->nullable()->after('course');
            $table->dropColumn('recipients');
            $table->dropColumn('page_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('achievements', function (Blueprint $table) {
            $table->text('recipients')->nullable();
            $table->string('page_url')->nullable();
            $table->dropColumn('course');
            $table->dropColumn('supervisor');
        });
    }
};
