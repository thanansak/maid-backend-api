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
        Schema::create('group_employee_transfer_histories', function (Blueprint $table) {
            // Primary Key: ใช้ UUID
            $table->uuid('id')->primary();

            // พนักงานที่ถูกย้าย
            $table->foreignUuid('employee_id')
                  ->constrained('employees')
                  ->cascadeOnDelete()
                  ->comment('พนักงานที่ถูกย้าย');

            // กลุ่มเดิม (nullable = เพิ่มเข้าใหม่ ไม่มีกลุ่มเดิม)
            $table->uuid('from_work_assignment_id')->nullable()->comment('กลุ่มเดิม');
            $table->foreign('from_work_assignment_id', 'ge_history_from_wa_foreign')
                  ->references('id')->on('work_assignments')
                  ->nullOnDelete();

            // กลุ่มใหม่ (nullable = ลบออกจากกลุ่ม ไม่มีกลุ่มใหม่)
            $table->uuid('to_work_assignment_id')->nullable()->comment('กลุ่มใหม่');
            $table->foreign('to_work_assignment_id', 'ge_history_to_wa_foreign')
                  ->references('id')->on('work_assignments')
                  ->nullOnDelete();

            // ประเภทการเปลี่ยนแปลง: assigned | removed | transferred
            $table->string('action', 20)
                  ->comment('assigned = เพิ่มเข้ากลุ่ม, removed = ลบออกจากกลุ่ม, transferred = ย้ายกลุ่ม');

            // ใครเป็นคนทำ
            $table->foreignUuid('performed_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete()
                  ->comment('ผู้ดำเนินการ');

            // หมายเหตุ
            $table->text('note')->nullable()->comment('หมายเหตุ');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('group_employee_transfer_histories');
    }
};
