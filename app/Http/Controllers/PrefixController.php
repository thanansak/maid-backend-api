<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\Prefix;

class PrefixController extends Controller
{
    /**
     * List all prefixes.
     */
    public function index(): JsonResponse
    {
        $prefixes = Prefix::orderBy('sort')
            ->get(['id', 'title', 'sort', 'publish']);

        return response()->json($prefixes);
    }

    /**
     * Create or update a prefix.
     */
    public function store(Request $request): JsonResponse
    {
        $prefix = Prefix::findOrNew($request->id);

        $request->validate([
            'title' => ['required', 'string', 'max:50', 'unique:prefixes,title,' . $prefix->id],
        ]);

        $prefix->title = $request->title;

        if ($prefix->save()) {
            return response()->json($prefix, $prefix->wasRecentlyCreated ? 201 : 200);
        }

        return response()->json(['message' => 'บันทึกข้อมูลไม่สำเร็จ'], 500);
    }

    /**
     * Delete a prefix.
     */
    public function destroy(Prefix $prefix): JsonResponse
    {
        $prefix->delete();

        return response()->json(['message' => 'Prefix deleted.']);
    }

    /**
     * Toggle publish status.
     */
    public function publish(Prefix $prefix): JsonResponse
    {
        $prefix->update(['publish' => !$prefix->publish]);

        return response()->json($prefix);
    }

    /**
     * Reorder prefixes.
     */
    public function sort(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'orderedIds'   => ['required', 'array'],
            'orderedIds.*' => ['required', 'string'],
        ]);

        foreach ($validated['orderedIds'] as $index => $id) {
            Prefix::where('id', $id)->update(['sort' => $index]);
        }

        return response()->json(['message' => 'Reordered successfully.']);
    }
}
