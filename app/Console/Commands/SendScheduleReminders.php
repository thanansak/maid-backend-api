<?php

namespace App\Console\Commands;

use App\Mail\ScheduleNotificationMail;
use App\Models\ScheduleNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendScheduleReminders extends Command
{
    protected $signature = 'schedule:send-reminders';

    protected $description = 'ส่งอีเมลแจ้งเตือนนัดหมายที่ถึงกำหนดวันนี้';

    public function handle(): int
    {
        $today = Carbon::today();

        // ดึงนัดหมายวันนี้ที่ยังไม่เคยส่งแจ้งเตือน + มี email + เผยแพร่อยู่
        $schedules = ScheduleNotification::query()
            ->whereDate('date', $today)
            ->whereNull('notified_at')
            ->whereNotNull('email')
            ->whereJsonLength('email', '>', 0)
            ->where('publish', true)
            ->get();

        if ($schedules->isEmpty()) {
            $this->info('ไม่มีนัดหมายที่ต้องแจ้งเตือนวันนี้');
            return self::SUCCESS;
        }

        $sent = 0;
        $failed = 0;

        foreach ($schedules as $schedule) {
            try {
                $emails = $schedule->email ?? [];
                Mail::to($emails)
                    ->send(new ScheduleNotificationMail($schedule));

                $schedule->update(['notified_at' => now()]);
                $sent++;

                $emailList = implode(', ', $emails);
                $this->info("✅ ส่งแจ้งเตือน: {$schedule->title} → {$emailList}");
            } catch (\Exception $e) {
                $failed++;
                Log::error("❌ ส่งแจ้งเตือนล้มเหลว [{$schedule->title}]: " . $e->getMessage());
                $this->error("❌ ล้มเหลว: {$schedule->title} — {$e->getMessage()}");
            }
        }

        $this->info("สรุป: ส่งสำเร็จ {$sent} รายการ, ล้มเหลว {$failed} รายการ");

        return $failed > 0 ? self::FAILURE : self::SUCCESS;
    }
}
