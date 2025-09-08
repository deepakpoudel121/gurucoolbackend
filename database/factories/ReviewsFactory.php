<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\TeachingClass;

class ReviewsFactory extends Factory
{
    protected $model = \App\Models\Reviews::class;
    private $positiveComments = [
        "Excellent teacher! Very patient and knowledgeable.",
        "Great learning experience. Highly recommend!",
        "Clear explanations and well-structured lessons.",
        "The teacher made complex topics easy to understand.",
        "Professional and engaging teaching style.",
        "Worth every penny. Will definitely book again!",
        "Fantastic session with practical examples.",
        "Very helpful and supportive throughout the lesson."
    ];

    private $neutralComments = [
        "Good session overall, some room for improvement.",
        "Decent teaching but could use more interactive elements.",
        "Satisfactory experience, met my basic needs.",
        "Average lesson, nothing exceptional but adequate.",
        "The content was useful though delivery could be better."
    ];

    private $negativeComments = [
        "The session didn't meet my expectations.",
        "Teacher seemed unprepared for the lesson.",
        "Difficult to follow, needs better structure.",
        "Not worth the price paid.",
        "Communication could be clearer."
    ];

    public function definition(): array
    {
        $student = User::where('role', 'student')->inRandomOrder()->first();
        $class = TeachingClass::inRandomOrder()->first();
           $rating = $this->faker->randomElement([
            5 => 45,  // 45% 5-star
            4 => 30,  // 30% 4-star
            3 => 15,  // 15% 3-star
            2 => 7,   // 7% 2-star
            1 => 3    // 3% 1-star
        ]);

        // Select appropriate comment based on rating
        $comment = null;
        if ($this->faker->boolean(80)) { // 80% chance of having a comment
            if ($rating >= 4) {
                $comment = $this->faker->randomElement($this->positiveComments);
            } elseif ($rating == 3) {
                $comment = $this->faker->randomElement($this->neutralComments);
            } else {
                $comment = $this->faker->randomElement($this->negativeComments);
            }
        }

        return [
            'student_id' => $student ? $student->id : User::factory()->student(),
            'class_id' => $class ? $class->id : TeachingClass::factory(),
            'rating' => $rating,
            'comment' => $comment,
            'created_at' => $this->faker->dateTimeBetween('-90 days', 'now'),
        ];
    }
}
