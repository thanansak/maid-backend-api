<?php

namespace Database\Seeders;

use App\Models\Position;
use Illuminate\Database\Seeder;

class PositionSeeder extends Seeder
{
    /**
     * Seed common positions.
     */
    public function run(): void
    {
        $positions = [
            ['title' => 'แม่บ้าน',     'sort' => 1],
            ['title' => 'พี่เลี้ยงเด็ก', 'sort' => 2],
            ['title' => 'คนสวน',       'sort' => 3],
            ['title' => 'คนขับรถ',     'sort' => 4],
            ['title' => 'แม่ครัว',      'sort' => 5],
        ];

        foreach ($positions as $position) {
            Position::updateOrCreate(
                ['title' => $position['title']],
                $position,
            );
        }
    }
}
