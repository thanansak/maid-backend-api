<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// ============================================================
// Scheduled Tasks
// ============================================================

// ส่งอีเมลแจ้งเตือนนัดหมายวันนี้ — ทุกวัน 07:00 น.
Schedule::command('schedule:send-reminders')->dailyAt('07:00');
