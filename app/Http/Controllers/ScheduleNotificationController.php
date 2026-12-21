<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Mail;
use App\Models\ScheduleNotification;
use App\Mail\ScheduleNotificationMail;

class ScheduleNotificationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $scheduleNotifications = ScheduleNotification::get([
            'id', 'title', 'note', 'email', 'date', 'sort', 'publish',
        ]);

        return response()->json($scheduleNotifications);
    }

    /**
     * Get a single scheduleNotification.
     */
    public function show(ScheduleNotification $scheduleNotification): JsonResponse
    {
        return response()->json($scheduleNotification);
    }

    /**
     * Create or update a scheduleNotification.
     */
    public function store(Request $request): JsonResponse
    {
        $scheduleNotification = ScheduleNotification::findOrNew($request->id);

        $request->validate([
            'title'   => ['required', 'string', 'max:150'],
            'note'    => ['nullable', 'string'],
            'email'   => ['nullable', 'array'],
            'email.*' => ['required', 'email'],
            'date'    => ['required', 'date'],
        ]);

        $scheduleNotification->title   = $request->title;
        $scheduleNotification->note    = $request->note;
        $scheduleNotification->email   = $request->email;
        $scheduleNotification->date    = $request->date;

        if ($scheduleNotification->save()) {
            // ส่งอีเมลแจ้งเตือนถ้ามี email (รองรับหลาย email)
            $emails = $scheduleNotification->email ?? [];
            if (!empty($emails)) {
                try {
                    Mail::to($emails)
                        ->send(new ScheduleNotificationMail($scheduleNotification));
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::error("Failed to send schedule notification email: " . $e->getMessage());
                }
            }

            return response()->json($scheduleNotification, $scheduleNotification->wasRecentlyCreated ? 201 : 200);
        }

        return response()->json(['message' => 'บันทึกข้อมูลไม่สำเร็จ'], 500);
    }

    /**
     * Delete a scheduleNotification.
     */
    public function destroy(ScheduleNotification $scheduleNotification): JsonResponse
    {
        $scheduleNotification->delete();

        return response()->json(['message' => 'ScheduleNotification deleted.']);
    }

    /**
     * Toggle publish status.
     */
    public function publish(ScheduleNotification $scheduleNotification): JsonResponse
    {
        $scheduleNotification->update(['publish' => !$scheduleNotification->publish]);

        return response()->json($scheduleNotification);
    }

    /**
     * Reorder scheduleNotifications.
     */
    public function sort(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'orderedIds'   => ['required', 'array'],
            'orderedIds.*' => ['required', 'string'],
        ]);

        foreach ($validated['orderedIds'] as $index => $id) {
            ScheduleNotification::where('id', $id)->update(['sort' => $index]);
        }

        return response()->json(['message' => 'Reordered successfully.']);
    }
}
