<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Employee;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create 1000 fake users
        User::factory(1000)->create();

        // Run Employee Seeder
        $this->call([
            EmployeeSeeder::class,
        ]);
    }
}
