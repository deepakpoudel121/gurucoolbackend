<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\TeachingClass;

class ReviewsFactory extends Factory
{
    protected $model = \App\Models\Reviews::class;

    public function definition(): array
    {
        $student = User::where('role', 'student')->inRandomOrder()->first();
        $class = TeachingClass::inRandomOrder()->first();

        return [
            'student_id' => $student ? $student->id : User::factory()->student(),
            'class_id' => $class ? $class->id : TeachingClass::factory(),
            'rating' => $this->faker->numberBetween(1, 5),
            'comment' => $this->faker->optional()->sentence(),
        ];
    }
}
