<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\PublicHoliday;

class PublicHolidayController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $publicHolidays = PublicHoliday::get([
            'id', 'title', 'start_date', 'end_date',
            'year', 'amount_per_day', 'total',
            'sort', 'publish',
        ]);

        return response()->json($publicHolidays);
    }

    /**
     * Get a single publicHoliday.
     */
    public function show(PublicHoliday $publicHoliday): JsonResponse
    {
        return response()->json($publicHoliday);
    }

    /**
     * Create or update a publicHoliday.
     */
    public function store(Request $request): JsonResponse
    {
        $publicHoliday = PublicHoliday::findOrNew($request->id);

        $request->validate([
            'title'          => ['required', 'string', 'max:60'],
            'start_date'     => ['required', 'date'],
            'end_date'       => ['required', 'date'],
            'year'           => ['required', 'string', 'max:4'],
            'amount_per_day' => ['required', 'numeric'],
            'total'          => ['required', 'numeric'],
        ]);

        $publicHoliday->title          = $request->title;
        $publicHoliday->start_date     = $request->start_date;
        $publicHoliday->end_date       = $request->end_date;
        $publicHoliday->year           = $request->year;
        $publicHoliday->amount_per_day = $request->amount_per_day;
        $publicHoliday->total          = $request->total;

        if ($publicHoliday->save()) {
            return response()->json($publicHoliday, $publicHoliday->wasRecentlyCreated ? 201 : 200);
        }

        return response()->json(['message' => 'บันทึกข้อมูลไม่สำเร็จ'], 500);
    }

    /**
     * Delete a publicHoliday.
     */
    public function destroy(PublicHoliday $publicHoliday): JsonResponse
    {
        $publicHoliday->delete();

        return response()->json(['message' => 'PublicHoliday deleted.']);
    }

    /**
     * Toggle publish status.
     */
    public function publish(PublicHoliday $publicHoliday): JsonResponse
    {
        $publicHoliday->update(['publish' => !$publicHoliday->publish]);

        return response()->json($publicHoliday);
    }

    /**
     * Reorder publicHolidays.
     */
    public function sort(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'orderedIds'   => ['required', 'array'],
            'orderedIds.*' => ['required', 'string'],
        ]);

        foreach ($validated['orderedIds'] as $index => $id) {
            PublicHoliday::where('id', $id)->update(['sort' => $index]);
        }

        return response()->json(['message' => 'Reordered successfully.']);
    }
}
