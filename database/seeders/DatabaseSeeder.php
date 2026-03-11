<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Call EmployeeSeeder to populate employee data
        $this->call([
            AttendanceSettingSeeder::class,
            EmployeeSeeder::class,
            // NewsSeeder::class,
            // PengajuanSeeder::class,
        ]);
    }
}
