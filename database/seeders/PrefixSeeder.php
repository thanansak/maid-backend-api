<?php

namespace Database\Seeders;

use App\Models\Prefix;
use Illuminate\Database\Seeder;

class PrefixSeeder extends Seeder
{
    /**
     * Seed common Thai name prefixes.
     */
    public function run(): void
    {
        $prefixes = [
            ['title' => 'นาย',       'sort' => 1],
            ['title' => 'นาง',       'sort' => 2],
            ['title' => 'นางสาว',    'sort' => 3],
            ['title' => 'เด็กชาย',   'sort' => 4],
            ['title' => 'เด็กหญิง',  'sort' => 5],
        ];

        foreach ($prefixes as $prefix) {
            Prefix::updateOrCreate(
                ['title' => $prefix['title']],
                $prefix,
            );
        }
    }
}
