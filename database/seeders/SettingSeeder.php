<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'site_title'               => 'Meeting Maid',
            'site_description'         => 'Maid Management System',
            'og_title'                 => null,
            'og_description'           => null,
            'social_security_rate'     => '5',
            'social_security_min_wage' => '1650',
            'social_security_max_wage' => '17500',
        ];

        foreach ($defaults as $key => $value) {
            Setting::firstOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
