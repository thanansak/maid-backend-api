<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;
use App\Enums\TimeAttedanceTypeEnum;
use App\Enums\TimeAttedanceStatusTypeEnum;
use App\Models\TimeAttendance;
use App\Models\GroupEmployee;
use App\Models\PublicHoliday;

class TimeAttendanceController extends Controller
{
    /**
     * Daily attendance view: returns all group_employees merged with
     * their attendance record for the given date.
     *
     * GET /api/time-attendances/daily?date=2026-03-17
     */
    public function daily(Request $request): JsonResponse
    {
        $date = $request->query('date', now()->toDateString());

        // 0) เช็ควันหยุดนักขัตฤกษ์
        $publicHoliday = PublicHoliday::where('start_date', '<=', $date)
            ->where('end_date', '>=', $date)
            ->first(['id', 'title', 'start_date', 'end_date', 'amount_per_day']);

        // 1) ดึง group_employees ทั้งหมด พร้อม employee + workAssignment.property
        $groupEmployees = GroupEmployee::with([
            'workAssignment' => function ($q) {
                $q->select('id', 'property_id')
                    ->with('property:id,project_name');
            },
            'employee' => function ($q) {
                $q->select('id', 'first_name', 'last_name')
                    ->without('media');
            },
        ])->get(['id', 'work_assignment_id', 'employee_id']);

        // 2) ดึง attendance records ของวันนั้น พร้อม replacementEmployee
        $attendances = TimeAttendance::with([
            'replacementEmployee' => function ($q) {
                $q->select('id', 'first_name', 'last_name')
                    ->without('media');
            },
        ])
            ->where('date', $date)
            ->get(['id', 'date', 'type', 'status', 'note', 'work_assignment_id', 'employee_id', 'replacement_employee_id', 'leave_day_id'])
            ->keyBy('employee_id');

        // 3) Merge: แต่ละ group_employee + attendance record (ถ้ามี)
        $rows = $groupEmployees->map(function ($ge) use ($attendances, $date) {
            $att = $attendances->get($ge->employee_id);

            $employee = $ge->employee;
            $employee?->makeHidden('avatar_url');

            $replacementEmployee = $att?->replacementEmployee;
            $replacementEmployee?->makeHidden('avatar_url');

            return [
                'group_employee_id'        => $ge->id,
                'employee_id'              => $ge->employee_id,
                'employee'                 => $employee,
                'work_assignment_id'       => $ge->work_assignment_id,
                'work_assignment'          => $ge->workAssignment,
                'date'                     => $date,
                // attendance data (null = ยังไม่ได้เช็ค)
                'attendance_id'            => $att?->id,
                'type'                     => $att?->type ?? 'permanent',
                'status'                   => $att?->status,
                'note'                     => $att?->note,
                'replacement_employee_id'  => $att?->replacement_employee_id,
                'replacement_employee'     => $replacementEmployee,
                'leave_day_id'             => $att?->leave_day_id,
            ];
        });

        return response()->json([
            'rows'           => $rows->values(),
            'public_holiday' => $publicHoliday,
        ]);
    }

    /**
     * Display a listing of the resource (legacy).
     */
    public function index(): JsonResponse
    {
        $timeAttendances = TimeAttendance::with([
            'workAssignment' => function ($q) {
                $q->select('id', 'property_id')
                    ->with('property:id,project_name');
            },
            'employee' => function ($q) {
                $q->select('id', 'first_name', 'last_name')
                    ->without('media');
            },
        ])->get([
            'id',
            'date',
            'type',
            'status',
            'note',
            'work_assignment_id',
            'employee_id',
            'replacement_employee_id',
        ]);

        $timeAttendances->each(function ($item) {
            $item->employee?->makeHidden('avatar_url');
        });

        return response()->json($timeAttendances);
    }

