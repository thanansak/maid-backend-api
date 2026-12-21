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
        Schema::create('schedule_notifications', function (Blueprint $table) {
            // Primary Key: ใช้ UUID
            $table->uuid('id')->primary();
            
            // ข้อมูลการแจ้งเตือน
            $table->string('title', 150)->comment('ชื่อแจ้งเตือน');
            $table->text('note')->nullable()->comment('หมายเหตุ');
            $table->string('email')->nullable()->comment('เมลสำหรับแจ้งเตือน');
            $table->dateTime('date')->comment('วันที่แจ้งเตือน');
            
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
        Schema::dropIfExists('schedule_notifications');
    }
};
