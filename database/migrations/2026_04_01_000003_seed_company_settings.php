<?php

use Illuminate\Database\Migrations\Migration;
use App\Models\Setting;

return new class extends Migration
{
    /**
     * เพิ่มข้อมูลบริษัท (ใช้แสดงบนสลิปเงินเดือน)
     */
    public function up(): void
    {
        $companySettings = [
            'company_tax_id'  => '',
            'company_address' => '',
            'company_phone'   => '',
            'company_hotline' => '',
            'company_line'    => '',
        ];

        foreach ($companySettings as $key => $value) {
            Setting::firstOrCreate(
                ['key' => $key],
                ['value' => $value],
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Setting::whereIn('key', [
            'company_tax_id',
            'company_address',
            'company_phone',
            'company_hotline',
            'company_line',
        ])->delete();
    }
};
