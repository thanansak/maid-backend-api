<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;
use App\Models\LeaveDay;
use App\Models\GroupEmployee;
use App\Models\TimeAttendance;
use Carbon\CarbonPeriod;

class LeaveDayController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $leaveDays = LeaveDay::with([
            'employee' => function ($q) {
                $q->select('id', 'first_name', 'last_name')
                  ->without('media');
            },
            'leavetype:id,name',
            'media',
        ])->get([
            'id', 'start_date', 'end_date', 'total', 'note',
            'leave_type_id', 'employee_id', 'status',
        ]);

        $leaveDays->each(function ($item) {
            $item->employee?->makeHidden('avatar_url');

            // Append document URLs from leave_documents collection
            $item->document_urls = $item->getMedia('leave_documents')->map(fn ($m) => [
                'id'   => $m->id,
                'url'  => $m->getUrl(),
                'name' => $m->file_name,
            ])->values();
            $item->makeHidden('media');
        });

        return response()->json($leaveDays);
    }

    /**
     * Get a single leaveDay.
     */
    public function show(LeaveDay $leaveDay): JsonResponse
    {
        $leaveDay->document_urls = $leaveDay->getMedia('leave_documents')->map(fn ($m) => [
            'id'   => $m->id,
            'url'  => $m->getUrl(),
            'name' => $m->file_name,
        ])->values();

        return response()->json($leaveDay);
    }

    /**
     * Create or update a leaveDay.
     */
    public function store(Request $request): JsonResponse
    {
        $leaveDay = LeaveDay::findOrNew($request->id);

        $request->validate([
            'start_date'    => ['required', 'date'],
            'end_date'      => ['required', 'date', 'after_or_equal:start_date'],
            'total'         => ['required', 'numeric', 'min:0'],
            'note'          => ['nullable', 'string'],
            'leave_type_id' => ['required', 'string', 'exists:leave_types,id'],
            'employee_id'   => ['required', 'string', 'exists:employees,id'],
            'status'        => ['required', 'string', Rule::in(['approved', 'not_approved'])],

            // ── Documents (array of base64 files) ──
            'documents'                => ['nullable', 'array'],
            'documents.*.data'         => ['required_with:documents', 'string'],
            'documents.*.file_name'    => ['required_with:documents', 'string', 'max:255'],

            // ── Document deletions ──
            'delete_document_ids'      => ['nullable', 'array'],
            'delete_document_ids.*'    => ['integer'],
        ]);

        $leaveDay->start_date    = $request->start_date;
        $leaveDay->end_date      = $request->end_date;
        $leaveDay->total         = $request->total;
        $leaveDay->note          = $request->note;
        $leaveDay->leave_type_id = $request->leave_type_id;
        $leaveDay->employee_id   = $request->employee_id;
        $leaveDay->status        = $request->status;

        if ($leaveDay->save()) {
            // Upload documents if provided (base64 array)
            if (!empty($request->input('documents'))) {
                $this->uploadMedia($leaveDay, 'documents', $request, [
                    'mediaCollectionName' => 'leave_documents',
                ]);
            }

            // Delete specific documents by media ID
            if (!empty($request->input('delete_document_ids'))) {
                $this->deleteMedia($leaveDay, $request->input('delete_document_ids'));
            }

            // Auto-sync attendance records
            $this->syncAttendance($leaveDay);

            // Append document_urls to response
            $leaveDay->document_urls = $leaveDay->getMedia('leave_documents')->map(fn ($m) => [
                'id'   => $m->id,
                'url'  => $m->getUrl(),
                'name' => $m->file_name,
            ])->values();

            return response()->json($leaveDay, $leaveDay->wasRecentlyCreated ? 201 : 200);
        }

        return response()->json(['message' => 'บันทึกข้อมูลไม่สำเร็จ'], 500);
    }

    /**
     * Delete a leaveDay.
     */
    public function destroy(LeaveDay $leaveDay): JsonResponse
    {
        // ลบ attendance ที่สร้างจากใบลานี้
        TimeAttendance::where('leave_day_id', $leaveDay->id)->delete();

        // ลบเอกสารแนบทั้งหมด
        $leaveDay->clearMediaCollection('leave_documents');

        $leaveDay->delete();

        return response()->json(['message' => 'LeaveDay deleted.']);
    }

    /**
     * Sync attendance records based on leave status.
     *
     * approved    → สร้าง time_attendances (status=leave) ทุกวันในช่วง
     * not_approved → ลบ time_attendances ที่สร้างจากใบลานี้
     */
    private function syncAttendance(LeaveDay $leaveDay): void
    {
        // ลบ attendance เก่าที่สร้างจากใบลานี้ (กรณีแก้ไขช่วงวันลา)
        TimeAttendance::where('leave_day_id', $leaveDay->id)->delete();

        // ไม่อนุมัติ → จบ (ลบไปแล้ว)
        if ($leaveDay->status !== 'approved') {
            return;
        }

        // หา group_employees ของพนักงานคนนี้
        $groupEmployees = GroupEmployee::where('employee_id', $leaveDay->employee_id)
            ->get(['id', 'work_assignment_id', 'employee_id']);

        if ($groupEmployees->isEmpty()) {
            return;
        }

        // สร้าง attendance ทุกวัน × ทุก group_employee
        $period = CarbonPeriod::create($leaveDay->start_date, $leaveDay->end_date);

        foreach ($period as $date) {
            foreach ($groupEmployees as $ge) {
                TimeAttendance::updateOrCreate(
                    [
                        'date'        => $date->toDateString(),
                        'employee_id' => $ge->employee_id,
                    ],
                    [
                        'type'               => 'permanent',
                        'status'             => 'leave',
                        'note'               => $leaveDay->note,
                        'work_assignment_id' => $ge->work_assignment_id,
                        'leave_day_id'       => $leaveDay->id,
                    ]
                );
            }
        }
    }
}
