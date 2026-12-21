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
        schema::create('work_assignments', function (Blueprint $table) {
            // Primary Key: ใช้ UUID
            $table->uuid('id')->primary();

            // ข้อมูลค่าแรงและจำนวนคน
            $table->double('supervisor_wage')->nullable()->comment('ค่าเบิกรายวันหัวหน้า');
            $table->double('employee_wage')->nullable()->comment('ค่าเบิกรายวันพนักงาน');
            $table->integer('headcount')->nullable()->comment('จำนวนพนักงานในโครงการนี้');

            // Foreign Key: เชื่อมไปยังตาราง customer_properties
            $table->foreignUuid('property_id')->nullable()->constrained('customer_properties')->cascadeOnDelete()->comment('รหัสอ้างอิงถึงตาราง customer_properties');

            $table->timestamps();
        });

        Schema::create('time_attendances', function (Blueprint $table) {
            // Primary Key: ใช้ UUID
            $table->uuid('id')->primary();

            // ข้อมูลการเข้างาน
            $table->date('date')->comment('วันที่เข้างาน');
            $table->string('type', 30)->default('permanent')->comment('ประเภทการเข้างาน (permanent=พนักงานประจำ, replacement=พนักงานทดแทน)');
            $table->string('status', 20)->comment('1.มา 2.ไม่มา');
            $table->text('note')->nullable()->comment('หมายเหตุพนักงานทดแทน');

            // Foreign Keys: เชื่อมไปยังตารางการมอบหมายงานและพนักงาน
            $table->foreignUuid('work_assignment_id')->nullable()->constrained('work_assignments')->cascadeOnDelete()->comment('รหัสอ้างอิงถึงตาราง work_assignments');
            $table->foreignUuid('employee_id')->nullable()->constrained('employees')->cascadeOnDelete()->comment('รหัสอ้างอิงถึงตาราง employees');
            $table->foreignUuid('replacement_employee_id')->nullable()->constrained('employees')->nullOnDelete()->comment('พนักงานทดแทน (เมื่อ status=absent/leave)');
            $table->foreignUuid('leave_day_id')->nullable()->constrained('leave_days')->nullOnDelete()->comment('อ้างอิงใบลา (auto-sync)');
            $table->timestamps();
        });

        Schema::create('group_employees', function (Blueprint $table) {
            // Primary Key: ใช้ UUID
            $table->uuid('id')->primary();

            // Foreign Keys: เชื่อมไปยังการมอบหมายงานและพนักงาน
            $table->foreignUuid('work_assignment_id')->nullable()->constrained('work_assignments')->cascadeOnDelete()->comment('รหัสอ้างอิงถึงตาราง work_assignments');
            $table->foreignUuid('employee_id')->nullable()->constrained('employees')->cascadeOnDelete()->comment('รหัสอ้างอิงถึงตาราง employees');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('group_employees');
        Schema::dropIfExists('time_attendances');
        Schema::dropIfExists('work_assigments');
    }
};
