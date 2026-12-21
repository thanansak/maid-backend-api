<?php

namespace App\Http\Controllers;

use App\Enums\EmployeeTypeEnum;
use App\Models\Employee;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    /**
     * List all employees.
     */
    public function index(): JsonResponse
    {
        $employees = Employee::with(['groupEmployee.workAssignment.property'])
            ->orderBy('sort')
            ->get([
                'id',
                'code',
                'first_name',
                'last_name',
                'nickname',
                'phone_number',
                'citizen_id',
                'type',
                'position_id',
                'gender_id',
                'prefix_id',
                'sort',
                'publish',
            ])
            ->map(function ($e) {
                $e->work_location = $e->groupEmployee?->workAssignment?->property?->project_name;
                unset($e->groupEmployee);

                return $e;
            });

        return response()->json($employees);
    }

    /**
     * Get a single employee with relationships.
     */
    public function show(Employee $employee): JsonResponse
    {
        $employee->load([
            'addresses',
            'bankAccounts.bank',
            'salaries',
            'contracts',
            'position',
            'educationLevel',
            'gender',
            'prefix',
        ]);

        return response()->json($employee);
    }

    /**
     * Create or update an employee (including nested address & bank account).
     */
    public function store(Request $request): JsonResponse
    {
        $employee = Employee::findOrNew($request->id);

        $validated = $request->validate([
            // ── Employee fields ──
            'code'                           => ['nullable', 'string', 'max:20'],
            'first_name'                     => ['required', 'string', 'max:60'],
            'last_name'                      => ['required', 'string', 'max:60'],
            'nickname'                       => ['nullable', 'string', 'max:60'],
            'phone_number'                   => ['required', 'string', 'max:20'],
            'line_id'                        => ['nullable', 'string', 'max:20'],
            'citizen_id'                     => ['required', 'string', 'max:13'],
            'emergency_contact_name'         => ['required', 'string', 'max:255'],
            'emergency_phone_number'         => ['required', 'string', 'max:20'],
            'emergency_contact_relationship' => ['required', 'string', 'max:255'],
            'type'                           => ['required', 'string', Rule::in(EmployeeTypeEnum::values())],
            'birthday'                       => ['nullable', 'date'],
            'social_security_fund'           => ['required', 'boolean'],
            'position_id'                    => ['nullable', 'string'],
            'education_level_id'             => ['nullable', 'string'],
            'gender_id'                      => ['nullable', 'string'],
            'prefix_id'                      => ['nullable', 'string'],
            'avatar'                         => ['nullable', 'string'],

            // ── Address (nested, optional) ──
            'address'                        => ['nullable', 'array'],
            'address.house_no'               => ['nullable', 'string', 'max:255'],
            'address.village'                => ['nullable', 'string', 'max:255'],
            'address.building'               => ['nullable', 'string', 'max:255'],
            'address.alley'                  => ['nullable', 'string', 'max:255'],
            'address.road'                   => ['nullable', 'string', 'max:255'],
            'address.sub_district'           => ['nullable', 'string', 'max:255'],
            'address.district'               => ['nullable', 'string', 'max:255'],
            'address.province'               => ['nullable', 'string', 'max:255'],
            'address.zip_code'               => ['nullable', 'string', 'max:5'],

            // ── Bank accounts (array of objects) ──
            'bank_accounts'                    => ['nullable', 'array'],
            'bank_accounts.*.id'               => ['nullable', 'string'],
            'bank_accounts.*.account_number'   => ['nullable', 'string', 'max:255'],
            'bank_accounts.*.account_name'     => ['nullable', 'string', 'max:255'],
            'bank_accounts.*.bank_id'          => ['nullable', 'string'],

            // ── Documents (array of base64 files) ──
            'documents'                          => ['nullable', 'array'],
            'documents.*.data'                   => ['required_with:documents', 'string'],
            'documents.*.file_name'              => ['required_with:documents', 'string', 'max:255'],

            // ── Document deletions ──
            'delete_document_ids'                => ['nullable', 'array'],
            'delete_document_ids.*'              => ['integer'],
        ]);

        DB::transaction(function () use ($employee, $validated, $request) {
            // Save main employee data
            $employee->fill(collect($validated)->except(['address', 'bank_accounts', 'avatar'])->toArray());
            $employee->save();

            // Upload avatar if provided (base64)
            if (!empty($validated['avatar'])) {
                $employee->clearMediaCollection('employee');
                $this->uploadMediaFile($employee, 'employee', [
                    'data'      => $validated['avatar'],
                    'file_name' => 'avatar.jpg',
                ]);
            }

            // Upload documents if provided (base64 array)
            if (!empty($validated['documents'])) {
                $this->uploadMedia($employee, 'documents', $request);
            }

            // Delete specific documents by media ID
            if (!empty($validated['delete_document_ids'])) {
                $this->deleteMedia($employee, $validated['delete_document_ids']);
            }

            // Save address (update-or-create for the first address)
            if (!empty($validated['address'])) {
                $employee->addresses()->updateOrCreate(
                    ['employee_id' => $employee->id],
                    $validated['address']
                );
            }

            // Sync bank accounts: delete removed, update existing, create new
            if (array_key_exists('bank_accounts', $validated)) {
                $incoming = collect($validated['bank_accounts'] ?? []);
                $incomingIds = $incoming->pluck('id')->filter()->all();

                // Delete accounts that are no longer in the list
                $employee->bankAccounts()
                    ->whereNotIn('id', $incomingIds)
                    ->delete();

                // Upsert each account
                foreach ($incoming as $accountData) {
                    if (!empty($accountData['id'])) {
                        $employee->bankAccounts()
                            ->where('id', $accountData['id'])
                            ->update(collect($accountData)->except('id')->toArray());
                    } else {
                        $employee->bankAccounts()->create($accountData);
                    }
                }
            }
        });

        $employee->load(['addresses', 'bankAccounts.bank']);

        return response()->json($employee, $employee->wasRecentlyCreated ? 201 : 200);
    }

    /**
     * Delete an employee.
     */
    public function destroy(Employee $employee): JsonResponse
    {
        $employee->delete();

        return response()->json(['message' => 'Employee deleted.']);
    }

    /**
     * Toggle publish status.
     */
    public function publish(Employee $employee): JsonResponse
    {
        $employee->update(['publish' => !$employee->publish]);

        return response()->json($employee);
    }

    /**
     * Reorder employees.
     */
    public function sort(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'orderedIds'   => ['required', 'array'],
            'orderedIds.*' => ['required', 'string'],
        ]);

        foreach ($validated['orderedIds'] as $index => $id) {
            Employee::where('id', $id)->update(['sort' => $index]);
        }

        return response()->json(['message' => 'Reordered successfully.']);
    }
}
