<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('teaching_classes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained('users')->onDelete('cascade');
            $table->string('title');
            $table->text('description');
            $table->enum('mode', ['online', 'in-person'])->default('online');
            $table->decimal('price', 8, 2);
            $table->timestamps();
            $table->integer('duration'); // in minutes
            $table->integer('max_students')->default(1);
            $table->enum('skill_level', ['Beginner', 'Intermediate', 'Advanced', 'All Levels'])->default('All Levels');
            $table->string('category');
            $table->boolean('is_active')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teaching_classes');
    }
};
