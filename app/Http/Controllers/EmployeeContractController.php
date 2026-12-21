<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;
use App\Models\Employee;
use App\Models\EmployeeContract;
use App\Enums\EmployeeStatusTypeEnum;
use App\Enums\EmployeeTypeEnum;

class EmployeeContractController extends Controller
{
    /**
     * List contracts for a specific employee.
     */
    public function index(Employee $employee): JsonResponse
    {
        $contracts = $employee->contracts()
            ->orderBy('start_date', 'desc')
            ->get()
            ->map(fn($c) => [
                ...$c->toArray(),
                'file_url' => $c->getFirstMediaUrl('contract'),
            ]);

        return response()->json($contracts);
    }

    /**
     * Show a single contract.
     */
    public function show(Employee $employee, EmployeeContract $contract): JsonResponse
    {
        return response()->json([
            ...$contract->toArray(),
            'file_url' => $contract->getFirstMediaUrl('contract'),
        ]);
    }

    /**
     * Create a new contract for an employee.
     */
    public function store(Request $request, Employee $employee): JsonResponse
    {
        $validated = $request->validate([
            'code'       => ['required', 'string', 'max:10'],
            'start_date' => ['required', 'date'],
            'end_date'   => ['required', 'date', 'after_or_equal:start_date'],
            'renewal'    => ['required', 'numeric', 'min:1'],
            'amount'     => ['required', 'numeric', 'min:0'],
            'type'       => ['required', 'string', Rule::in(EmployeeTypeEnum::values())],
            'status'     => ['required', 'string', Rule::in(EmployeeStatusTypeEnum::getTypes())],
            'file'       => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ]);

        $contract = $employee->contracts()->create(collect($validated)->except('file')->toArray());

        if ($request->hasFile('file')) {
            $contract->clearMediaCollection('contract');
            $contract->addMediaFromRequest('file')->toMediaCollection('contract');
        }

        return response()->json([
            ...$contract->toArray(),
            'file_url' => $contract->getFirstMediaUrl('contract'),
        ], 201);
    }

    /**
     * Update an existing contract.
     */
    public function update(Request $request, Employee $employee, EmployeeContract $contract): JsonResponse
    {
        $validated = $request->validate([
            'code'       => ['sometimes', 'required', 'string', 'max:10'],
            'start_date' => ['sometimes', 'required', 'date'],
            'end_date'   => ['sometimes', 'required', 'date'],
            'renewal'    => ['sometimes', 'required', 'numeric', 'min:1'],
            'amount'     => ['sometimes', 'required', 'numeric', 'min:0'],
            'type'       => ['sometimes', 'required', 'string', Rule::in(EmployeeTypeEnum::values())],
            'status'     => ['sometimes', 'required', 'string', Rule::in(EmployeeStatusTypeEnum::getTypes())],
            'file'       => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ]);

        $contract->update(collect($validated)->except('file')->toArray());

        if ($request->hasFile('file')) {
            $contract->clearMediaCollection('contract');
            $contract->addMediaFromRequest('file')->toMediaCollection('contract');
        }

        return response()->json([
            ...$contract->fresh()->toArray(),
            'file_url' => $contract->getFirstMediaUrl('contract'),
        ]);
    }

    /**
     * Delete a contract.
     */
    public function destroy(Employee $employee, EmployeeContract $contract): JsonResponse
    {
        $contract->delete();

        return response()->json(['message' => 'ลบสัญญาจ้างสำเร็จ']);
    }
}
