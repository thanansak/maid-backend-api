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
       Schema::create('income_expenses_categories', function (Blueprint $table) {
            // Primary Key: ใช้ UUID
            $table->uuid('id')->primary();
            
            // ข้อมูลหมวดหมู่
            $table->string('title', 50)->comment('ชื่อหมวดหมู่');
            $table->string('type', 50)->comment('1.รายรับ, 2.รายจ่าย');
            
            // การจัดการลำดับและสถานะ
            $table->integer('sort')->default(0)->comment('ลำดับการแสดงผล');
            $table->boolean('publish')->default(true)->comment('สถานะการเผยแพร่ (1 = เผยแพร่, 0 = ไม่เผยแพร่)');           
            $table->timestamps();
        });

        Schema::create('incomes', function (Blueprint $table) {
            // Primary Key: ใช้ UUID
            $table->uuid('id')->primary();
            
            // ข้อมูลรายรับ
            $table->string('title', 50)->comment('ชื่อรายรับ');
            $table->double('amount')->comment('จำนวนเงิน');
            $table->date('date')->comment('วันที่รับเงิน');
            $table->text('note')->nullable()->comment('หมายเหตุ');
            
            // ข้อมูลภาษีและยอดสุทธิ
            $table->double('vat_amount')->nullable()->comment('จำนวนเงินหลังจากคำนวณภาษี');
            $table->double('withholding_tax_amount')->nullable()->comment('ยอดถูกหัก ณ ที่จ่าย');
            $table->double('net_total')->nullable()->comment('เงินสุทธิ');
            
            // Foreign Keys
            $table->foreignUuid('income_expenses_category_id')->constrained('income_expenses_categories')->cascadeOnDelete()->comment('รหัสอ้างอิงถึงตารางหมวดหมู่รายรับ-รายจ่าย');
            $table->foreignUuid('customer_id')->nullable()->constrained('customers')->cascadeOnDelete()->comment('รหัสอ้างอิงถึงตารางลูกค้า');            
            $table->timestamps();
        });

        Schema::create('expenses', function (Blueprint $table) {
            // Primary Key: ใช้ UUID
            $table->uuid('id')->primary();
            
            // ข้อมูลรายจ่าย
            $table->string('title', 50)->comment('ชื่อรายจ่าย');
            $table->double('amount')->comment('จำนวนเงิน');
            $table->date('date')->comment('วันที่จ่ายเงิน');
            $table->text('note')->nullable()->comment('หมายเหตุ');
            
            // ข้อมูลภาษีและยอดสุทธิ
            $table->double('vat_amount')->nullable()->comment('จำนวนเงินหลังจากคำนวณภาษี');
            $table->double('withholding_tax_amount')->nullable()->comment('ยอดถูกหัก ณ ที่จ่าย');
            $table->double('net_total')->nullable()->comment('เงินสุทธิที่ควรจ่าย');
            
            // Foreign Keys
            $table->foreignUuid('income_expenses_category_id')->constrained('income_expenses_categories')->cascadeOnDelete()->comment('รหัสอ้างอิงถึงตารางหมวดหมู่รายรับ-รายจ่าย');
            $table->foreignUuid('customer_id')->nullable()->constrained('customers')->cascadeOnDelete()->comment('รหัสอ้างอิงถึงตารางลูกค้า');            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expenses');
        Schema::dropIfExists('incomes');
        Schema::dropIfExists('income_expense_categories');
    }
};
