<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schedule_notifications', function (Blueprint $table) {
            $table->timestamp('notified_at')->nullable()->after('publish')
                  ->comment('วันเวลาที่ส่งอีเมลแจ้งเตือนอัตโนมัติ (null = ยังไม่ส่ง)');
        });
    }

    public function down(): void
    {
        Schema::table('schedule_notifications', function (Blueprint $table) {
            $table->dropColumn('notified_at');
        });
    }
};
