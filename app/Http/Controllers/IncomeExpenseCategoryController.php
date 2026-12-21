<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\IncomeExpenseCategory;


class IncomeExpenseCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $incomeExpenseCategories = IncomeExpenseCategory::get([
            'id', 'title', 'type', 'sort', 'publish'
        ]);

        return response()->json($incomeExpenseCategories);
    }

    /**
     * Get a single incomeExpenseCategory.
     */
    public function show(IncomeExpenseCategory $incomeExpenseCategory): JsonResponse
    {
        return response()->json($incomeExpenseCategory);
    }

    /**
     * Create or update an incomeExpenseCategory.
     */
    public function store(Request $request): JsonResponse
    {
        $incomeExpenseCategory = IncomeExpenseCategory::findOrNew($request->id);

        $request->validate([
            'title'   => ['required', 'string', 'max:255'],
            'type'   => ['required', 'string', 'max:255'],
        ]);

        $incomeExpenseCategory->title   = $request->title;
        $incomeExpenseCategory->type   = $request->type;

        if ($incomeExpenseCategory->save()) {
            return response()->json($incomeExpenseCategory, $incomeExpenseCategory->wasRecentlyCreated ? 201 : 200);
        }

        return response()->json(['message' => 'บันทึกข้อมูลไม่สำเร็จ'], 500);
    }

    /**
     * Delete an incomeExpenseCategory.
     */
    public function destroy(IncomeExpenseCategory $incomeExpenseCategory): JsonResponse
    {
        $incomeExpenseCategory->delete();

        return response()->json(['message' => 'IncomeExpenseCategory deleted.']);
    }

    /**
     * Toggle publish status.
     */
    public function publish(IncomeExpenseCategory $incomeExpenseCategory): JsonResponse
    {
        $incomeExpenseCategory->update(['publish' => !$incomeExpenseCategory->publish]);

        return response()->json($incomeExpenseCategory);
    }

    /**
     * Reorder incomeExpenseCategories.
     */
    public function sort(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'orderedIds'   => ['required', 'array'],
            'orderedIds.*' => ['required', 'string'],
        ]);

        foreach ($validated['orderedIds'] as $index => $id) {
            IncomeExpenseCategory::where('id', $id)->update(['sort' => $index]);
        }

        return response()->json(['message' => 'Reordered successfully.']);
    }
}
