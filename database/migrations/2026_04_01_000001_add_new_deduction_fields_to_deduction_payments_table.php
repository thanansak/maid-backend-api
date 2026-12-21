<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * เพิ่ม fields ค่าหักตามสลิปจริง:
     * - เงินประกันการทำงาน
     * - เบิกล่วงหน้า 4 งวด (วันที่ 5, 10, 15, 20)
     * - เบิกฉุกเฉิน
     */
    public function up(): void
    {
        Schema::table('deduction_payments', function (Blueprint $table) {
            $table->double('work_guarantee')->default(0)->after('total_absence_day')->comment('เงินประกันการทำงาน');
            $table->double('advance_day_5')->default(0)->after('salary_advance')->comment('เบิกล่วงหน้าวันที่ 5');
            $table->double('advance_day_10')->default(0)->after('advance_day_5')->comment('เบิกล่วงหน้าวันที่ 10');
            $table->double('advance_day_15')->default(0)->after('advance_day_10')->comment('เบิกล่วงหน้าวันที่ 15');
            $table->double('advance_day_20')->default(0)->after('advance_day_15')->comment('เบิกล่วงหน้าวันที่ 20');
            $table->double('emergency_advance')->default(0)->after('advance_day_20')->comment('เบิกฉุกเฉิน');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('deduction_payments', function (Blueprint $table) {
            $table->dropColumn([
                'work_guarantee',
                'advance_day_5',
                'advance_day_10',
                'advance_day_15',
                'advance_day_20',
                'emergency_advance',
            ]);
        });
    }
};
