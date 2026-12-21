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
        Schema::create('public_holidays', function (Blueprint $table) {
            // Primary Key: ใช้ UUID
            $table->uuid('id')->primary();
            
            // ข้อมูลวันหยุด
            $table->string('title', 60)->comment('ชื่อวันหยุด');
            $table->date('start_date')->comment('วันเริ่มหยุด');
            $table->date('end_date')->comment('วันสิ้นสุดวันหยุด');
            $table->string('year', 4)->comment('ปีที่หยุด');
            
            // ข้อมูลค่าตอบแทนและจำนวนวัน
            $table->double('amount_per_day')->comment('ค่าแรงต่อวัน');
            $table->double('total')->comment('รวมวันหยุด');
            
            // การจัดการลำดับและสถานะ
            $table->integer('sort')->default(0)->comment('ลำดับการแสดงผล');
            $table->boolean('publish')->default(true)->comment('สถานะการเผยแพร่ (1 = เผยแพร่, 0 = ไม่เผยแพร่)');            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('public_holidays');
    }
};
