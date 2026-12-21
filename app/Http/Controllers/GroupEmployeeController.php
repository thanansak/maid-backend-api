<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\GroupEmployee;
use App\Models\GroupEmployeeTransferHistory;
use App\Models\LeaveDay;
use App\Models\TimeAttendance;
use Carbon\CarbonPeriod;

class GroupEmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $groupEmployees = GroupEmployee::with([
            'workAssignment' => function ($q) {
                $q->select('id', 'property_id')
                  ->with(['property' => function ($pq) {
                      $pq->select('id', 'project_name');
                  }]);
            },
            'employee' => function ($q) {
                $q->select('id', 'first_name', 'last_name')
                  ->without('media');
            },
        ])->get(['id', 'work_assignment_id', 'employee_id']);

        // ซ่อน avatar_url + append logo_url
        $groupEmployees->each(function ($item) {
            $item->employee?->makeHidden('avatar_url');
            if ($item->workAssignment?->property) {
                $prop = $item->workAssignment->property;
                $prop->logo_url = $prop->getFirstMediaUrl('logo_property', 'preview') ?: null;
            }
        });

        return response()->json($groupEmployees);
    }

    /**
     * Get a single groupEmployee.
     */
    public function show(GroupEmployee $groupEmployee): JsonResponse
    {
        return response()->json($groupEmployee);
    }

    /**
     * Create or update groupEmployee(s).
     *
     * Create mode: accepts employee_ids[] → creates multiple records at once.
     * Edit mode:   accepts employee_id    → updates a single existing record.
     */
    public function store(Request $request): JsonResponse
    {
        // ── Batch create (new) ──────────────────────────────────
        if ($request->has('employee_ids')) {
            $request->validate([
                'work_assignment_id' => ['required', 'string'],
                'employee_ids'       => ['required', 'array', 'min:1'],
                'employee_ids.*'     => ['required', 'string'],
            ]);

            $created = [];
            foreach ($request->employee_ids as $employeeId) {
                $record = GroupEmployee::firstOrCreate([
                    'work_assignment_id' => $request->work_assignment_id,
                    'employee_id'        => $employeeId,
                ]);

                // บันทึกประวัติเฉพาะเมื่อสร้างใหม่จริง
                if ($record->wasRecentlyCreated) {
                    GroupEmployeeTransferHistory::create([
                        'employee_id'            => $employeeId,
                        'from_work_assignment_id' => null,
                        'to_work_assignment_id'   => $request->work_assignment_id,
                        'action'                 => 'assigned',
                        'performed_by'           => auth()->id(),
                    ]);
                }

                $created[] = $record;
            }

            // Backfill: สร้าง attendance สำหรับใบลาที่ approved แล้ว
            $this->backfillApprovedLeaves($request->employee_ids, $request->work_assignment_id);

            return response()->json($created, 201);
        }

        // ── Single update (edit) ────────────────────────────────
        $groupEmployee = GroupEmployee::findOrNew($request->id);

        $request->validate([
            'work_assignment_id' => ['required', 'string'],
            'employee_id'        => ['required', 'string'],
        ]);

        $groupEmployee->work_assignment_id = $request->work_assignment_id;
        $groupEmployee->employee_id        = $request->employee_id;

        if ($groupEmployee->save()) {
            return response()->json($groupEmployee, $groupEmployee->wasRecentlyCreated ? 201 : 200);
        }

        return response()->json(['message' => 'บันทึกข้อมูลไม่สำเร็จ'], 500);
    }

    /**
     * Delete a groupEmployee.
     */
    public function destroy(GroupEmployee $groupEmployee): JsonResponse
    {
        // บันทึกประวัติก่อนลบ
        GroupEmployeeTransferHistory::create([
            'employee_id'            => $groupEmployee->employee_id,
            'from_work_assignment_id' => $groupEmployee->work_assignment_id,
            'to_work_assignment_id'   => null,
            'action'                 => 'removed',
            'performed_by'           => auth()->id(),
        ]);

        $groupEmployee->delete();

        return response()->json(['message' => 'GroupEmployee deleted.']);
    }

    /**
     * Get transfer history (recent 20).
     */
    public function transferHistories(Request $request): JsonResponse
    {
        $histories = GroupEmployeeTransferHistory::with([
            'employee' => fn($q) => $q->select('id', 'first_name', 'last_name')->without('media'),
            'fromWorkAssignment' => fn($q) => $q->select('id', 'property_id')
                ->with(['property' => fn($pq) => $pq->select('id', 'project_name')]),
            'toWorkAssignment' => fn($q) => $q->select('id', 'property_id')
                ->with(['property' => fn($pq) => $pq->select('id', 'project_name')]),
            'performedByUser' => fn($q) => $q->select('id', 'name'),
        ])
            ->orderByDesc('created_at')
            ->limit($request->query('limit', 20))
            ->get();

        return response()->json($histories);
    }

    /**
     * Backfill attendance records for approved leaves.
     *
     * เมื่อเพิ่มพนักงานเข้าสถานที่ หากมีใบลาที่ approved แล้ว
     * แต่ยังไม่มี time_attendance (เพราะตอนสร้างใบลา ยังไม่สังกัดสถานที่)
     * → สร้าง attendance (status=leave) ย้อนหลังให้
     */
    private function backfillApprovedLeaves(array $employeeIds, string $workAssignmentId): void
    {
        $approvedLeaves = LeaveDay::whereIn('employee_id', $employeeIds)
            ->where('status', 'approved')
            ->get();

        if ($approvedLeaves->isEmpty()) {
            return;
        }

        foreach ($approvedLeaves as $leave) {
            $period = CarbonPeriod::create($leave->start_date, $leave->end_date);

            foreach ($period as $date) {
                TimeAttendance::updateOrCreate(
                    [
                        'date'        => $date->toDateString(),
                        'employee_id' => $leave->employee_id,
                    ],
                    [
                        'type'               => 'permanent',
                        'status'             => 'leave',
                        'note'               => $leave->note,
                        'work_assignment_id' => $workAssignmentId,
                        'leave_day_id'       => $leave->id,
                    ]
                );
            }
        }
    }
}

