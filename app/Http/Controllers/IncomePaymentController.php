<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\IncomePayment;

class IncomePaymentController extends Controller
{
    /**
     * Display a listing of income payments.
     */
    public function index(): JsonResponse
    {
        $incomePayments = IncomePayment::with([
            'employee' => function ($q) {
                $q->select('id', 'first_name', 'last_name')
                  ->without('media');
            },
        ])->get([
            'id', 'working_days', 'total_job_day', 'total_holiday', 'total_sick_day',
            'salary', 'job_benefit', 'ot_benefit', 'travel_fare', 'food_fare',
            'shift_fee', 'position_benefit', 'phone_fare', 'other_benefit',
            'incentive_bonus', 'holiday_fare', 'sick_leave_benefit',
            'total_income', 'employee_id',
        ]);

        $incomePayments->each(fn ($item) => $item->employee?->makeHidden('avatar_url'));

        return response()->json($incomePayments);
    }

    /**
     * Get a single income payment.
     */
    public function show(IncomePayment $incomePayment): JsonResponse
    {
        $incomePayment->load([
            'employee' => fn ($q) => $q->without('media')->select('id', 'first_name', 'last_name'),
        ]);

        $incomePayment->employee?->makeHidden('avatar_url');

        return response()->json($incomePayment);
    }

    /**
     * Create or update an income payment.
     */
    public function store(Request $request): JsonResponse
    {
        $incomePayment = IncomePayment::findOrNew($request->id);

        $request->validate([
            'working_days'      => ['required', 'integer', 'min:0'],
            'total_job_day'     => ['required', 'integer', 'min:0'],
            'total_holiday'     => ['required', 'integer', 'min:0'],
            'total_sick_day'    => ['required', 'integer', 'min:0'],
            'salary'            => ['required', 'numeric', 'min:0'],
            'job_benefit'       => ['required', 'numeric', 'min:0'],
            'ot_benefit'        => ['required', 'numeric', 'min:0'],
            'travel_fare'       => ['required', 'numeric', 'min:0'],
            'food_fare'         => ['required', 'numeric', 'min:0'],
            'shift_fee'         => ['required', 'numeric', 'min:0'],
            'position_benefit'  => ['required', 'numeric', 'min:0'],
            'phone_fare'        => ['required', 'numeric', 'min:0'],
            'other_benefit'     => ['required', 'numeric', 'min:0'],
            'incentive_bonus'   => ['required', 'numeric', 'min:0'],
            'holiday_fare'      => ['required', 'numeric', 'min:0'],
            'sick_leave_benefit'=> ['required', 'numeric', 'min:0'],
            'total_income'      => ['required', 'numeric', 'min:0'],
            'employee_id'       => ['required', 'string', 'exists:employees,id'],
        ]);

        $incomePayment->working_days      = $request->working_days;
        $incomePayment->total_job_day     = $request->total_job_day;
        $incomePayment->total_holiday     = $request->total_holiday;
        $incomePayment->total_sick_day    = $request->total_sick_day;
        $incomePayment->salary            = $request->salary;
        $incomePayment->job_benefit       = $request->job_benefit;
        $incomePayment->ot_benefit        = $request->ot_benefit;
        $incomePayment->travel_fare       = $request->travel_fare;
        $incomePayment->food_fare         = $request->food_fare;
        $incomePayment->shift_fee         = $request->shift_fee;
        $incomePayment->position_benefit  = $request->position_benefit;
        $incomePayment->phone_fare        = $request->phone_fare;
        $incomePayment->other_benefit     = $request->other_benefit;
        $incomePayment->incentive_bonus   = $request->incentive_bonus;
        $incomePayment->holiday_fare      = $request->holiday_fare;
        $incomePayment->sick_leave_benefit = $request->sick_leave_benefit;
        $incomePayment->total_income      = $request->total_income;
        $incomePayment->employee_id       = $request->employee_id;

        if ($incomePayment->save()) {
            return response()->json($incomePayment, $incomePayment->wasRecentlyCreated ? 201 : 200);
        }

        return response()->json(['message' => 'บันทึกข้อมูลไม่สำเร็จ'], 500);
    }

    /**
     * Delete an income payment.
     */
    public function destroy(IncomePayment $incomePayment): JsonResponse
    {
        $incomePayment->delete();

        return response()->json(['message' => 'ลบข้อมูลรายได้สำเร็จ']);
    }
}
