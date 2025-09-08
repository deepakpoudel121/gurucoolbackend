<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TeachingClass;
use App\Models\User;

class TeachingClassSeeder extends Seeder
{
    public function run(): void
    {
        $teachers = User::where('role', 'teacher')->get();

        if ($teachers->isEmpty()) {
            $this->command->info('No teachers found, skipping classes.');
            return;
        }

        foreach ($teachers as $teacher) {
            TeachingClass::factory()->count(rand(2, 3))->create([
                'teacher_id' => $teacher->id,
            ]);
        }
    }
}
