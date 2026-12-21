<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PublicHoliday;

class PublicHolidaySeeder extends Seeder
{
    /**
     * Seed public holidays for year 2568 (2025).
     */
    public function run(): void
    {
        $holidays = [
            [
                'title'          => 'วันขึ้นปีใหม่',
                'start_date'     => '2025-01-01',
                'end_date'       => '2025-01-01',
                'year'           => '2568',
                'amount_per_day' => 0,
                'total'          => 1,
                'sort'           => 1,
                'publish'        => true,
            ],
            [
                'title'          => 'วันมาฆบูชา',
                'start_date'     => '2025-02-12',
                'end_date'       => '2025-02-12',
                'year'           => '2568',
                'amount_per_day' => 0,
                'total'          => 1,
                'sort'           => 2,
                'publish'        => true,
            ],
            [
                'title'          => 'วันจักรี',
                'start_date'     => '2025-04-06',
                'end_date'       => '2025-04-06',
                'year'           => '2568',
                'amount_per_day' => 0,
                'total'          => 1,
                'sort'           => 3,
                'publish'        => true,
            ],
            [
                'title'          => 'วันสงกรานต์',
                'start_date'     => '2025-04-13',
                'end_date'       => '2025-04-15',
                'year'           => '2568',
                'amount_per_day' => 0,
                'total'          => 3,
                'sort'           => 4,
                'publish'        => true,
            ],
            [
                'title'          => 'วันแรงงานแห่งชาติ',
                'start_date'     => '2025-05-01',
                'end_date'       => '2025-05-01',
                'year'           => '2568',
                'amount_per_day' => 0,
                'total'          => 1,
                'sort'           => 5,
                'publish'        => true,
            ],
            [
                'title'          => 'วันวิสาขบูชา',
                'start_date'     => '2025-05-12',
                'end_date'       => '2025-05-12',
                'year'           => '2568',
                'amount_per_day' => 0,
                'total'          => 1,
                'sort'           => 6,
                'publish'        => true,
            ],
            [
                'title'          => 'วันเฉลิมพระชนมพรรษา รัชกาลที่ 10',
                'start_date'     => '2025-07-28',
                'end_date'       => '2025-07-28',
                'year'           => '2568',
                'amount_per_day' => 0,
                'total'          => 1,
                'sort'           => 7,
                'publish'        => true,
            ],
            [
                'title'          => 'วันแม่แห่งชาติ',
                'start_date'     => '2025-08-12',
                'end_date'       => '2025-08-12',
                'year'           => '2568',
                'amount_per_day' => 0,
                'total'          => 1,
                'sort'           => 8,
                'publish'        => true,
            ],
            [
                'title'          => 'วันปิยมหาราช',
                'start_date'     => '2025-10-23',
                'end_date'       => '2025-10-23',
                'year'           => '2568',
                'amount_per_day' => 0,
                'total'          => 1,
                'sort'           => 9,
                'publish'        => true,
            ],
            [
                'title'          => 'วันพ่อแห่งชาติ',
                'start_date'     => '2025-12-05',
                'end_date'       => '2025-12-05',
                'year'           => '2568',
                'amount_per_day' => 0,
                'total'          => 1,
                'sort'           => 10,
                'publish'        => true,
            ],
            [
                'title'          => 'วันรัฐธรรมนูญ',
                'start_date'     => '2025-12-10',
                'end_date'       => '2025-12-10',
                'year'           => '2568',
                'amount_per_day' => 0,
                'total'          => 1,
                'sort'           => 11,
                'publish'        => true,
            ],
            [
                'title'          => 'วันสิ้นปี',
                'start_date'     => '2025-12-31',
                'end_date'       => '2025-12-31',
                'year'           => '2568',
                'amount_per_day' => 0,
                'total'          => 1,
                'sort'           => 12,
                'publish'        => true,
            ],
        ];

        foreach ($holidays as $holiday) {
            PublicHoliday::updateOrCreate(
                ['title' => $holiday['title'], 'year' => $holiday['year']],
                $holiday,
            );
        }
    }
}
