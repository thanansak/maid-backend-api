<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\WorkAssignment;

class WorkAssignmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $workAssignments = WorkAssignment::with([
            'property' => function ($q) {
                $q->select('id', 'project_name', 'customer_id')
                  ->with('customer:id,first_name,last_name');
            },
        ])->get(['id', 'supervisor_wage', 'employee_wage', 'headcount', 'property_id']);

        // Append logo_url to each property
        $workAssignments->each(function ($wa) {
            if ($wa->property) {
                $wa->property->logo_url = $wa->property->getFirstMediaUrl('logo_property', 'preview') ?: null;
                $wa->property->makeHidden('media');
            }
        });

        return response()->json($workAssignments);
    }

    /**
     * Get a single workAssignment.
     */
    public function show(WorkAssignment $workAssignment): JsonResponse
    {
        return response()->json($workAssignment);
    }

    /**
     * Create or update a workAssignment.
     */
    public function store(Request $request): JsonResponse
    {
        $workAssigment = WorkAssignment::findOrNew($request->id);

        $request->validate([
            'supervisor_wage' => ['nullable', 'numeric'],
            'employee_wage'   => ['nullable', 'numeric'],
            'headcount'       => ['nullable', 'integer'],
            'property_id'     => ['required', 'string'],
        ]);

        $workAssigment->supervisor_wage = $request->supervisor_wage;
        $workAssigment->employee_wage   = $request->employee_wage;
        $workAssigment->headcount       = $request->headcount;
        $workAssigment->property_id     = $request->property_id;

        if ($workAssigment->save()) {
            return response()->json($workAssigment, $workAssigment->wasRecentlyCreated ? 201 : 200);
        }

        return response()->json(['message' => 'บันทึกข้อมูลไม่สำเร็จ'], 500);
    }

    /**
     * Delete a workAssignment.
     */
    public function destroy(WorkAssignment $workAssignment): JsonResponse
    {
        $workAssignment->delete();

        return response()->json(['message' => 'WorkAssignment deleted.']);
    }

    public function publish(WorkAssignment $workAssignment): JsonResponse
    {
        $workAssignment->update(['publish' => !$workAssignment->publish]);

        return response()->json($workAssignment);
    }

    /**
     * Reorder workAssignments.
     */
    public function sort(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'orderedIds'   => ['required', 'array'],
            'orderedIds.*' => ['required', 'string'],
        ]);

        foreach ($validated['orderedIds'] as $index => $id) {
            WorkAssignment::where('id', $id)->update(['sort' => $index]);
        }

        return response()->json(['message' => 'Reordered successfully.']);
    }
}
