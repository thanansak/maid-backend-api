<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\CustomerProperty;
use App\Models\WorkAssignment;

class CustomerPropertyController extends Controller
{
    /**
     * Format a property for API response.
     */
    private function formatProperty(CustomerProperty $property): array
    {
        $wa = $property->workAssignment;

        return [
            ...$property->toArray(),
            'logo_url'         => $property->getFirstMediaUrl('logo_property', 'preview') ?: null,
            'supervisor_wage'  => $wa?->supervisor_wage,
            'employee_wage'    => $wa?->employee_wage,
            'headcount'        => $wa?->headcount,
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $customerProperties = CustomerProperty::with('workAssignment')
            ->get([
                'id', 'project_name', 'house_no', 'village', 'building', 'alley', 'road',
                'sub_district', 'district', 'province', 'zip_code',
                'customer_id', 'sort', 'publish',
            ])
            ->map(fn($p) => $this->formatProperty($p));

        return response()->json($customerProperties);
    }

    /**
     * Get a single customerProperty.
     */
    public function show(CustomerProperty $customerProperty): JsonResponse
    {
        $customerProperty->load('workAssignment');
        return response()->json($this->formatProperty($customerProperty));
    }

    /**
     * Create or update a customerProperty.
     */
    public function store(Request $request): JsonResponse
    {
        $customerProperty = CustomerProperty::findOrNew($request->id);

        $request->validate([
            'project_name'    => ['nullable', 'string', 'max:255'],
            'house_no'        => ['nullable', 'string', 'max:255'],
            'village'         => ['nullable', 'string', 'max:255'],
            'building'        => ['nullable', 'string', 'max:255'],
            'alley'           => ['nullable', 'string', 'max:255'],
            'road'            => ['nullable', 'string', 'max:255'],
            'sub_district'    => ['nullable', 'string', 'max:255'],
            'district'        => ['nullable', 'string', 'max:255'],
            'province'        => ['nullable', 'string', 'max:255'],
            'zip_code'        => ['nullable', 'string', 'max:10'],
            'customer_id'     => ['required', 'string'],
            'logo'            => ['nullable', 'string'],
            'supervisor_wage' => ['nullable', 'numeric'],
            'employee_wage'   => ['nullable', 'numeric'],
            'headcount'       => ['nullable', 'integer'],
        ]);

        $customerProperty->project_name  = $request->project_name;
        $customerProperty->house_no      = $request->house_no;
        $customerProperty->village       = $request->village;
        $customerProperty->building      = $request->building;
        $customerProperty->alley         = $request->alley;
        $customerProperty->road          = $request->road;
        $customerProperty->sub_district  = $request->sub_district;
        $customerProperty->district      = $request->district;
        $customerProperty->province      = $request->province;
        $customerProperty->zip_code      = $request->zip_code;
        $customerProperty->customer_id   = $request->customer_id;

        if ($customerProperty->save()) {
            // Handle logo upload (base64)
            if (!empty($request->logo)) {
                $customerProperty->clearMediaCollection('logo_property');
                $this->uploadMediaFile($customerProperty, 'logo_property', [
                    'data'      => $request->logo,
                    'file_name' => 'logo.jpg',
                ]);
            }

            // Auto-create/update WorkAssignment
            WorkAssignment::updateOrCreate(
                ['property_id' => $customerProperty->id],
                [
                    'supervisor_wage' => $request->supervisor_wage,
                    'employee_wage'   => $request->employee_wage,
                    'headcount'       => $request->headcount,
                ]
            );

            $customerProperty->load('workAssignment');

            return response()->json(
                $this->formatProperty($customerProperty),
                $customerProperty->wasRecentlyCreated ? 201 : 200
            );
        }

        return response()->json(['message' => 'บันทึกข้อมูลไม่สำเร็จ'], 500);
    }

    /**
     * Delete a customerProperty.
     */
    public function destroy(CustomerProperty $customerProperty): JsonResponse
    {
        // Also delete linked WorkAssignment
        $customerProperty->workAssignment?->delete();
        $customerProperty->delete();

        return response()->json(['message' => 'CustomerProperty deleted.']);
    }

    /**
     * Toggle publish status.
     */
    public function publish(CustomerProperty $customerProperty): JsonResponse
    {
        $customerProperty->update(['publish' => !$customerProperty->publish]);

        return response()->json($customerProperty);
    }

    /**
     * Reorder customerProperties.
     */
    public function sort(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'orderedIds'   => ['required', 'array'],
            'orderedIds.*' => ['required', 'string'],
        ]);

        foreach ($validated['orderedIds'] as $index => $id) {
            CustomerProperty::where('id', $id)->update(['sort' => $index]);
        }

        return response()->json(['message' => 'Reordered successfully.']);
    }
}
