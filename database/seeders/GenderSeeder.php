<?php

namespace Database\Seeders;

use App\Models\Gender;
use Illuminate\Database\Seeder;

class GenderSeeder extends Seeder
{
    /**
     * Seed common genders.
     */
    public function run(): void
    {
        $genders = [
            ['title' => 'ชาย',     'sort' => 1],
            ['title' => 'หญิง',    'sort' => 2],
            ['title' => 'ไม่ระบุ',  'sort' => 3],
        ];

        foreach ($genders as $gender) {
            Gender::updateOrCreate(
                ['title' => $gender['title']],
                $gender,
            );
        }
    }
}
