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
        Schema::create('pay_slips', function (Blueprint $table) {
            // Primary Key: ใช้ UUID
            $table->uuid('id')->primary();

            // ข้อมูลทางการเงิน
            $table->double('loan_deduction')->comment('เงินกู้');
            $table->double('total_net_income')->comment('เงินได้สุทธิ');
            $table->double('income_payment')->comment('รวมค่าจ่าย');
            $table->double('deduction_payment')->comment('รวมค่าหัก');
            $table->double('total_salary')->comment('เงินเดือนสุทธิ');

            // วันที่
            $table->date('date_of_paid')->comment('วันที่จ่ายเงินเดือน');
            $table->date('period')->comment('เดือนปีงวดที่จ่าย');

            // หมายเหตุ
            $table->text('note')->nullable()->comment('หมายเหตุ');

            // Foreign Keys
            $table->foreignUuid('employee_id')
                ->constrained('employees')
                ->cascadeOnDelete()
                ->comment('รหัสอ้างอิงถึงตาราง employees (FK to employees.id)');

            $table->foreignUuid('bank_id')
                ->constrained('banks')
                ->cascadeOnDelete()
                ->comment('รหัสอ้างอิงถึงตาราง banks (FK to banks.id)');

            $table->foreignUuid('salary_id')
                ->constrained('employee_salaries')
                ->cascadeOnDelete()
                ->comment('รหัสอ้างอิงถึงตาราง employee_salaries (FK to employee_salaries.id)');

            $table->foreignUuid('bank_account_id')
                ->constrained('employee_bank_accounts')
                ->cascadeOnDelete()
                ->comment('รหัสอ้างอิงถึงตาราง employee_bank_accounts (FK to employee_bank_accounts.id)');

            $table->foreignUuid('property_id')
                ->constrained('customer_properties')
                ->cascadeOnDelete()
                ->comment('รหัสอ้างอิงถึงตาราง customer_properties (FK to customer_properties.id)');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pay_slips');
    }
};
