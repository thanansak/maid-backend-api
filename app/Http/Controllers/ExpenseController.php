<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;
use App\Models\Expense;
use App\Enums\VatTypeEnum;
use App\Enums\WithholdingTaxPercentageEnum;

class ExpenseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $expenses = Expense::with([
            'category:id,title',
            'customer:id,first_name,last_name',
        ])->get([
            'id',
            'title',
            'amount',
            'date',
            'note',
            'vat_type',
            'vat_amount',
            'withholding_tax_type',
            'withholding_tax_amount',
            'net_total',
            'income_expenses_category_id',
            'customer_id',
        ]);

        return response()->json($expenses);
    }

    /**
     * Get a single expense.
     */
    public function show(Expense $expense): JsonResponse
    {
        return response()->json($expense);
    }

    /**
     * Create or update an expense.
     */
    public function store(Request $request): JsonResponse
    {
        $expense = Expense::findOrNew($request->id);

        $request->validate([
            'title'                       => ['required', 'string', 'max:50'],
            'amount'                      => ['required', 'numeric'],
            'date'                        => ['required', 'date'],
            'note'                        => ['nullable', 'string'],
            'vat_type'                    => ['nullable', Rule::in(VatTypeEnum::values())],
            'vat_amount'                  => ['nullable', 'numeric'],
            'withholding_tax_type'        => ['nullable', Rule::in(WithholdingTaxPercentageEnum::values())],
            'withholding_tax_amount'      => ['nullable', 'numeric'],
            'net_total'                   => ['nullable', 'numeric'],
            'income_expenses_category_id' => ['required', 'string'],
            'customer_id'                 => ['nullable', 'string'],
        ]);

        $expense->title                       = $request->title;
        $expense->amount                      = $request->amount;
        $expense->date                        = $request->date;
        $expense->note                        = $request->note;
        $expense->vat_type                    = $request->vat_type;
        $expense->vat_amount                  = $request->vat_amount;
        $expense->withholding_tax_type        = $request->withholding_tax_type;
        $expense->withholding_tax_amount      = $request->withholding_tax_amount;
        $expense->net_total                   = $request->net_total;
        $expense->income_expenses_category_id = $request->income_expenses_category_id;
        $expense->customer_id                 = $request->customer_id;

        if ($expense->save()) {
            return response()->json($expense, $expense->wasRecentlyCreated ? 201 : 200);
        }

        return response()->json(['message' => 'บันทึกข้อมูลไม่สำเร็จ'], 500);
    }

    /**
     * Delete an expense.
     */
    public function destroy(Expense $expense): JsonResponse
    {
        $expense->delete();

        return response()->json(['message' => 'Expense deleted.']);
    }
}
