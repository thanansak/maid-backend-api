<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;
use App\Models\CustomerContract;
use App\Enums\CustomerContractStatusEnum;

class CustomerContractController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $customerContracts = CustomerContract::get([
            'id', 'code', 'title', 'start_date', 'end_date', 'renewal',
            'supervisor_count', 'employee_count', 'is_reserve',
            'service_price_per_month', 'working_day',
            'property_id', 'manager_name', 'manager_phone', 'manager_address',
            'status', 'sort', 'publish',
        ])->map(fn($c) => [
            ...$c->toArray(),
            'contract_url' => $c->getFirstMediaUrl('contract'),
        ]);

        return response()->json($customerContracts);
    }

    /**
     * Get a single customerContract.
     */
    public function show(CustomerContract $customerContract): JsonResponse
    {
        return response()->json([
            ...$customerContract->toArray(),
            'contract_url' => $customerContract->getFirstMediaUrl('contract'),
        ]);
    }

    /**
     * Create or update a customerContract.
     */
    public function store(Request $request): JsonResponse
    {
        $customerContract = CustomerContract::findOrNew($request->id);
        $isNew = !$customerContract->exists;

        $request->validate([
            'code'                     => ['required', 'string', 'max:10'],
            'title'                    => ['nullable', 'string', 'max:255'],
            'start_date'               => ['required', 'date'],
            'end_date'                 => ['required', 'date', 'after_or_equal:start_date'],
            'renewal'                  => ['required', 'numeric'],
            'supervisor_count'         => ['nullable', 'numeric'],
            'employee_count'           => ['nullable', 'numeric'],
            'is_reserve'               => ['nullable', 'boolean'],
            'service_price_per_month'  => ['required', 'numeric'],
            'working_day'              => ['nullable', 'numeric'],
            'property_id'              => [
                'required',
                'string',
                // ห้ามซ้ำ property เดิม ยกเว้นตัวเอง (กรณี update)
                Rule::unique('customer_contracts', 'property_id')
                    ->ignore($customerContract->id ?? null),
            ],
            'manager_name'             => ['nullable', 'string', 'max:255'],
            'manager_phone'            => ['nullable', 'string', 'max:20'],
            'manager_address'          => ['nullable', 'string', 'max:255'],
            'status'                   => ['nullable', 'string', Rule::in(CustomerContractStatusEnum::getTypes())],
            'contract_image'           => ['nullable', 'string'],
        ]);

        $customerContract->code                    = $request->code;
        $customerContract->title                   = $request->title;
        $customerContract->start_date              = $request->start_date;
        $customerContract->end_date                = $request->end_date;
        $customerContract->renewal                 = $request->renewal;
        $customerContract->supervisor_count        = $request->supervisor_count;
        $customerContract->employee_count          = $request->employee_count;
        $customerContract->is_reserve              = $request->boolean('is_reserve', false);
        $customerContract->service_price_per_month = $request->service_price_per_month;
        $customerContract->working_day             = $request->working_day;
        $customerContract->property_id             = $request->property_id;
        $customerContract->manager_name            = $request->manager_name;
        $customerContract->manager_phone           = $request->manager_phone;
        $customerContract->manager_address         = $request->manager_address;
        $customerContract->status                  = $request->status ?? CustomerContractStatusEnum::ACTIVE;

        if ($customerContract->save()) {
            // Handle contract file upload (base64)
            if ($request->filled('contract_image')) {
                $base64 = $request->contract_image;

                if (preg_match('/^data:(\S+);base64,(.+)$/', $base64, $matches)) {
                    $mimeType  = $matches[1];
                    $extension = match($mimeType) {
                        'image/jpeg'      => 'jpg',
                        'image/png'       => 'png',
                        'application/pdf' => 'pdf',
                        default           => 'bin',
                    };

                    $customerContract->clearMediaCollection('contract');
                    $customerContract
                        ->addMediaFromBase64($matches[2])
                        ->usingFileName("contract_{$customerContract->id}.{$extension}")
                        ->withCustomProperties(['mime_type' => $mimeType])
                        ->toMediaCollection('contract');
                }
            }

            return response()->json([
                ...$customerContract->toArray(),
                'contract_url' => $customerContract->getFirstMediaUrl('contract'),
            ], $isNew ? 201 : 200);
        }

        return response()->json(['message' => 'บันทึกข้อมูลไม่สำเร็จ'], 500);
    }

    /**
     * Delete a customerContract.
     */
    public function destroy(CustomerContract $customerContract): JsonResponse
    {
        $customerContract->delete();

        return response()->json(['message' => 'CustomerContract deleted.']);
    }

    /**
     * Toggle publish status.
     */
    public function publish(CustomerContract $customerContract): JsonResponse
    {
        $customerContract->update(['publish' => !$customerContract->publish]);

        return response()->json($customerContract);
    }

    /**
     * Reorder customerContracts.
     */
    public function sort(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'orderedIds'   => ['required', 'array'],
            'orderedIds.*' => ['required', 'string'],
        ]);

        foreach ($validated['orderedIds'] as $index => $id) {
            CustomerContract::where('id', $id)->update(['sort' => $index]);
        }

        return response()->json(['message' => 'Reordered successfully.']);
    }
}
