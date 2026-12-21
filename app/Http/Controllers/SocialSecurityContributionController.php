<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\SocialSecurityContribution;

class SocialSecurityContributionController extends Controller
{
    /**
     * Display a listing of social security contributions.
     */
    public function index(): JsonResponse
    {
        $contributions = SocialSecurityContribution::orderBy('sort')
            ->get([
                'id', 'salary_start', 'salary_end', 'type',
                'percentage', 'fixed_amount', 'sort', 'publish',
            ]);

        return response()->json($contributions);
    }

    /**
     * Get a single social security contribution.
     */
    public function show(SocialSecurityContribution $socialSecurityContribution): JsonResponse
    {
        return response()->json($socialSecurityContribution);
    }

    /**
     * Create or update a social security contribution.
     */
    public function store(Request $request): JsonResponse
    {
        $contribution = SocialSecurityContribution::findOrNew($request->id);

        $request->validate([
            'salary_start' => ['required', 'numeric', 'min:0'],
            'salary_end'   => ['required', 'numeric', 'min:0', 'gte:salary_start'],
            'type'         => ['required', 'boolean'],
            'percentage'   => ['nullable', 'numeric', 'min:0', 'max:100'],
            'fixed_amount' => ['nullable', 'numeric', 'min:0'],
        ]);

        $contribution->salary_start = $request->salary_start;
        $contribution->salary_end   = $request->salary_end;
        $contribution->type         = $request->type;
        $contribution->percentage   = $request->percentage;
        $contribution->fixed_amount = $request->fixed_amount;

        if ($contribution->save()) {
            return response()->json($contribution, $contribution->wasRecentlyCreated ? 201 : 200);
        }

        return response()->json(['message' => 'บันทึกข้อมูลไม่สำเร็จ'], 500);
    }

    /**
     * Delete a social security contribution.
     */
    public function destroy(SocialSecurityContribution $socialSecurityContribution): JsonResponse
    {
        $socialSecurityContribution->delete();

        return response()->json(['message' => 'ลบข้อมูลประกันสังคมสำเร็จ']);
    }

    /**
     * Toggle publish status.
     */
    public function publish(SocialSecurityContribution $socialSecurityContribution): JsonResponse
    {
        $socialSecurityContribution->update(['publish' => !$socialSecurityContribution->publish]);

        return response()->json($socialSecurityContribution);
    }

    /**
     * Reorder contributions by drag-and-drop.
     */
    public function sort(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'orderedIds'   => ['required', 'array'],
            'orderedIds.*' => ['required', 'string'],
        ]);

        foreach ($validated['orderedIds'] as $index => $id) {
            SocialSecurityContribution::where('id', $id)->update(['sort' => $index]);
        }

        return response()->json(['message' => 'Reordered successfully.']);
    }
}
