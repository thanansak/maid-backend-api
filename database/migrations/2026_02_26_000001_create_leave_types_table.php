<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leave_types', function (Blueprint $table) {
            // Primary Key: ใช้ UUID
            $table->uuid('id')->primary();
            
            // ข้อมูลประเภทการลา
            $table->string('title', 60)->comment('ชื่อประเภทการลา');
            $table->integer('total_days')->comment('จำนวนวันลาที่อนุญาต');
            $table->double('amount_per_day')->comment('ค่าเงินชดเชยต่อวัน');

            $table->integer('sort')->default(0)->comment('ลำดับการแสดงผล');
            $table->boolean('publish')->default(true)->comment('สถานะการเผยแพร่ (1 = เผยแพร่, 0 = ไม่เผยแพร่)');            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leave_types');
    }
};
