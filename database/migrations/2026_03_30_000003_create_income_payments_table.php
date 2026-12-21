<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('income_payments', function (Blueprint $table) {
            // Primary Key: ใช้ UUID
            $table->uuid('id')->primary();

            // จำนวนวัน
            $table->integer('working_days')->comment('จำนวนวันที่มาทำงาน');
            $table->integer('total_job_day')->comment('จำนวนวัน job');
            $table->integer('total_holiday')->comment('จำนวนวันหยุดนักขัตฤกษ์');
            $table->integer('total_sick_day')->comment('จำนวนวันที่ลาป่วย');

            // ค่าแรงและสวัสดิการ
            $table->double('salary')->comment('ค่าแรง');
            $table->double('job_benefit')->comment('ค่า job');
            $table->double('ot_benefit')->comment('ค่า OT');
            $table->double('travel_fare')->comment('ค่ารถ');
            $table->double('food_fare')->comment('ค่าอาหาร');
            $table->double('shift_fee')->comment('ค่ากะ');
            $table->double('position_benefit')->comment('ค่าตำแหน่ง');
            $table->double('phone_fare')->comment('ค่าโทรศัพท์');
            $table->double('other_benefit')->comment('ค่าอื่นๆ');
            $table->double('incentive_bonus')->comment('เบี้ยขยัน');
            $table->double('holiday_fare')->comment('ค่าเงินพิเศษ (วันหยุดนักขัตฤกษ์)');
            $table->double('sick_leave_benefit')->comment('ค่าเงินชดเชยลาป่วย');

            // รวมรายได้
            $table->double('total_income')->comment('รวมรายได้');

            // Foreign Key
            $table->foreignUuid('employee_id')
                ->constrained('employees')
                ->cascadeOnDelete()
                ->comment('รหัสอ้างอิงถึงตาราง employees (FK to employees.id)');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('income_payments');
    }
};
