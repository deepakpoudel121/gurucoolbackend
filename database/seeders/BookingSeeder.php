<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Booking;
use App\Models\User;
use App\Models\TeachingClass;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        $students = User::where('role', 'student')->get();
        $classes = TeachingClass::all();

        if ($students->isEmpty() || $classes->isEmpty()) {
            $this->command->info('No students or classes found, skipping bookings.');
            return;
        }

        foreach ($students as $student) {
            $randomClasses = $classes->random(rand(1, min(3, $classes->count())));

            foreach ($randomClasses as $class) {
                Booking::factory()->create([
                    'student_id' => $student->id,
                    'class_id' => $class->id,
                ]);
            }
        }
    }
}
