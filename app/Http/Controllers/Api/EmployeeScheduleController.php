<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class EmployeeScheduleController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $query = \App\Models\Employee::query()
            ->with(['schedules' => function ($q) use ($request) {
                $q->whereBetween('date', [$request->start_date, $request->end_date])
                  ->with('shift');
            }, 'position']);

        // Apply filters
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%"); // if employee has code
            });
        }

        if ($request->has('position_id')) {
            $query->where('position_id', $request->position_id);
        }
        
        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        $employees = $query->orderBy('first_name')->get();

        // Format for frontend matrix
        // Frontend needs an array of employees, each with a mapping of date => schedule
        $matrix = $employees->map(function ($employee) {
            $schedulesByDate = [];
            foreach ($employee->schedules as $schedule) {
                $schedulesByDate[$schedule->date->format('Y-m-d')] = [
                    'id' => $schedule->id,
                    'shift_id' => $schedule->shift_id,
                    'shift_code' => $schedule->shift ? $schedule->shift->code : null,
                    'is_weekly_off' => $schedule->is_weekly_off,
                    'is_holiday' => $schedule->is_holiday,
                    'status' => $schedule->status,
                ];
            }

            return [
                'employee_id' => $employee->id,
                'code' => $employee->code ?? $employee->id,
                'first_name' => $employee->first_name,
                'last_name' => $employee->last_name,
                'position' => $employee->position ? $employee->position->name : null,
                'schedules' => $schedulesByDate,
            ];
        });

        return response()->json($matrix);
    }

    public function bulkUpdate(Request $request)
    {
        $request->validate([
            'updates' => 'required|array',
            'updates.*.employee_id' => 'required|exists:employees,id',
            'updates.*.date' => 'required|date',
            'updates.*.shift_id' => 'nullable|exists:shifts,id',
            'updates.*.is_weekly_off' => 'boolean',
            'updates.*.is_holiday' => 'boolean',
            'updates.*.status' => 'nullable|string',
        ]);

        \DB::transaction(function () use ($request) {
            foreach ($request->updates as $update) {
                \App\Models\EmployeeSchedule::updateOrCreate(
                    [
                        'employee_id' => $update['employee_id'],
                        'date' => $update['date'],
                    ],
                    [
                        'shift_id' => $update['shift_id'] ?? null,
                        'is_weekly_off' => $update['is_weekly_off'] ?? false,
                        'is_holiday' => $update['is_holiday'] ?? false,
                        'status' => $update['status'] ?? null,
                    ]
                );
            }
        });

        return response()->json(['message' => 'Schedules updated successfully.']);
    }
}
