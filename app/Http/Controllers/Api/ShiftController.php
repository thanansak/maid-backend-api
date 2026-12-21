<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Shift;
use Illuminate\Http\Request;

class ShiftController extends Controller
{
    public function index(Request $request)
    {
        $query = Shift::query();

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%");
            });
        }

        if ($request->has('is_active')) {
            $query->where('is_active', filter_var($request->is_active, FILTER_VALIDATE_BOOLEAN));
        }

        return response()->json($query->orderBy('created_at', 'desc')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:shifts,code',
            'name' => 'required|string',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i',
            'has_break' => 'boolean',
            'break_start' => 'nullable|date_format:H:i',
            'break_end' => 'nullable|date_format:H:i',
            'work_hours' => 'numeric',
            'grace_period_late' => 'integer',
            'work_days' => 'array',
            'is_active' => 'boolean',
            'half_day_leave_type' => 'in:SHOW_BREAK_TIME,DEDUCT_ACTUAL,ALWAYS_HALF_DAY',
            'full_shift_leave_deduct' => 'in:ONE_DAY,HALF_DAY_FOR_HALF_SHIFT',
            'daily_worker_rules' => 'array',
        ]);

        $shift = Shift::create($validated);
        return response()->json($shift, 201);
    }

    public function show(Shift $shift)
    {
        return response()->json($shift);
    }

    public function update(Request $request, Shift $shift)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:shifts,code,' . $shift->id,
            'name' => 'required|string',
            'start_time' => 'required|date_format:H:i|date_format:H:i:s', // Accept either based on UI
            'end_time' => 'required',
            'has_break' => 'boolean',
            'break_start' => 'nullable',
            'break_end' => 'nullable',
            'work_hours' => 'numeric',
            'grace_period_late' => 'integer',
            'work_days' => 'array',
            'is_active' => 'boolean',
            'half_day_leave_type' => 'in:SHOW_BREAK_TIME,DEDUCT_ACTUAL,ALWAYS_HALF_DAY',
            'full_shift_leave_deduct' => 'in:ONE_DAY,HALF_DAY_FOR_HALF_SHIFT',
            'daily_worker_rules' => 'array',
        ]);

        // Clean up time formats if they come with seconds from the DB/UI
        foreach (['start_time', 'end_time', 'break_start', 'break_end'] as $field) {
            if (isset($validated[$field]) && strlen($validated[$field]) > 5) {
                $validated[$field] = substr($validated[$field], 0, 5);
            }
        }

        $shift->update($validated);
        return response()->json($shift);
    }

    public function destroy(Shift $shift)
    {
        $shift->delete();
        return response()->json(null, 204);
    }

    public function publish(Request $request, Shift $shift)
    {
        $request->validate(['is_active' => 'required|boolean']);
        $shift->update(['is_active' => $request->is_active]);
        return response()->json($shift);
    }
}
