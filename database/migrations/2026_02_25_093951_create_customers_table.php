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
        Schema::create('customers', function (Blueprint $table) {
            // Primary Key: ใช้ UUID ตามที่กำหนดในตาราง
            $table->uuid('id')->primary();
            
            // ข้อมูลส่วนตัวลูกค้า
            $table->string('first_name', 60)->comment('ชื่อ');
            $table->string('last_name', 60)->comment('นามสกุล');
            $table->string('nickname', 60)->nullable()->comment('ชื่อเล่น');
            $table->string('phone_number', 20)->comment('เบอร์โทร');
            $table->string('line_id', 20)->nullable()->comment('ไอดีไลน์');
            
            // การจัดการลำดับและสถานะ
            $table->integer('sort')->default(0)->comment('ลำดับการแสดงผล');
            $table->boolean('publish')->default(true)->comment('สถานะการเผยแพร่ (1 = เผยแพร่, 0 = ไม่เผยแพร่)');
            
            $table->timestamps(); // เก็บ created_at และ updated_at
        });

        Schema::create('customer_properties', function (Blueprint $table) {
            $table->uuid('id')->primary();
    
            // ข้อมูลที่อยู่
            
            $table->string('house_no', 255)->nullable()->comment('บ้านเลขที่');
            $table->string('village', 255)->nullable()->comment('ชื่อหมู่บ้าน, โครงการ');
            $table->string('building', 255)->nullable()->comment('ชื่ออาคาร');
            $table->string('alley', 255)->nullable()->comment('ชื่อซอยถนน');
            $table->string('road', 255)->nullable()->comment('ชื่อถนน');
            $table->string('sub_district', 255)->nullable()->comment('ชื่อตำบล');
            $table->string('district', 255)->nullable()->comment('ชื่ออำเภอ');
            $table->string('province', 255)->nullable()->comment('ชื่อจังหวัด');
            $table->string('zip_code', 5)->nullable()->comment('เลขรหัสไปรษณีย์');
    
            // Foreign Key: เชื่อมไปยังตาราง customers
            $table->foreignUuid('customer_id')->nullable()->constrained('customers')->cascadeOnDelete()->comment('รหัสอ้างอิงถึงตาราง customers');
    
            // การจัดการลำดับและสถานะ
            $table->integer('sort')->default(0)->comment('ลำดับการแสดงผล');
            $table->boolean('publish')->default(true)->comment('สถานะการเผยแพร่ (1 = เผยแพร่, 0 = ไม่เผยแพร่)');
    
            $table->timestamps();
        });

        Schema::create('customer_contracts', function (Blueprint $table) {
            // Primary Key: ใช้ UUID
            $table->uuid('id')->primary();
            
            // ข้อมูลสัญญาและโครงการ
            $table->string('code', 10)->comment('รหัสสัญญา');
            $table->string('title', 255)->nullable()->comment('ชื่อโครงการ');
            $table->date('start_date')->comment('วันเริ่มสัญญาจ้าง');
            $table->date('end_date')->comment('วันสิ้นสุดสัญญา');
            $table->integer('renewal')->comment('รอบสัญญา');
            
            // ข้อมูลจำนวนบุคลากรและรูปแบบงาน
            $table->integer('supervisor_count')->nullable()->comment('จำนวนหัวหน้า');
            $table->integer('employee_count')->nullable()->comment('จำนวนแม่บ้าน');
            $table->boolean('is_reserve')->default(false)->comment('สแปร์พนักงานทำความสะอาด (1=มี, 0=ไม่มี)');
            $table->double('service_price_per_month')->comment('ราคาบริการตามสัญญาต่อเดือน');
            $table->integer('working_day')->comment('จำนวนวันที่ปฏิบัติงาน');
            
            // Foreign Key: เชื่อมไปยังตาราง customer_properties
            $table->foreignUuid('property_id')->nullable()->constrained('customer_properties')->cascadeOnDelete()->comment('รหัสอ้างอิงถึงตาราง customer_properties');
            
            // ข้อมูลผู้จัดการโครงการ
            $table->string('manager_name', 255)->nullable()->comment('ชื่อผู้จัดการโครงการ');
            $table->string('manager_phone', 20)->nullable()->comment('เบอร์โทรผู้จัดการ');
            $table->text('manager_address')->nullable()->comment('ที่อยู่ผู้จัดการ');
            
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
        Schema::dropIfExists('customers_contracts');
        Schema::dropIfExists('customer_properties');
        Schema::dropIfExists('customers');
    }
};
