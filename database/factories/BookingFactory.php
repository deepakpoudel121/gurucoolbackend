<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\TeachingClass;

class BookingFactory extends Factory
{
    protected $model = \App\Models\Booking::class;

    public function definition(): array
    {
        $student = User::where('role', 'student')->inRandomOrder()->first();
        $class = TeachingClass::inRandomOrder()->first();
        $bookingDate = $this->faker->dateTimeBetween('-30 days', '+60 days');


        return [
            'student_id' => $student ? $student->id : User::factory()->student(),
            'class_id' => $class ? $class->id : TeachingClass::factory(),
            'status' => $this->faker->randomElement(['pending', 'confirmed', 'cancelled']),
            'booking_date' => $bookingDate,
             'notes' => $this->faker->optional(30)->randomElement([
                'Looking forward to this session!',
                'Please confirm the meeting location.',
                'I have some specific questions to discuss.',
                'This is a follow-up session.',
                'First time booking with this teacher.',
            ]),
        ];
    }
}
