<?php

namespace Database\Seeders;

use App\Models\EducationLevel;
use Illuminate\Database\Seeder;

class EducationLevelSeeder extends Seeder
{
    /**
     * Seed common Thai education levels.
     */
    public function run(): void
    {
        $levels = [
            ['title' => 'ต่ำกว่ามัธยมศึกษา',       'sort' => 1],
            ['title' => 'มัธยมศึกษาตอนต้น (ม.3)',   'sort' => 2],
            ['title' => 'มัธยมศึกษาตอนปลาย (ม.6)',  'sort' => 3],
            ['title' => 'ประกาศนียบัตรวิชาชีพ (ปวช.)', 'sort' => 4],
            ['title' => 'ประกาศนียบัตรวิชาชีพชั้นสูง (ปวส.)', 'sort' => 5],
            ['title' => 'ปริญญาตรี',                 'sort' => 6],
            ['title' => 'ปริญญาโท',                  'sort' => 7],
            ['title' => 'ปริญญาเอก',                 'sort' => 8],
            ['title' => 'อื่นๆ',                     'sort' => 9],
        ];

        foreach ($levels as $level) {
            EducationLevel::updateOrCreate(
                ['title' => $level['title']],
                $level,
            );
        }
    }
}
