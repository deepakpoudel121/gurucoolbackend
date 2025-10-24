<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
    {
        Schema::create('tutor_subjects', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tutor_id');
            $table->uuid('subject_id');
            $table->enum('proficiency_level', ['beginner', 'intermediate', 'expert'])->default('intermediate');
            $table->timestamps();

            $table->foreign('tutor_id')->references('id')->on('tutors')->onDelete('cascade');
            $table->foreign('subject_id')->references('id')->on('subjects')->onDelete('cascade');
            
            $table->unique(['tutor_id', 'subject_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('tutor_subjects');
    }
};
