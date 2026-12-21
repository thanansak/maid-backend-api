<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LeaveType;

class LeaveTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $leaveTypes = [
            [
                'title' => 'ลาป่วย',
                'total_days' => 30,
                'amount_per_day' => 500.00,
                'sort' => 0,
                'publish' => 1,
            ],
            [
                'title' => 'ลากิจ',
                'total_days' => 6,
                'amount_per_day' => 0.00,
                'sort' => 1,
                'publish' => 1,
            ],
            [
                'title' => 'ลาพักร้อน',
                'total_days' => 6,
                'amount_per_day' => 500.00,
                'sort' => 2,
                'publish' => 1,
            ],
            [
                'title' => 'ลาคลอด',
                'total_days' => 98,
                'amount_per_day' => 500.00,
                'sort' => 3,
                'publish' => 1,
            ],
            [
                'title' => 'ลาเพื่อรับราชการทหาร',
                'total_days' => 60,
                'amount_per_day' => 500.00,
                'sort' => 4,
                'publish' => 1,
            ],
        ];

        foreach ($leaveTypes as $leaveType) {
            LeaveType::firstOrCreate(
                ['title' => $leaveType['title']],
                $leaveType
            );
        }
    }
}
