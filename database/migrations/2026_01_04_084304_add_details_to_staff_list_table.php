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
        Schema::table('staff_list', function (Blueprint $table) {
            if (!Schema::hasColumn('staff_list', 'ic_number')) {
                $table->string('ic_number')->unique()->after('staff_number');
            }
            if (!Schema::hasColumn('staff_list', 'phone_number')) {
                $table->string('phone_number')->nullable()->after('ic_number');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('staff_list', function (Blueprint $table) {
            $table->dropColumn(['ic_number', 'phone_number']);
        });
    }
};
