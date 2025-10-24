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
        Schema::create('booking_sessions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('student_id');
            $table->uuid('tutor_id');
            $table->uuid('payment_id')->nullable();
            $table->uuid('subject_id');
            $table->dateTime('scheduled_start');
            $table->dateTime('scheduled_end');
            $table->enum('session_type', ['one-on-one', 'group'])->default('one-on-one');
            $table->enum('status', ['scheduled', 'completed', 'cancelled', 'no-show'])->default('scheduled');
            $table->text('student_notes')->nullable();
            $table->text('tutor_notes')->nullable();
            $table->string('meeting_link')->nullable();
            $table->timestamps();

            $table->foreign('student_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('tutor_id')->references('id')->on('tutors')->onDelete('cascade');
            $table->foreign('payment_id')->references('id')->on('payments')->onDelete('set null');
            $table->foreign('subject_id')->references('id')->on('subjects')->onDelete('restrict');
        });
    }

    public function down()
    {
        Schema::dropIfExists('booking_sessions');
    }
};
