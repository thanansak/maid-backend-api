<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leave_days', function (Blueprint $table) {
            // Primary Key: ใช้ UUID
            $table->uuid('id')->primary();
            
            // ข้อมูลการลา
            $table->date('start_date')->comment('วันเริ่มหยุด');
            $table->date('end_date')->comment('วันสิ้นสุดวันหยุด');
            $table->double('total')->comment('รวมวันหยุด');
            $table->text('note')->nullable()->comment('หมายเหตุการลา');
            
            // Foreign Keys
            $table->foreignUuid('leave_type_id')->nullable()->constrained('leave_types')->cascadeOnDelete()->comment('รหัสอ้างอิงถึงตาราง leave_types');
            $table->foreignUuid('employee_id') ->nullable()->constrained('employees')->cascadeOnDelete()->comment('รหัสอ้างอิงถึงตาราง employees');
            
            // สถานะ
            $table->string('status', 20)->default('1')->comment('1.อนุมัติ 2.ไม่อนุมัติ');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leave_days');
    }
};
