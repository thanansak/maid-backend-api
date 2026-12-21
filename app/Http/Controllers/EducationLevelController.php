<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\EducationLevel;


class EducationLevelController extends Controller
{
    /**
     * List all education levels.
     */
    public function index(): JsonResponse
    {
        $educationLevels = EducationLevel::orderBy('sort')
            ->get(['id', 'title', 'sort', 'publish']);

        return response()->json($educationLevels);
    }

    /**
     * Create or update a education level.
     */
    public function store(Request $request): JsonResponse
    {
        $educationLevel = EducationLevel::findOrNew($request->id);

        $request->validate([
            'title' => ['required', 'string', 'max:50', 'unique:education_levels,title,' . $educationLevel->id],
        ]);

        $educationLevel->title = $request->title;

        if ($educationLevel->save()) {
            return response()->json($educationLevel, $educationLevel->wasRecentlyCreated ? 201 : 200);
        }

        return response()->json(['message' => 'บันทึกข้อมูลไม่สำเร็จ'], 500);
    }

    /**
     * Delete a education level.
     */
    public function destroy(EducationLevel $educationLevel): JsonResponse
    {
        $educationLevel->delete();

        return response()->json(['message' => 'Education level deleted.']);
    }

    /**
     * Toggle publish status.
     */
    public function publish(EducationLevel $educationLevel): JsonResponse
    {
        $educationLevel->update(['publish' => !$educationLevel->publish]);

        return response()->json($educationLevel);
    }

    /**
     * Reorder education levels.
     */
    public function sort(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'orderedIds'   => ['required', 'array'],
            'orderedIds.*' => ['required', 'string'],
        ]);

        foreach ($validated['orderedIds'] as $index => $id) {
            EducationLevel::where('id', $id)->update(['sort' => $index]);
        }

        return response()->json(['message' => 'Reordered successfully.']);
    }
}
