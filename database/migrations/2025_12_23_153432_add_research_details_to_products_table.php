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
            $table->string('grant_type')->nullable()->after('related_research_external'); // 'Grant', 'No Grant'
            $table->string('leader_name')->nullable()->after('grant_type');
            $table->integer('member_count')->nullable()->after('leader_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['grant_type', 'leader_name', 'member_count']);
        });
    }
};
