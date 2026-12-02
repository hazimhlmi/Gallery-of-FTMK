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
        Schema::table('carousel_slides', function (Blueprint $row) {
            $row->string('title')->nullable()->change();
            $row->text('text')->nullable()->change();
            $row->string('link')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('carousel_slides', function (Blueprint $row) {
            $row->string('title')->nullable(false)->change();
            $row->text('text')->nullable(false)->change();
            $row->string('link')->nullable(false)->change();
        });
    }
};
