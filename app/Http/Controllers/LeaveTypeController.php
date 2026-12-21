<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\LeaveType;

class LeaveTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $leaveTypes = LeaveType::get([
            'id', 'title', 'total_days', 'amount_per_day',
            'sort', 'publish',
        ]);

        return response()->json($leaveTypes);
    }

    /**
     * Get a single leaveType.
     */
    public function show(LeaveType $leaveType): JsonResponse
    {
        return response()->json($leaveType);
    }

    /**
     * Create or update a leaveType.
     */
    public function store(Request $request): JsonResponse
    {
        $leaveType = LeaveType::findOrNew($request->id);

        $request->validate([
            'title'          => ['required', 'string', 'max:60'],
            'total_days'     => ['required', 'integer'],
            'amount_per_day' => ['required', 'numeric'],
        ]);

        $leaveType->title          = $request->title;
        $leaveType->total_days     = $request->total_days;
        $leaveType->amount_per_day = $request->amount_per_day;

        if ($leaveType->save()) {
            return response()->json($leaveType, $leaveType->wasRecentlyCreated ? 201 : 200);
        }

        return response()->json(['message' => 'บันทึกข้อมูลไม่สำเร็จ'], 500);
    }

    /**
     * Delete a leaveType.
     */
    public function destroy(LeaveType $leaveType): JsonResponse
    {
        $leaveType->delete();

        return response()->json(['message' => 'LeaveType deleted.']);
    }

    /**
     * Toggle publish status.
     */
    public function publish(LeaveType $leaveType): JsonResponse
    {
        $leaveType->update(['publish' => !$leaveType->publish]);

        return response()->json($leaveType);
    }

    /**
     * Reorder leaveTypes.
     */
    public function sort(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'orderedIds'   => ['required', 'array'],
            'orderedIds.*' => ['required', 'string'],
        ]);

        foreach ($validated['orderedIds'] as $index => $id) {
            LeaveType::where('id', $id)->update(['sort' => $index]);
        }

        return response()->json(['message' => 'Reordered successfully.']);
    }
}
