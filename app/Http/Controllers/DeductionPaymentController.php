<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\DeductionPayment;

class DeductionPaymentController extends Controller
{
    /**
     * Display a listing of deduction payments.
     */
    public function index(): JsonResponse
    {
        $deductionPayments = DeductionPayment::with([
            'employee' => function ($q) {
                $q->select('id', 'first_name', 'last_name')
                  ->without('media');
            },
        ])->get([
            'id', 'total_absence_day', 'absence_deduction', 'card_deduction',
            'salary_advance', 'work_guarantee',
            'advance_day_5', 'advance_day_10', 'advance_day_15', 'advance_day_20',
            'emergency_advance',
            'shirt_cost', 'pant_cost', 'shoe_cost', 'total_cloth',
            'sso_deduction', 'withholding_tax', 'total_deduction', 'employee_id',
        ]);

        $deductionPayments->each(fn ($item) => $item->employee?->makeHidden('avatar_url'));

        return response()->json($deductionPayments);
    }

    /**
     * Get a single deduction payment.
     */
    public function show(DeductionPayment $deductionPayment): JsonResponse
    {
        $deductionPayment->load([
            'employee' => fn ($q) => $q->without('media')->select('id', 'first_name', 'last_name'),
        ]);

        $deductionPayment->employee?->makeHidden('avatar_url');

        return response()->json($deductionPayment);
    }

    /**
     * Create or update a deduction payment.
     */
    public function store(Request $request): JsonResponse
    {
        $deductionPayment = DeductionPayment::findOrNew($request->id);

        $request->validate([
            'total_absence_day' => ['required', 'integer', 'min:0'],
            'absence_deduction' => ['required', 'numeric', 'min:0'],
            'card_deduction'    => ['required', 'numeric', 'min:0'],
            'salary_advance'    => ['required', 'numeric', 'min:0'],
            'work_guarantee'    => ['required', 'numeric', 'min:0'],
            'advance_day_5'     => ['required', 'numeric', 'min:0'],
            'advance_day_10'    => ['required', 'numeric', 'min:0'],
            'advance_day_15'    => ['required', 'numeric', 'min:0'],
            'advance_day_20'    => ['required', 'numeric', 'min:0'],
            'emergency_advance' => ['required', 'numeric', 'min:0'],
            'shirt_cost'        => ['required', 'numeric', 'min:0'],
            'pant_cost'         => ['required', 'numeric', 'min:0'],
            'shoe_cost'         => ['required', 'numeric', 'min:0'],
            'total_cloth'       => ['required', 'numeric', 'min:0'],
            'sso_deduction'     => ['required', 'numeric', 'min:0'],
            'withholding_tax'   => ['required', 'numeric', 'min:0'],
            'total_deduction'   => ['required', 'numeric', 'min:0'],
            'employee_id'       => ['required', 'string', 'exists:employees,id'],
        ]);

        $deductionPayment->total_absence_day = $request->total_absence_day;
        $deductionPayment->absence_deduction = $request->absence_deduction;
        $deductionPayment->card_deduction    = $request->card_deduction;
        $deductionPayment->salary_advance    = $request->salary_advance;
        $deductionPayment->work_guarantee    = $request->work_guarantee;
        $deductionPayment->advance_day_5     = $request->advance_day_5;
        $deductionPayment->advance_day_10    = $request->advance_day_10;
        $deductionPayment->advance_day_15    = $request->advance_day_15;
        $deductionPayment->advance_day_20    = $request->advance_day_20;
        $deductionPayment->emergency_advance = $request->emergency_advance;
        $deductionPayment->shirt_cost        = $request->shirt_cost;
        $deductionPayment->pant_cost         = $request->pant_cost;
        $deductionPayment->shoe_cost         = $request->shoe_cost;
        $deductionPayment->total_cloth       = $request->total_cloth;
        $deductionPayment->sso_deduction     = $request->sso_deduction;
        $deductionPayment->withholding_tax   = $request->withholding_tax;
        $deductionPayment->total_deduction   = $request->total_deduction;
        $deductionPayment->employee_id       = $request->employee_id;

        if ($deductionPayment->save()) {
            return response()->json($deductionPayment, $deductionPayment->wasRecentlyCreated ? 201 : 200);
        }

        return response()->json(['message' => 'บันทึกข้อมูลไม่สำเร็จ'], 500);
    }

    /**
     * Delete a deduction payment.
     */
    public function destroy(DeductionPayment $deductionPayment): JsonResponse
    {
        $deductionPayment->delete();

        return response()->json(['message' => 'ลบข้อมูลค่าหักสำเร็จ']);
    }
}
