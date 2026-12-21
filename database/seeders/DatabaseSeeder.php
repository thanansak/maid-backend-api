<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            UserSeeder::class,
            PrefixSeeder::class,
            GenderSeeder::class,
            BankSeeder::class,
            EducationLevelSeeder::class,
            PositionSeeder::class,
            SettingSeeder::class,
            PublicHolidaySeeder::class,
            LeaveTypeSeeder::class,
        ]);
    }
}
