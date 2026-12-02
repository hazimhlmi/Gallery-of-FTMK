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
        if (!Schema::hasTable('projects')) {
            Schema::create('projects', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('category');
                $table->string('course')->nullable();
                $table->string('date');
                $table->text('description');
                $table->text('full_description');
                $table->string('image');
                $table->string('researcher');
                $table->string('researcher_initials');
                $table->text('technologies'); // Changed from json to text
                $table->string('status');
                $table->string('demo_link')->nullable();
                $table->string('github_link')->nullable();
                $table->string('link')->nullable();
                $table->softDeletes();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
