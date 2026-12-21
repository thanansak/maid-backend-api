<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\Gender;

class GenderController extends Controller
{
    /**
     * List all genders.
     */
    public function index(): JsonResponse
    {
        $genders = Gender::orderBy('sort')
            ->get(['id', 'title', 'sort', 'publish']);

        return response()->json($genders);
    }

    /**
     * Create or update a gender.
     */
    public function store(Request $request): JsonResponse
    {
        $gender = Gender::findOrNew($request->id);

        $request->validate([
            'title' => ['required', 'string', 'max:50', 'unique:genders,title,' . $gender->id],
        ]);

        $gender->title = $request->title;

        if ($gender->save()) {
            return response()->json($gender, $gender->wasRecentlyCreated ? 201 : 200);
        }

        return response()->json(['message' => 'บันทึกข้อมูลไม่สำเร็จ'], 500);
    }

    /**
     * Delete a gender.
     */
    public function destroy(Gender $gender): JsonResponse
    {
        $gender->delete();

        return response()->json(['message' => 'Gender deleted.']);
    }

    /**
     * Toggle publish status.
     */
    public function publish(Gender $gender): JsonResponse
    {
        $gender->update(['publish' => !$gender->publish]);

        return response()->json($gender);
    }

    /**
     * Reorder genders.
     */
    public function sort(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'orderedIds'   => ['required', 'array'],
            'orderedIds.*' => ['required', 'string'],
        ]);

        foreach ($validated['orderedIds'] as $index => $id) {
            Gender::where('id', $id)->update(['sort' => $index]);
        }

        return response()->json(['message' => 'Reordered successfully.']);
    }
}
