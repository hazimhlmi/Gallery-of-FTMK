<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('carousel_slides', function (Blueprint $table) {
            if (!Schema::hasColumn('carousel_slides', 'deleted_at')) {
                $table->softDeletes();
            }
        });
    }

    public function down()
    {
        Schema::table('carousel_slides', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};
