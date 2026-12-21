<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * เปลี่ยน email column จาก string → json เพื่อรองรับหลาย email
     */
    public function up(): void
    {
        // 1. แปลงข้อมูลเก่า: single email string → JSON array
        DB::table('schedule_notifications')
            ->whereNotNull('email')
            ->where('email', '!=', '')
            ->orderBy('id')
            ->each(function ($row) {
                DB::table('schedule_notifications')
                    ->where('id', $row->id)
                    ->update(['email' => json_encode([$row->email])]);
            });

        // 2. แปลง record ที่ email เป็น empty string → null
        DB::table('schedule_notifications')
            ->where('email', '')
            ->update(['email' => null]);

        // 3. เปลี่ยน column type เป็น json
        Schema::table('schedule_notifications', function (Blueprint $table) {
            $table->json('email')->nullable()->comment('อีเมลสำหรับแจ้งเตือน (JSON array)')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // 1. เปลี่ยน column type กลับเป็น string
        Schema::table('schedule_notifications', function (Blueprint $table) {
            $table->string('email')->nullable()->comment('เมลสำหรับแจ้งเตือน')->change();
        });

        // 2. แปลง JSON array กลับเป็น single email (ดึง element แรก)
        DB::table('schedule_notifications')
            ->whereNotNull('email')
            ->where('email', '!=', '')
            ->orderBy('id')
            ->each(function ($row) {
                $emails = json_decode($row->email, true);
                $firstEmail = is_array($emails) ? ($emails[0] ?? null) : $row->email;

                DB::table('schedule_notifications')
                    ->where('id', $row->id)
                    ->update(['email' => $firstEmail]);
            });
    }
};
