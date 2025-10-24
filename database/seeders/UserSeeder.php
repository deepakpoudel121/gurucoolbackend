<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin User
        DB::table('users')->insert([
            'id' => Str::uuid(),
            'email' => 'admin@lms.com',
            'password' => Hash::make('password123'),
            'first_name' => 'Admin',
            'last_name' => 'User',
            'role' => 'admin',
            'phone' => '+1234567890',
            'profile_image_url' => 'https://ui-avatars.com/api/?name=Admin+User',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Instructors
        $instructors = [
            [
                'email' => 'john.doe@lms.com',
                'first_name' => 'John',
                'last_name' => 'Doe',
                'phone' => '+1234567891',
            ],
            [
                'email' => 'jane.smith@lms.com',
                'first_name' => 'Jane',
                'last_name' => 'Smith',
                'phone' => '+1234567892',
            ],
            [
                'email' => 'michael.johnson@lms.com',
                'first_name' => 'Michael',
                'last_name' => 'Johnson',
                'phone' => '+1234567893',
            ],
        ];

        foreach ($instructors as $instructor) {
            DB::table('users')->insert([
                'id' => Str::uuid(),
                'email' => $instructor['email'],
                'password' => Hash::make('password123'),
                'first_name' => $instructor['first_name'],
                'last_name' => $instructor['last_name'],
                'role' => 'instructor',
                'phone' => $instructor['phone'],
                'profile_image_url' => 'https://ui-avatars.com/api/?name=' . urlencode($instructor['first_name'] . ' ' . $instructor['last_name']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Tutors
        $tutors = [
            [
                'email' => 'sarah.williams@lms.com',
                'first_name' => 'Sarah',
                'last_name' => 'Williams',
                'phone' => '+1234567894',
            ],
            [
                'email' => 'david.brown@lms.com',
                'first_name' => 'David',
                'last_name' => 'Brown',
                'phone' => '+1234567895',
            ],
            [
                'email' => 'emily.davis@lms.com',
                'first_name' => 'Emily',
                'last_name' => 'Davis',
                'phone' => '+1234567896',
            ],
            [
                'email' => 'robert.miller@lms.com',
                'first_name' => 'Robert',
                'last_name' => 'Miller',
                'phone' => '+1234567897',
            ],
        ];

        foreach ($tutors as $tutor) {
            DB::table('users')->insert([
                'id' => Str::uuid(),
                'email' => $tutor['email'],
                'password' => Hash::make('password123'),
                'first_name' => $tutor['first_name'],
                'last_name' => $tutor['last_name'],
                'role' => 'tutor',
                'phone' => $tutor['phone'],
                'profile_image_url' => 'https://ui-avatars.com/api/?name=' . urlencode($tutor['first_name'] . ' ' . $tutor['last_name']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Students
        $students = [
            [
                'email' => 'alice.anderson@student.com',
                'first_name' => 'Alice',
                'last_name' => 'Anderson',
                'phone' => '+1234567898',
            ],
            [
                'email' => 'bob.taylor@student.com',
                'first_name' => 'Bob',
                'last_name' => 'Taylor',
                'phone' => '+1234567899',
            ],
            [
                'email' => 'charlie.thomas@student.com',
                'first_name' => 'Charlie',
                'last_name' => 'Thomas',
                'phone' => '+1234567800',
            ],
            [
                'email' => 'diana.jackson@student.com',
                'first_name' => 'Diana',
                'last_name' => 'Jackson',
                'phone' => '+1234567801',
            ],
            [
                'email' => 'edward.white@student.com',
                'first_name' => 'Edward',
                'last_name' => 'White',
                'phone' => '+1234567802',
            ],
            [
                'email' => 'fiona.harris@student.com',
                'first_name' => 'Fiona',
                'last_name' => 'Harris',
                'phone' => '+1234567803',
            ],
            [
                'email' => 'george.martin@student.com',
                'first_name' => 'George',
                'last_name' => 'Martin',
                'phone' => '+1234567804',
            ],
            [
                'email' => 'hannah.thompson@student.com',
                'first_name' => 'Hannah',
                'last_name' => 'Thompson',
                'phone' => '+1234567805',
            ],
            [
                'email' => 'isaac.garcia@student.com',
                'first_name' => 'Isaac',
                'last_name' => 'Garcia',
                'phone' => '+1234567806',
            ],
            [
                'email' => 'julia.martinez@student.com',
                'first_name' => 'Julia',
                'last_name' => 'Martinez',
                'phone' => '+1234567807',
            ],
        ];

        foreach ($students as $student) {
            DB::table('users')->insert([
                'id' => Str::uuid(),
                'email' => $student['email'],
                'password' => Hash::make('password123'),
                'first_name' => $student['first_name'],
                'last_name' => $student['last_name'],
                'role' => 'student',
                'phone' => $student['phone'],
                'profile_image_url' => 'https://ui-avatars.com/api/?name=' . urlencode($student['first_name'] . ' ' . $student['last_name']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command->info('Users seeded successfully!');
        $this->command->info('Total users created: ' . (1 + count($instructors) + count($tutors) + count($students)));
        $this->command->info('Default password for all users: password123');
    }
}