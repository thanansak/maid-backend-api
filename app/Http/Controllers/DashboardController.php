<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerContract;
use App\Models\Employee;
use App\Models\Expense;
use App\Models\Income;
use App\Models\IncomeExpenseCategory;
use App\Models\ScheduleNotification;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'stats'              => $this->getStats(),
            'monthly_chart'      => $this->getMonthlyChart(),
            'contract_by_status' => $this->getContractByStatus(),
            'income_by_category' => $this->getIncomeByCategory(),
            'upcoming_schedules' => $this->getUpcomingSchedules(),
        ]);
    }

    // ── Stat Cards ───────────────────────────────────────

    private function getStats(): array
    {
        $now       = Carbon::now();
        $startCur  = $now->copy()->startOfMonth();
        $endCur    = $now->copy()->endOfMonth();
        $startPrev = $now->copy()->subMonth()->startOfMonth();
        $endPrev   = $now->copy()->subMonth()->endOfMonth();

        // Income
        $incomeCur  = Income::whereBetween('date', [$startCur, $endCur])->sum('net_total');
        $incomePrev = Income::whereBetween('date', [$startPrev, $endPrev])->sum('net_total');
        $incomeDaily = $this->getDailySums(Income::class, 'net_total');

        // Expense
        $expenseCur  = Expense::whereBetween('date', [$startCur, $endCur])->sum('net_total');
        $expensePrev = Expense::whereBetween('date', [$startPrev, $endPrev])->sum('net_total');
        $expenseDaily = $this->getDailySums(Expense::class, 'net_total');

        // Profit (derived)
        $profitDaily = array_map(
            fn($i, $idx) => $i - ($expenseDaily[$idx] ?? 0),
            $incomeDaily,
            array_keys($incomeDaily)
        );

        // Employees
        $empCur  = Employee::count();
        $empPrev = Employee::where('created_at', '<=', $endPrev)->count();

        return [
            'income' => [
                'current'  => (float) $incomeCur,
                'previous' => (float) $incomePrev,
                'daily'    => $incomeDaily,
            ],
            'expense' => [
                'current'  => (float) $expenseCur,
                'previous' => (float) $expensePrev,
                'daily'    => $expenseDaily,
            ],
            'profit' => [
                'current'  => (float) ($incomeCur - $expenseCur),
                'previous' => (float) ($incomePrev - $expensePrev),
                'daily'    => array_values($profitDaily),
            ],
            'employees' => [
                'current'  => $empCur,
                'previous' => $empPrev,
                'daily'    => [], // not applicable for daily sparkline
            ],
        ];
    }

    /** Sum field by day for the current month (day 1 → today) */
    private function getDailySums(string $model, string $field): array
    {
        $now   = Carbon::today();
        $start = $now->copy()->startOfMonth();
        $days  = (int) $start->diffInDays($now);

        $result = [];
        for ($i = 0; $i <= $days; $i++) {
            $day = $start->copy()->addDays($i);
            $result[] = (float) $model::whereDate('date', $day)->sum($field);
        }
        return $result;
    }

    // ── Area Chart: 6-month income vs expense ────────────

    private function getMonthlyChart(): array
    {
        $result = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $start = $month->copy()->startOfMonth();
            $end   = $month->copy()->endOfMonth();

            $result[] = [
                'month'   => $month->locale('th')->translatedFormat('M'),
                'income'  => (float) Income::whereBetween('date', [$start, $end])->sum('net_total'),
                'expense' => (float) Expense::whereBetween('date', [$start, $end])->sum('net_total'),
            ];
        }
        return $result;
    }

    // ── Bar Chart: contracts by status ───────────────────

    private function getContractByStatus(): array
    {
        return CustomerContract::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->get()
            ->map(fn($row) => [
                'status' => \App\Enums\CustomerContractStatusEnum::getTypeLabel($row->status ?? ''),
                'count'  => (int) $row->count,
            ])
            ->values()
            ->toArray();
    }

    // ── Donut Chart: income by category ──────────────────

    private function getIncomeByCategory(): array
    {
        return Income::selectRaw('income_expenses_category_id, SUM(net_total) as total')
            ->with('category:id,title')
            ->groupBy('income_expenses_category_id')
            ->get()
            ->map(fn($row) => [
                'category' => $row->category?->title ?? 'ไม่ระบุ',
                'total'    => (float) $row->total,
            ])
            ->values()
            ->toArray();
    }

    // ── Table: upcoming schedules ────────────────────────

    private function getUpcomingSchedules(): array
    {
        return ScheduleNotification::where('date', '>=', Carbon::now())
            ->where('publish', true)
            ->orderBy('date')
            ->take(5)
            ->get(['id', 'title', 'date', 'email', 'note'])
            ->toArray();
    }
}
