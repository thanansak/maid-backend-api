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
        Schema::create('deduction_payments', function (Blueprint $table) {
            // Primary Key: ใช้ UUID
            $table->uuid('id')->primary();

            // จำนวนวัน
            $table->integer('total_absence_day')->comment('รวมวันขาดงาน');

            // ค่าหักต่างๆ
            $table->double('absence_deduction')->comment('หักค่าขาดงาน');
            $table->double('card_deduction')->comment('ค่าทำบัตร');
            $table->double('salary_advance')->comment('เบิกเงินเดือนล่วงหน้า');

            // ค่าชุดพนักงาน
            $table->double('shirt_cost')->comment('ค่าเสื้อ');
            $table->double('pant_cost')->comment('ค่ากางเกง');
            $table->double('shoe_cost')->comment('ค่ารองเท้า');
            $table->double('total_cloth')->comment('รวมค่าเสื้อผ้า (shirt, pant, shoe)');

            // ประกันสังคมและภาษี
            $table->double('sso_deduction')->comment('หักค่าประกันสังคม');
            $table->double('withholding_tax')->comment('หักค่าประกันสังคม ณ ที่จ่าย 3% (ถ้า employee ติกว่าไม่จ่าย)');

            // รวมค่าหัก
            $table->double('total_deduction')->comment('รวมค่าหัก');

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
        Schema::dropIfExists('deduction_payments');
    }
};
