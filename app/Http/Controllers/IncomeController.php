<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;
use App\Models\Income;
use App\Enums\VatTypeEnum;
use App\Enums\WithholdingTaxPercentageEnum;

class IncomeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $incomes = Income::with([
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

        return response()->json($incomes);
    }

    /**
     * Get a single income.
     */
    public function show(Income $income): JsonResponse
    {
        return response()->json($income);
    }

    /**
     * Create or update an income.
     */
    public function store(Request $request): JsonResponse
    {
        $income = Income::findOrNew($request->id);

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

        $income->title                       = $request->title;
        $income->amount                      = $request->amount;
        $income->date                        = $request->date;
        $income->note                        = $request->note;
        $income->vat_type                    = $request->vat_type;
        $income->vat_amount                  = $request->vat_amount;
        $income->withholding_tax_type        = $request->withholding_tax_type;
        $income->withholding_tax_amount      = $request->withholding_tax_amount;
        $income->net_total                   = $request->net_total;
        $income->income_expenses_category_id = $request->income_expenses_category_id;
        $income->customer_id                 = $request->customer_id;

        if ($income->save()) {
            return response()->json($income, $income->wasRecentlyCreated ? 201 : 200);
        }

        return response()->json(['message' => 'บันทึกข้อมูลไม่สำเร็จ'], 500);
    }

    /**
     * Delete an income.
     */
    public function destroy(Income $income): JsonResponse
    {
        $income->delete();

        return response()->json(['message' => 'Income deleted.']);
    }
}
