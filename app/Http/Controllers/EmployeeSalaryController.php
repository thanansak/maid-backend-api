<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\Employee;
use App\Models\EmployeeSalary;

class EmployeeSalaryController extends Controller
{
    /**
     * List salary history for a specific employee.
     */
    public function index(Employee $employee): JsonResponse
    {
        $salaries = $employee->salaries()
            ->orderBy('date', 'desc')
            ->get();

        return response()->json($salaries);
    }

    /**
     * Create a new salary record.
     */
    public function store(Request $request, Employee $employee): JsonResponse
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:0'],
            'date'   => ['required', 'date'],
        ]);

        $salary = $employee->salaries()->create($validated);

        return response()->json($salary, 201);
    }

    /**
     * Update a salary record.
     */
    public function update(Request $request, Employee $employee, EmployeeSalary $salary): JsonResponse
    {
        $validated = $request->validate([
            'amount' => ['sometimes', 'required', 'numeric', 'min:0'],
            'date'   => ['sometimes', 'required', 'date'],
        ]);

        $salary->update($validated);

        return response()->json($salary->fresh());
    }

    /**
     * Delete a salary record.
     */
    public function destroy(Employee $employee, EmployeeSalary $salary): JsonResponse
    {
        $salary->delete();

        return response()->json(['message' => 'ลบประวัติเงินเดือนสำเร็จ']);
    }
}
