<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            // Primary Key: ใช้ UUID ตามที่ระบุในภาพ
            $table->uuid('id')->primary();
            
            // ข้อมูลส่วนตัว
            $table->string('first_name', 60)->comment('ชื่อ');
            $table->string('last_name', 60)->comment('นามสกุล');
            $table->string('nickname', 60)->nullable()->comment('ชื่อเล่น');
            $table->string('phone_number', 20)->comment('เบอร์โทรศัพท์');
            $table->string('line_id')->nullable()->comment('ไลน์ไอดี');
            $table->string('citizen_id', 13)->comment('เลขบัตรประชาชน');
            
            // ข้อมูลติดต่อฉุกเฉิน
            $table->string('emergency_contact_name')->comment('ชื่อผู้ติดต่อฉุกเฉิน');
            $table->string('emergency_phone_number', 20)->comment('เบอร์โทรศัพท์ผู้ติดต่อฉุกเฉิน');
            $table->string('emergency_contact_relationship')->comment('ความสัมพันธ์ผู้ติดต่อฉุกเฉิน');
            
            // ประเภทพนักงานและข้อมูลทั่วไป
            $table->string('type', 30)->default('permanent')->comment('ประเภทพนักงาน (permanent =พนักงานประจำ, temporary =พนักงานรายวัน, reserve =สแปร์พนักงานทำความสะอาด , =พนักงานต่างประเทศ)');
            $table->date('birthday')->nullable()->comment('วันเกิด');
            $table->boolean('social_security_fund')->default(1)->comment('1=จ่าย, 2=ไม่จ่าย');
            
            // Foreign Keys (ระบุว่าเป็น UUID และยอมรับค่า NULL ตามตาราง)
            $table->foreignUuid('position_id')->nullable()->constrained('positions')->nullOnDelete();
            $table->foreignUuid('education_level_id')->nullable()->constrained('education_levels')->nullOnDelete();
            $table->foreignUuid('gender_id')->nullable()->constrained('genders')->nullOnDelete();
            $table->foreignUuid('prefix_id')->nullable()->constrained('prefixes')->nullOnDelete();
            
            // การจัดการลำดับและสถานะ
            $table->integer('sort')->default(0)->comment('ลำดับการแสดงผล');
            $table->boolean('publish')->default(1)->comment('สถานะการเผยแพร่ (1 = เผยแพร่, 0 = ไม่เผยแพร่)');
            
            $table->timestamps(); // แนะนำให้เพิ่มไว้สำหรับเก็บ created_at และ updated_at
        });
       
        Schema::create('employee_addresses', function (Blueprint $table) {
            // Primary Key เป็น UUID
            $table->uuid('id')->primary();
            
            // รายละเอียดที่อยู่ (กำหนด nullable ตามตารางที่ระบุมา)
            $table->string('house_no', 255)->nullable()->comment('บ้านเลขที่');
            $table->string('village', 255)->nullable()->comment('หมู่บ้าน');
            $table->string('building', 255)->nullable()->comment('อาคาร');
            $table->string('alley', 255)->nullable()->comment('ซอย');
            $table->string('road', 255)->nullable()->comment('ถนน');
            $table->string('sub_district', 255)->nullable()->comment('ตำบล');
            $table->string('district', 255)->nullable()->comment('อำเภอ');
            $table->string('province', 255)->nullable()->comment('จังหวัด');
            $table->string('zip_code', 5)->nullable()->comment('รหัสไปรษณีย์');
            
            // Foreign Key เชื่อมไปยังตาราง employees
            // ใช้ onUpdate และ onDelete แบบ cascade เพื่อให้ข้อมูลสอดคล้องกัน
            $table->foreignUuid('employee_id')->nullable()->constrained('employees')->cascadeOnDelete()->comment('พนักงาน');
            
            // การจัดการลำดับและสถานะ
            $table->integer('sort')->default(0)->comment('ลำดับการแสดงผล');
            $table->boolean('publish')->default(true)->comment('สถานะการเผยแพร่ (1 = เผยแพร่, 0 = ไม่เผยแพร่)');
            
            $table->timestamps();
        });

        Schema::create('employee_bank_accounts', function (Blueprint $table) {
            // Primary Key: ใช้ UUID ตามที่ระบุในตาราง
            $table->uuid('id')->primary();
            
            // ข้อมูลบัญชีธนาคาร
            $table->string('account_number', 255)->nullable()->comment('เลขบัญชีธนาคาร');
            $table->string('account_name', 255)->nullable()->comment('ชื่อบัญชีธนาคาร');
            
            // Foreign Keys (เชื่อมไปยังตาราง banks และ employees)
            // ระบุว่าเป็น UUID และยอมรับค่า NULL ตามเงื่อนไข
            $table->foreignUuid('bank_id')->nullable()->constrained('banks')->comment('รหัสอ้างอิงถึงตาราง banks');
            $table->foreignUuid('employee_id')->nullable()->constrained('employees')->cascadeOnDelete()->comment('รหัสอ้างอิงถึงตาราง employees');
            
            // การจัดการลำดับและสถานะ
            $table->integer('sort')->default(0)->comment('ลำดับการแสดงผล');
            $table->boolean('publish')->default(true)->comment('สถานะการเผยแพร่ (1 = เผยแพร่, 0 = ไม่เผยแพร่)');
            
            $table->timestamps(); // สำหรับเก็บข้อมูล created_at และ updated_at
        });

        Schema::create('employee_salaries', function (Blueprint $table) {
            // Primary Key: ใช้ UUID
            $table->uuid('id')->primary();
            
            // ข้อมูลเงินเดือน
            $table->double('amount')->nullable()->comment('จำนวนเงินเดือน');
            $table->date('date')->nullable()->comment('วันที่ปรับเงินเดือน');
            
            // Foreign Key: ปรับเป็น Syntax ตามที่คุณต้องการ
            $table->foreignUuid('employee_id')->nullable()->constrained('employees')->cascadeOnDelete()->comment('รหัสอ้างอิงถึงตาราง employees');
            
            // การจัดการลำดับและสถานะ
            $table->integer('sort')->default(0)->comment('ลำดับการแสดงผล');
            $table->boolean('publish')->default(true)->comment('สถานะการเผยแพร่ (1 = เผยแพร่, 0 = ไม่เผยแพร่)');
            
            $table->timestamps();
        });
        
        Schema::create('employee_contracts', function (Blueprint $table) {
            // Primary Key: ใช้ UUID
            $table->uuid('id')->primary();
            
            // รายละเอียดสัญญา
            $table->string('code', 10)->comment('รหัสสัญญา');
            $table->date('start_date')->comment('วันเริ่มสัญญาจ้าง');
            $table->date('end_date')->comment('วันสิ้นสุดสัญญา');
            $table->integer('renewal')->default(1)->comment('รอบสัญญา');
            $table->double('amount')->comment('เงินเดือน');
            
            // ประเภทและสถานะ
            $table->string('type', 30)->default('permanent')->comment('ประเภทพนักงาน (permanent, temporary, reserve)');
            
            $table->string('status', 20)->default('1')->comment('1=อยู่ระหว่างสัญญา, 2=รอต่อสัญญา, 3=สัญญาหมดอายุ, 4=ยกเลิกสัญญา');
            
            // Foreign Key: เชื่อมไปยังตารางพนักงาน
            $table->foreignUuid('employee_id') ->nullable()->constrained('employees')->cascadeOnDelete()->comment('รหัสอ้างอิงถึงตาราง employees');
            
            $table->timestamps(); // เก็บ created_at และ updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_salaries');
        Schema::dropIfExists('employee_bank_accounts');
        Schema::dropIfExists('employee_addresses');
        Schema::dropIfExists('employees');
    }
};

