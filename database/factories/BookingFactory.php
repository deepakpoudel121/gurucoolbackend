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

        return [
            'student_id' => $student ? $student->id : User::factory()->student(),
            'class_id' => $class ? $class->id : TeachingClass::factory(),
            'status' => $this->faker->randomElement(['pending', 'confirmed', 'cancelled']),
        ];
    }
}
