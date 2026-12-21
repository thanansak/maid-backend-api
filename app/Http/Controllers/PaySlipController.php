<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Mail;
use App\Models\PaySlip;
use App\Models\Employee;
use App\Models\IncomePayment;
use App\Models\DeductionPayment;
use App\Models\Setting;
use App\Mail\PaySlipMail;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class PaySlipController extends Controller
{
    /**
     * Display a listing of pay slips.
     * Supports optional filters: ?employee_id=xxx&period=2026-03
     */
    public function index(Request $request): JsonResponse
    {
        $query = PaySlip::with([
            'employee' => function ($q) {
                $q->select('id', 'code', 'first_name', 'last_name')
                  ->without('media');
            },
            'bank:id,title_th,title_en',
            'property:id,project_name',
        ]);

        // Filter by employee
        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        // Filter by period (month) — e.g. "2026-03"
        if ($request->filled('period')) {
            $query->whereRaw("DATE_FORMAT(period, '%Y-%m') = ?", [$request->period]);
        }

        $paySlips = $query->orderByDesc('period')->get([
            'id', 'loan_deduction', 'total_net_income', 'income_payment',
            'deduction_payment', 'total_salary', 'date_of_paid', 'period',
            'note', 'employee_id', 'bank_id', 'salary_id', 'bank_account_id', 'property_id',
        ]);

        $paySlips->each(fn ($item) => $item->employee?->makeHidden('avatar_url'));

        return response()->json($paySlips);
    }

    /**
     * Get a single pay slip.
     */
    public function show(PaySlip $paySlip): JsonResponse
    {
        $paySlip->load([
            'employee' => fn ($q) => $q->without('media')->select('id', 'code', 'first_name', 'last_name'),
            'employee.position:id,title',
            'bank:id,title_th,title_en',
            'salary:id,amount,date',
            'bankAccount:id,account_number,account_name,bank_id',
            'bankAccount.bank:id,title_th,title_en',
            'property:id,project_name',
            'incomeDetail',
            'deductionDetail',
        ]);

        $paySlip->employee?->makeHidden('avatar_url');

        return response()->json($paySlip);
    }

    /**
     * Create or update a pay slip.
     */
    public function store(Request $request): JsonResponse
    {
        $paySlip = PaySlip::findOrNew($request->id);

        $request->validate([
            'loan_deduction'    => ['required', 'numeric', 'min:0'],
            'total_net_income'  => ['required', 'numeric', 'min:0'],
            'income_payment'    => ['required', 'numeric', 'min:0'],
            'deduction_payment' => ['required', 'numeric', 'min:0'],
            'total_salary'      => ['required', 'numeric', 'min:0'],
            'date_of_paid'      => ['required', 'date'],
            'period'            => ['required', 'date'],
            'note'              => ['nullable', 'string'],
            'employee_id'       => ['required', 'string', 'exists:employees,id'],
            'bank_id'           => ['required', 'string', 'exists:banks,id'],
            'salary_id'         => ['required', 'string', 'exists:employee_salaries,id'],
            'bank_account_id'   => ['required', 'string', 'exists:employee_bank_accounts,id'],
            'property_id'       => ['required', 'string', 'exists:customer_properties,id'],
        ]);

        $paySlip->loan_deduction    = $request->loan_deduction;
        $paySlip->total_net_income  = $request->total_net_income;
        $paySlip->income_payment    = $request->income_payment;
        $paySlip->deduction_payment = $request->deduction_payment;
        $paySlip->total_salary      = $request->total_salary;
        $paySlip->date_of_paid      = $request->date_of_paid;
        $paySlip->period            = $request->period;
        $paySlip->note              = $request->note;
        $paySlip->employee_id       = $request->employee_id;
        $paySlip->bank_id           = $request->bank_id;
        $paySlip->salary_id         = $request->salary_id;
        $paySlip->bank_account_id   = $request->bank_account_id;
        $paySlip->property_id       = $request->property_id;

        if ($paySlip->save()) {
            return response()->json($paySlip, $paySlip->wasRecentlyCreated ? 201 : 200);
        }

        return response()->json(['message' => 'บันทึกข้อมูลไม่สำเร็จ'], 500);
    }

    /**
     * Delete a pay slip.
     */
    public function destroy(PaySlip $paySlip): JsonResponse
    {
        $paySlip->delete();

        return response()->json(['message' => 'ลบสลิปเงินเดือนสำเร็จ']);
    }

    /**
     * Get default pre-fill data for an employee's pay slip.
     */
    public function getDefaults(Employee $employee): JsonResponse
    {
        $employee->load([
            'position:id,title',
            'bankAccounts.bank:id,title_th,title_en',
            'groupEmployee.workAssignment.property:id,project_name',
        ]);

        // Latest salary
        $latestSalary = $employee->salaries()
            ->orderByDesc('date')
            ->first(['id', 'amount', 'date']);

        // Work location (property)
        $workProperty = $employee->groupEmployee?->workAssignment?->property;

        // Latest income/deduction payments for pre-fill
        $latestIncome = IncomePayment::where('employee_id', $employee->id)
            ->orderByDesc('created_at')
            ->first();

        $latestDeduction = DeductionPayment::where('employee_id', $employee->id)
            ->orderByDesc('created_at')
            ->first();

        // Existing pay slips for history tab
        $existingPaySlips = PaySlip::where('employee_id', $employee->id)
            ->with(['bank:id,title_th,title_en', 'property:id,project_name'])
            ->orderByDesc('period')
            ->get([
                'id', 'loan_deduction', 'total_net_income', 'income_payment',
                'deduction_payment', 'total_salary', 'date_of_paid', 'period',
                'note', 'employee_id', 'bank_id', 'salary_id', 'bank_account_id', 'property_id',
            ]);

        return response()->json([
            'employee' => [
                'id'         => $employee->id,
                'code'       => $employee->code,
                'first_name' => $employee->first_name,
                'last_name'  => $employee->last_name,
                'position'   => $employee->position,
                'avatar_url' => $employee->avatar_url,
            ],
            'bank_accounts'            => $employee->bankAccounts,
            'latest_salary'            => $latestSalary,
            'work_property'            => $workProperty,
            'latest_income_payment'    => $latestIncome,
            'latest_deduction_payment' => $latestDeduction,
            'existing_pay_slips'       => $existingPaySlips,
        ]);
    }

    /**
     * Download a pay slip as PDF.
     */
    public function downloadPdf(PaySlip $paySlip)
    {
        $paySlip->load([
            'employee' => fn ($q) => $q->without('media'),
            'employee.position:id,title',
            'bank:id,title_th,title_en',
            'salary:id,amount,date',
            'bankAccount:id,account_number,account_name,bank_id',
            'bankAccount.bank:id,title_th,title_en',
            'property:id,project_name',
            'incomeDetail',
            'deductionDetail',
        ]);

        $settings = Setting::pluck('value', 'key')->toArray();

        // Prepare Base64 Logo for DomPDF to avoid remote URL errors
        $logoBase64 = null;
        if (!empty($settings['logo_url'])) {
            try {
                // Determine if it is a local path or remote URL
                $logoPath = str_replace(url('/'), public_path(), $settings['logo_url']);
                if (file_exists($logoPath)) {
                    $type = pathinfo($logoPath, PATHINFO_EXTENSION);
                    $data = file_get_contents($logoPath);
                    $logoBase64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
                }
            } catch (\Exception $e) {
                // Ignore logo load failure for PDF rendering
            }
        }

        $pdf = Pdf::loadView('pdf.pay-slip', [
            'paySlip'    => $paySlip,
            'settings'   => $settings,
            'logoBase64' => $logoBase64,
        ])->setPaper('a4');

        $fileName = "payslip_{$paySlip->employee->first_name}_{$paySlip->period->format('Y_m')}.pdf";

        return $pdf->download($fileName);
    }

    /**
     * Send a pay slip via email.
     */
    public function sendMail(Request $request, PaySlip $paySlip): JsonResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $paySlip->load([
            'employee' => fn ($q) => $q->without('media'),
            'employee.position:id,title',
            'bank:id,title_th,title_en',
            'salary:id,amount,date',
            'bankAccount:id,account_number,account_name,bank_id',
            'bankAccount.bank:id,title_th,title_en',
            'property:id,project_name',
            'incomeDetail',
            'deductionDetail',
        ]);

        $settings = Setting::pluck('value', 'key')->toArray();

        // Prepare Base64 Logo for DomPDF to avoid remote URL errors
        $logoBase64 = null;
        if (!empty($settings['logo_url'])) {
            try {
                $logoPath = str_replace(url('/'), public_path(), $settings['logo_url']);
                if (file_exists($logoPath)) {
                    $type = pathinfo($logoPath, PATHINFO_EXTENSION);
                    $data = file_get_contents($logoPath);
                    $logoBase64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
                }
            } catch (\Exception $e) {
                // Logo loading is non-critical; skip silently for PDF rendering
            }
        }

        Mail::to($request->email)->send(new PaySlipMail($paySlip, $settings, $logoBase64));

        return response()->json(['message' => 'ส่งสลิปเงินเดือนทางอีเมลสำเร็จ']);
    }

    /**
     * Get batch payroll defaults for all employees.
     * Returns pre-fill data for a given period.
     * GET /api/pay-slips/batch-defaults?period=2026-04
     */
    public function batchDefaults(Request $request): JsonResponse
    {
        $period = $request->input('period'); // e.g. "2026-04"

        $employees = Employee::with([
            'position:id,title',
            'bankAccounts.bank:id,title_th,title_en',
            'salaries' => fn ($q) => $q->orderByDesc('date')->limit(1),
            'groupEmployee.workAssignment.property:id,project_name',
        ])
            ->without('media')
            ->where('publish', true)
            ->orderBy('code')
            ->get(['id', 'code', 'first_name', 'last_name', 'position_id']);

        // Pre-load existing slips for this period (if any)
        $existingSlips = [];
        if ($period) {
            $slips = PaySlip::whereRaw("DATE_FORMAT(period, '%Y-%m') = ?", [$period])
                ->get()
                ->keyBy('employee_id');
            $existingSlips = $slips;
        }

        // Pre-load latest income/deduction payments per employee
        $latestIncomes = IncomePayment::whereIn('employee_id', $employees->pluck('id'))
            ->orderByDesc('created_at')
            ->get()
            ->unique('employee_id')
            ->keyBy('employee_id');

        $latestDeductions = DeductionPayment::whereIn('employee_id', $employees->pluck('id'))
            ->orderByDesc('created_at')
            ->get()
            ->unique('employee_id')
            ->keyBy('employee_id');

        $rows = $employees->map(function ($emp) use ($existingSlips, $latestIncomes, $latestDeductions) {
            $latestSalary = $emp->salaries->first();
            $workProperty = $emp->groupEmployee?->workAssignment?->property;

            return [
                'employee' => [
                    'id'         => $emp->id,
                    'code'       => $emp->code,
                    'first_name' => $emp->first_name,
                    'last_name'  => $emp->last_name,
                    'position'   => $emp->position,
                ],
                'bank_accounts' => $emp->bankAccounts->map(fn ($ba) => [
                    'id'             => $ba->id,
                    'account_number' => $ba->account_number,
                    'bank_id'        => $ba->bank_id,
                    'bank'           => $ba->bank,
                ])->values(),
                'salary'         => $latestSalary ? ['id' => $latestSalary->id, 'amount' => $latestSalary->amount] : null,
                'property'       => $workProperty ? ['id' => $workProperty->id, 'project_name' => $workProperty->project_name] : null,
                'existing_slip'  => $existingSlips[$emp->id] ?? null,
                'latest_income'  => $latestIncomes[$emp->id] ?? null,
                'latest_deduction' => $latestDeductions[$emp->id] ?? null,
            ];
        });

        return response()->json($rows->values());
    }

    /**
     * Batch-save pay slips for multiple employees.
     * POST /api/pay-slips/batch
     */
    public function batchStore(Request $request): JsonResponse
    {
        $request->validate([
            'period'       => ['required', 'date'],
            'date_of_paid' => ['required', 'date'],
            'rows'         => ['required', 'array', 'min:1'],
            'rows.*.employee_id'     => ['required', 'string', 'exists:employees,id'],
            'rows.*.bank_account_id' => ['nullable', 'string'],
            'rows.*.bank_id'         => ['nullable', 'string'],
            'rows.*.salary_id'       => ['nullable', 'string'],
            'rows.*.property_id'     => ['nullable', 'string'],
            'rows.*.loan_deduction'  => ['nullable', 'numeric', 'min:0'],
            'rows.*.note'            => ['nullable', 'string'],
        ]);

        $period     = $request->period;
        $dateOfPaid = $request->date_of_paid;
        $saved      = 0;

        DB::beginTransaction();
        try {
            foreach ($request->rows as $row) {
                $employeeId = $row['employee_id'];
                $income     = $row['income'] ?? [];
                $deduction  = $row['deduction'] ?? [];

                // Calculate totals
                $incomeFields = [
                    'salary', 'job_benefit', 'ot_benefit', 'travel_fare', 'food_fare',
                    'shift_fee', 'position_benefit', 'phone_fare', 'other_benefit',
                    'incentive_bonus', 'holiday_fare', 'sick_leave_benefit',
                ];
                $totalIncome = collect($incomeFields)->sum(fn ($k) => floatval($income[$k] ?? 0));

                $deductionFields = [
                    'work_guarantee', 'sso_deduction', 'advance_day_5', 'advance_day_10',
                    'advance_day_15', 'advance_day_20', 'emergency_advance', 'withholding_tax',
                    'absence_deduction', 'card_deduction', 'salary_advance',
                    'shirt_cost', 'pant_cost', 'shoe_cost',
                ];
                $totalDeduction = collect($deductionFields)->sum(fn ($k) => floatval($deduction[$k] ?? 0));
                $loanDeduction = floatval($row['loan_deduction'] ?? 0);
                $totalSalary = $totalIncome - $totalDeduction - $loanDeduction;

                // 1. Save IncomePayment
                $incomePayment = new IncomePayment();
                $incomePayment->employee_id     = $employeeId;
                $incomePayment->working_days    = intval($income['working_days'] ?? 0);
                $incomePayment->total_job_day   = intval($income['total_job_day'] ?? 0);
                $incomePayment->total_holiday   = intval($income['total_holiday'] ?? 0);
                $incomePayment->total_sick_day  = intval($income['total_sick_day'] ?? 0);
                foreach ($incomeFields as $field) {
                    $incomePayment->$field = floatval($income[$field] ?? 0);
                }
                $incomePayment->total_income = $totalIncome;
                $incomePayment->save();

                // 2. Save DeductionPayment
                $deductionPayment = new DeductionPayment();
                $deductionPayment->employee_id = $employeeId;
                foreach ($deductionFields as $field) {
                    $deductionPayment->$field = floatval($deduction[$field] ?? 0);
                }
                $deductionPayment->total_absence_day = intval($deduction['total_absence_day'] ?? 0);
                $deductionPayment->total_cloth = floatval($deduction['shirt_cost'] ?? 0)
                    + floatval($deduction['pant_cost'] ?? 0)
                    + floatval($deduction['shoe_cost'] ?? 0);
                $deductionPayment->total_deduction = $totalDeduction;
                $deductionPayment->save();

                // 3. Save or update PaySlip (upsert by employee_id + period)
                $paySlip = PaySlip::where('employee_id', $employeeId)
                    ->whereRaw("DATE_FORMAT(period, '%Y-%m') = ?", [\Carbon\Carbon::parse($period)->format('Y-m')])
                    ->first();
                if (!$paySlip) {
                    $paySlip = new PaySlip();
                }

                $paySlip->employee_id       = $employeeId;
                $paySlip->period             = $period;
                $paySlip->date_of_paid       = $dateOfPaid;
                $paySlip->income_payment     = $totalIncome;
                $paySlip->total_net_income   = $totalIncome;
                $paySlip->deduction_payment  = $totalDeduction;
                $paySlip->loan_deduction     = $loanDeduction;
                $paySlip->total_salary       = $totalSalary;
                $paySlip->note               = $row['note'] ?? null;
                $paySlip->bank_id            = $row['bank_id'] ?? null;
                $paySlip->salary_id          = $row['salary_id'] ?? null;
                $paySlip->bank_account_id    = $row['bank_account_id'] ?? null;
                $paySlip->property_id        = $row['property_id'] ?? null;
                $paySlip->save();

                $saved++;
            }

            DB::commit();

            return response()->json([
                'message' => "บันทึกสลิปเงินเดือน {$saved} รายการสำเร็จ",
                'saved'   => $saved,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'บันทึกไม่สำเร็จ: ' . $e->getMessage(),
            ], 500);
        }
    }
}
