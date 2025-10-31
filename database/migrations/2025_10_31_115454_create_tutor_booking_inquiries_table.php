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
        Schema::create('tutor_booking_inquiries', function (Blueprint $table) {
           $table->uuid('id')->primary();
        
            $table->uuid('tutor_id');
            $table->uuid('user_id');
           
            $table->dateTime('scheduled_date');
           
            $table->enum('session_type', ['one-on-one', 'group'])->default('one-on-one');
            $table->enum('status', ['scheduled', 'completed', 'cancelled', 'no-show'])->default('scheduled');
            $table->text('student_notes')->nullable();
          
            $table->string('meeting_link')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('tutor_id')->references('id')->on('tutors')->onDelete('cascade');
           
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tutor_booking_inquiries');
    }
};