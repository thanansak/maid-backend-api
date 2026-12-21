<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\Position;

class PositionController extends Controller
{
    /**
     * List all positions.
     */
    public function index(): JsonResponse
    {
        $positions = Position::orderBy('sort')
            ->get(['id', 'title', 'sort', 'publish']);

        return response()->json($positions);
    }

    /**
     * Create or update a position.
     */
    public function store(Request $request): JsonResponse
    {
        $position = Position::findOrNew($request->id);

        $request->validate([
            'title' => ['required', 'string', 'max:60', 'unique:positions,title,' . $position->id],
        ]);

        $position->title = $request->title;

        if ($position->save()) {
            return response()->json($position, $position->wasRecentlyCreated ? 201 : 200);
        }

        return response()->json(['message' => 'บันทึกข้อมูลไม่สำเร็จ'], 500);
    }

    /**
     * Delete a position.
     */
    public function destroy(Position $position): JsonResponse
    {
        $position->delete();

        return response()->json(['message' => 'Position deleted.']);
    }

    /**
     * Toggle publish status.
     */
    public function publish(Position $position): JsonResponse
    {
        $position->update(['publish' => !$position->publish]);

        return response()->json($position);
    }

    /**
     * Reorder positions.
     */
    public function sort(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'orderedIds'   => ['required', 'array'],
            'orderedIds.*' => ['required', 'string'],
        ]);

        foreach ($validated['orderedIds'] as $index => $id) {
            Position::where('id', $id)->update(['sort' => $index]);
        }

        return response()->json(['message' => 'Reordered successfully.']);
    }
}
