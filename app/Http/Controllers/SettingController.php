<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\SocialSecurityContribution;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    /**
     * Get all settings as key-value object + media URLs.
     */
    public function index(): JsonResponse
    {
        $settings = Setting::allAsArray();

        // Remove internal _media key from output
        unset($settings['_media']);

        // Append media URLs from the media holder
        $holder = Setting::mediaHolder();
        $settings['logo_url']     = $holder->getFirstMediaUrl('logo', 'preview') ?: null;
        $settings['favicon_url']  = $holder->getFirstMediaUrl('favicon') ?: null;
        $settings['og_image_url'] = $holder->getFirstMediaUrl('og_image', 'preview') ?: null;

        return response()->json($settings);
    }

    /**
     * Update text-based settings (bulk).
     */
    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'site_title'       => 'nullable|string|max:255',
            'site_description' => 'nullable|string|max:500',
            'og_title'         => 'nullable|string|max:255',
            'og_description'   => 'nullable|string|max:500',
            'company_tax_id'   => 'nullable|string|max:50',
            'company_address'  => 'nullable|string|max:500',
            'company_phone'    => 'nullable|string|max:50',
            'company_hotline'  => 'nullable|string|max:50',
            'company_line'     => 'nullable|string|max:100',
        ]);

        foreach ($validated as $key => $value) {
            Setting::set($key, $value);
        }

        return response()->json([
            'message' => 'Settings updated successfully.',
        ]);
    }

    /**
     * Upload logo image.
     */
    public function uploadLogo(Request $request): JsonResponse
    {
        return $this->handleMediaUpload($request, 'logo');
    }

    /**
     * Upload favicon image.
     */
    public function uploadFavicon(Request $request): JsonResponse
    {
        return $this->handleMediaUpload($request, 'favicon');
    }

    /**
     * Upload OG image.
     */
    public function uploadOgImage(Request $request): JsonResponse
    {
        return $this->handleMediaUpload($request, 'og_image');
    }

    /**
     * Shared handler for media uploads.
     */
    private function handleMediaUpload(Request $request, string $collection): JsonResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'image', 'max:2048'],
        ]);

        $holder = Setting::mediaHolder();
        $holder->clearMediaCollection($collection);
        $holder->addMediaFromRequest('file')->toMediaCollection($collection);

        $url = $holder->getFirstMediaUrl($collection, 'preview') ?: $holder->getFirstMediaUrl($collection);

        return response()->json([
            'message' => 'Upload successful.',
            'url'     => $url,
        ]);
    }

    /**
     * Delete logo image.
     */
    public function deleteLogo(): JsonResponse
    {
        return $this->handleMediaDelete('logo');
    }

    /**
     * Delete favicon image.
     */
    public function deleteFavicon(): JsonResponse
    {
        return $this->handleMediaDelete('favicon');
    }

    /**
     * Delete OG image.
     */
    public function deleteOgImage(): JsonResponse
    {
        return $this->handleMediaDelete('og_image');
    }

    /**
     * Shared handler for media deletion.
     */
    private function handleMediaDelete(string $collection): JsonResponse
    {
        $holder = Setting::mediaHolder();
        $holder->clearMediaCollection($collection);

        return response()->json([
            'message' => 'Deleted successfully.',
        ]);
    }

    // ============================================================
    // Social Security Contributions (CRUD)
    // ============================================================

    /**
     * List all social security contribution tiers.
     */
    public function socialSecurityIndex(): JsonResponse
    {
        $contributions = SocialSecurityContribution::orderBy('sort')
            ->get([
                'id', 'salary_start', 'salary_end', 'type',
                'percentage', 'fixed_amount', 'sort', 'publish',
            ]);

        return response()->json($contributions);
    }

    /**
     * Create or update a social security contribution tier.
     */
    public function socialSecurityStore(Request $request): JsonResponse
    {
        $contribution = SocialSecurityContribution::findOrNew($request->id);

        $request->validate([
            'salary_start' => ['required', 'numeric', 'min:0'],
            'salary_end'   => ['required', 'numeric', 'min:0'],
            'type'         => ['required', 'boolean'],
            'percentage'   => ['nullable', 'numeric', 'min:0', 'max:100'],
            'fixed_amount' => ['nullable', 'numeric', 'min:0'],
        ]);

        $contribution->salary_start = $request->salary_start;
        $contribution->salary_end   = $request->salary_end;
        $contribution->type         = $request->type;
        $contribution->percentage   = $request->type ? $request->percentage : null;
        $contribution->fixed_amount = !$request->type ? $request->fixed_amount : null;

        if ($contribution->save()) {
            return response()->json($contribution, $contribution->wasRecentlyCreated ? 201 : 200);
        }

        return response()->json(['message' => 'บันทึกข้อมูลไม่สำเร็จ'], 500);
    }

    /**
     * Delete a social security contribution tier.
     */
    public function socialSecurityDestroy(SocialSecurityContribution $socialSecurityContribution): JsonResponse
    {
        $socialSecurityContribution->delete();

        return response()->json(['message' => 'ลบข้อมูลสำเร็จ']);
    }

    /**
     * Toggle publish status.
     */
    public function socialSecurityPublish(SocialSecurityContribution $socialSecurityContribution): JsonResponse
    {
        $socialSecurityContribution->update(['publish' => !$socialSecurityContribution->publish]);

        return response()->json($socialSecurityContribution);
    }

    /**
     * Reorder social security contribution tiers.
     */
    public function socialSecuritySort(Request $request): JsonResponse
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
