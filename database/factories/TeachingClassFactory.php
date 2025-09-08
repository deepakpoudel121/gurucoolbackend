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

    public function definition(): array
    {
        $teacher = User::where('role', 'teacher')->inRandomOrder()->first();

        return [
            'teacher_id' => User::where('role', 'teacher')->inRandomOrder()->first()->id,
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph(),
            'mode' => $this->faker->randomElement(['online', 'in-person']),
            'price' => $this->faker->randomFloat(2, 10, 200),
        ];
    }
}
