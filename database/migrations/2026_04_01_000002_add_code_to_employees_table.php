<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * เพิ่ม column `code` (รหัสพนักงาน / Emp Code) ในตาราง employees
     */
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->string('code', 20)->nullable()->after('id')->comment('รหัสพนักงาน (Emp Code)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn('code');
        });
    }
};
