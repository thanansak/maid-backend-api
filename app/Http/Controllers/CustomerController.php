<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\Customer;
use App\Models\CustomerProperty;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $customers = Customer::with(['properties' => function ($q) {
            $q->with('workAssignment')
              ->select('id', 'project_name', 'customer_id', 'sort', 'publish');
        }])->get([
            'id', 'first_name', 'last_name', 'nickname',
            'phone_number', 'line_id',
            'sort', 'publish',
        ]);

        // Append logo_url + work assignment fields to each property
        $customers->each(function ($customer) {
            $customer->properties->each(function ($p) {
                $p->logo_url         = $p->getFirstMediaUrl('logo_property', 'preview') ?: null;
                $p->supervisor_wage  = $p->workAssignment?->supervisor_wage;
                $p->employee_wage    = $p->workAssignment?->employee_wage;
                $p->headcount        = $p->workAssignment?->headcount;
                $p->makeHidden(['media', 'workAssignment']);
            });
        });

        return response()->json($customers);
    }

    /**
     * Get a single customer.
     */
    public function show(Customer $customer): JsonResponse
    {
        return response()->json($customer);
    }

    /**
     * Create or update a customer.
     */
    public function store(Request $request): JsonResponse
    {
        $customer = Customer::findOrNew($request->id);

        $request->validate([
            'first_name'                       => ['required', 'string', 'max:60'],
            'last_name'                        => ['required', 'string', 'max:60'],
            'nickname'                         => ['nullable', 'string', 'max:60'],
            'phone_number'                     => ['required', 'string', 'max:20'],
            'line_id'                          => ['nullable', 'string', 'max:20'],
        ]);

        $customer->first_name   = $request->first_name;
        $customer->last_name    = $request->last_name;
        $customer->nickname     = $request->nickname;
        $customer->phone_number = $request->phone_number;
        $customer->line_id      = $request->line_id;

        if ($customer->save()) {
            return response()->json($customer, $customer->wasRecentlyCreated ? 201 : 200);
        }

        return response()->json(['message' => 'บันทึกข้อมูลไม่สำเร็จ'], 500);
    }

    /**
     * Delete a customer.
     */
    public function destroy(Customer $customer): JsonResponse
    {
        $customer->delete();

        return response()->json(['message' => 'Customer deleted.']);
    }

    /**
     * Toggle publish status.
     */
    public function publish(Customer $customer): JsonResponse
    {
        $customer->update(['publish' => !$customer->publish]);

        return response()->json($customer);
    }

    /**
     * Reorder customers.
     */
    public function sort(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'orderedIds'   => ['required', 'array'],
            'orderedIds.*' => ['required', 'string'],
        ]);

        foreach ($validated['orderedIds'] as $index => $id) {
            Customer::where('id', $id)->update(['sort' => $index]);
        }

        return response()->json(['message' => 'Reordered successfully.']);
    }
}
