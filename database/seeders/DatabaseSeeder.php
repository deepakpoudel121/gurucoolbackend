<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding users...');

        // ✅ Create teachers
        User::factory()->teacher()->count(20)->create();

        // ✅ Create students
        User::factory()->student()->count(15)->create();
        //seed location

        $this->command->info('Seeding classes...');
        $this->call([
            TeachingClassSeeder::class,
        ]);

        $this->command->info('Seeding bookings...');
        $this->call([
            BookingSeeder::class,
        ]);

        $this->command->info('Seeding reviews...');
        $this->call([
            ReviewsSeeder::class,
        ]);

        $this->command->info('Seeding complete!');
    }
}
