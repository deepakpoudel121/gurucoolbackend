<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\TeachingClass;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TeachingClass>
 */
class TeachingClassFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * 
     * 
     * 
     * @return array<string, mixed>
     */
    protected $model = \App\Models\TeachingClass::class;
     private $subjects = [
        'Mathematics' => [
            'Algebra Fundamentals',
            'Calculus Made Simple',
            'Statistics and Probability',
            'Geometry Essentials',
            'Advanced Mathematics',
            'Linear Algebra Basics'
        ],
        'Programming' => [
            'Python for Beginners',
            'Web Development with React',
            'JavaScript Masterclass',
            'Database Design Fundamentals',
            'Mobile App Development',
            'Data Structures & Algorithms'
        ],
        'Languages' => [
            'English Conversation Practice',
            'Spanish Grammar Intensive',
            'French for Travel',
            'Business English',
            'IELTS Preparation',
            'Creative Writing Workshop'
        ],
        'Science' => [
            'Physics Concepts Explained',
            'Chemistry Lab Techniques',
            'Biology for Medical Students',
            'Environmental Science',
            'Organic Chemistry Basics',
            'Quantum Physics Introduction'
        ],
        'Business' => [
            'Digital Marketing Strategy',
            'Financial Planning Basics',
            'Project Management Essentials',
            'Entrepreneurship 101',
            'Data Analysis for Business',
            'Leadership Skills Development'
        ],
        'Arts' => [
            'Watercolor Painting Techniques',
            'Digital Art with Photoshop',
            'Music Theory Fundamentals',
            'Photography Composition',
            'Graphic Design Principles',
            'Creative Drawing Workshop'
        ]
    ];

     public function definition(): array
    {
        $teacher = User::where('role', 'teacher')->inRandomOrder()->first();
        
        // Select a random subject category and specific class
        $category = $this->faker->randomElement(array_keys($this->subjects));
        $title = $this->faker->randomElement($this->subjects[$category]);
        
        // Create realistic descriptions based on the title
        $descriptions = [
            "Comprehensive course designed for students looking to master {$title}. This interactive session combines theory with practical applications.",
            "Join this engaging {$title} class where you'll learn through hands-on exercises and real-world examples.",
            "Perfect for beginners and intermediate learners. This {$title} course covers essential concepts with personalized attention.",
            "Intensive {$title} session focusing on key principles and practical implementation. Suitable for all skill levels.",
            "Transform your understanding of {$title} with this structured, results-oriented learning experience."
        ];

        // Realistic pricing based on subject complexity and mode
        $mode = $this->faker->randomElement(['online', 'in-person']);
        $basePrices = [
            'Mathematics' => [25, 45],
            'Programming' => [35, 65],
            'Languages' => [20, 40],
            'Science' => [30, 55],
            'Business' => [40, 75],
            'Arts' => [25, 50]
        ];

        $priceRange = $basePrices[$category];
        $basePrice = $this->faker->numberBetween($priceRange[0], $priceRange[1]);
        
        // In-person classes typically cost 20-30% more
        if ($mode === 'in-person') {
            $basePrice = $basePrice * $this->faker->randomFloat(2, 1.2, 1.3);
        }

        return [
            'teacher_id' => $teacher ? $teacher->id : User::factory()->teacher(),
            'title' => $title,
            'description' => $this->faker->randomElement($descriptions),
            'mode' => $mode,
            'price' => round($basePrice, 2),
            'duration' => $this->faker->randomElement([30, 45, 60, 90, 120]), // minutes
            'max_students' => $this->faker->randomElement([1, 3, 5, 8, 10, 15]),
            'skill_level' => $this->faker->randomElement(['Beginner', 'Intermediate', 'Advanced', 'All Levels']),
            'category' => $category,
            'is_active' => $this->faker->boolean(90), // 90% of classes are active
        ];
    }
}