    /**
     * Upsert attendance: date + employee_id = unique key.
     * ถ้ามี record อยู่แล้ว → update, ไม่มี → create.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'date'                     => ['required', 'date'],
            'type'                     => ['required', 'string', Rule::in(TimeAttedanceTypeEnum::getTypes())],
            'status'                   => ['required', 'string', Rule::in(TimeAttedanceStatusTypeEnum::getTypes())],
            'note'                     => ['nullable', 'string'],
            'work_assignment_id'       => ['nullable', 'string'],
            'employee_id'              => ['required', 'string'],
            'replacement_employee_id'  => ['nullable', 'string', 'exists:employees,id'],
        ]);

        // Upsert by date + employee_id
        $timeAttendance = TimeAttendance::firstOrNew([
            'date'        => $request->date,
            'employee_id' => $request->employee_id,
        ]);

        $timeAttendance->type                     = $request->type;
        $timeAttendance->status                   = $request->status;
        $timeAttendance->note                     = $request->note;
        $timeAttendance->work_assignment_id       = $request->work_assignment_id;
        $timeAttendance->employee_id              = $request->employee_id;
        $timeAttendance->date                     = $request->date;

        // ถ้า status = present → เคลียร์คนทดแทน
        if ($request->status === 'present') {
            $timeAttendance->replacement_employee_id = null;
        } else {
            $timeAttendance->replacement_employee_id = $request->replacement_employee_id;
        }

        if ($timeAttendance->save()) {
            // Reload replacement employee relation
            $timeAttendance->load(['replacementEmployee' => function ($q) {
                $q->select('id', 'first_name', 'last_name')->without('media');
            }]);

            return response()->json($timeAttendance, $timeAttendance->wasRecentlyCreated ? 201 : 200);
        }

        return response()->json(['message' => 'บันทึกข้อมูลไม่สำเร็จ'], 500);
    }

    /**
     * Attendance history: paginated records filtered by date range,
     * employee, work_assignment, and status.
     *
     * GET /api/time-attendances/history?start_date=&end_date=&employee_id=&work_assignment_id=&status=&page=
     */
    public function history(Request $request): JsonResponse
    {
        $startDate = $request->query('start_date', now()->startOfMonth()->toDateString());
        $endDate   = $request->query('end_date', now()->toDateString());

        $query = TimeAttendance::with([
            'employee' => function ($q) {
                $q->select('id', 'first_name', 'last_name')
                    ->without('media');
            },
            'workAssignment' => function ($q) {
                $q->select('id', 'property_id')
                    ->with('property:id,project_name');
            },
            'replacementEmployee' => function ($q) {
                $q->select('id', 'first_name', 'last_name')
                    ->without('media');
            },
        ])
            ->whereBetween('date', [$startDate, $endDate]);

        // Optional filters
        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->query('employee_id'));
        }

        if ($request->filled('work_assignment_id')) {
            $query->where('work_assignment_id', $request->query('work_assignment_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        // Order: latest date first, then employee name via subquery
        $query->orderByDesc('date')
            ->orderBy(
                \App\Models\Employee::select('first_name')
                    ->whereColumn('employees.id', 'time_attendances.employee_id')
                    ->limit(1)
            );

        $paginated = $query->paginate(30);

        // Hide avatar_url from nested relations
        $paginated->getCollection()->each(function ($item) {
            $item->employee?->makeHidden('avatar_url');
            $item->replacementEmployee?->makeHidden('avatar_url');
        });

        return response()->json($paginated);
    }

    /**
     * Bulk update status for multiple employees at once.
     * Skips rows that are linked to a leave day (leave_day_id != null).
     *
     * POST /api/time-attendances/bulk-status
     */
    public function bulkUpdateStatus(Request $request): JsonResponse
    {
        $request->validate([
            'date'         => ['required', 'date'],
            'status'       => ['required', 'string', Rule::in(TimeAttedanceStatusTypeEnum::getTypes())],
            'employee_ids' => ['required', 'array', 'min:1'],
            'employee_ids.*' => ['required', 'string'],
        ]);

        $date        = $request->date;
        $status      = $request->status;
        $employeeIds = $request->employee_ids;

        // ดึง employee_ids ที่มี leave record ในวันนั้น → ข้ามไม่ update
        $leaveLinkedIds = TimeAttendance::where('date', $date)
            ->whereIn('employee_id', $employeeIds)
            ->whereNotNull('leave_day_id')
            ->pluck('employee_id')
            ->toArray();

        $eligibleIds = array_diff($employeeIds, $leaveLinkedIds);

        if (empty($eligibleIds)) {
            return response()->json([
                'updated' => 0,
                'skipped' => count($leaveLinkedIds),
            ]);
        }

        // ดึง work_assignment_id จาก group_employees สำหรับ eligible employees
        $groupEmployees = GroupEmployee::whereIn('employee_id', $eligibleIds)
            ->get(['employee_id', 'work_assignment_id'])
            ->keyBy('employee_id');

        $updated = 0;

        foreach ($eligibleIds as $employeeId) {
            $ge = $groupEmployees->get($employeeId);

            TimeAttendance::updateOrCreate(
                ['date' => $date, 'employee_id' => $employeeId],
                [
                    'type'                     => 'permanent',
                    'status'                   => $status,
                    'work_assignment_id'       => $ge?->work_assignment_id,
                    'replacement_employee_id'  => $status === 'present' ? null : null,
                ],
            );

            $updated++;
        }

        return response()->json([
            'updated' => $updated,
            'skipped' => count($leaveLinkedIds),
        ]);
    }

    /**
     * Delete a timeAttendance.
     */
    public function destroy(TimeAttendance $timeAttendance): JsonResponse
    {
        $timeAttendance->delete();

        return response()->json(['message' => 'TimeAttendance deleted.']);
    }
}
