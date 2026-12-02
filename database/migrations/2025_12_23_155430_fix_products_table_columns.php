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
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'related_research_id')) {
                $table->unsignedBigInteger('related_research_id')->nullable()->after('id');
            }
            if (!Schema::hasColumn('products', 'related_research_external')) {
                $table->string('related_research_external')->nullable()->after('related_research_id');
            }
            if (!Schema::hasColumn('products', 'grant_type')) {
                $table->string('grant_type')->nullable()->after('related_research_external');
            }
            if (!Schema::hasColumn('products', 'leader_name')) {
                $table->string('leader_name')->nullable()->after('grant_type');
            }
            if (!Schema::hasColumn('products', 'contributors')) {
                $table->text('contributors')->nullable()->after('leader_name');
            }
            if (Schema::hasColumn('products', 'member_count')) {
                $table->dropColumn('member_count');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No safe down needed for fix migration usually, but strictly:
        Schema::table('products', function (Blueprint $table) {
            // Logic to reverse is complex contextually, skipping for fix migration.
        });
    }
};
