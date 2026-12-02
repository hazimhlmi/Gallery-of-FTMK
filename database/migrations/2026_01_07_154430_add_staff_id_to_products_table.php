<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->unsignedBigInteger('staff_id')->nullable()->after('id');
            // Assuming the table is named 'staff_users' based on context. 
            // If strictly enforced, add: $table->foreign('staff_id')->references('id')->on('staff_users')->onDelete('set null');
            // For now, just the column is safer to avoid constraint errors if table name varies.
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('staff_id');
        });
    }
};
