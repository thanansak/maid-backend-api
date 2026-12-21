<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\Bank;

class BankController extends Controller
{
    /**
     * List all banks.
     */
    public function index(): JsonResponse
    {
        $banks = Bank::orderBy('sort')
            ->get(['id', 'title_en','title_th', 'sort', 'publish'])
            ->map(fn($bank) => [
                ...$bank->toArray(),
                'logo_url' => $bank->getFirstMediaUrl('bank', 'preview') ?: null,
            ]);

        return response()->json($banks);
    }

    /**
     * Create or update a bank.
     */
    public function store(Request $request): JsonResponse
    {
        $bank = Bank::findOrNew($request->id);

        $validated = $request->validate([
            'title_en' => ['required', 'string', 'max:50', 'unique:banks,title_en,' . $bank->id],
            'title_th' => ['required', 'string', 'max:50', 'unique:banks,title_th,' . $bank->id],
            'logo'     => ['nullable', 'string'],
        ]);

        $bank->title_en = $validated['title_en'];
        $bank->title_th = $validated['title_th'];

        if ($bank->save()) {
            // Handle logo upload (base64)
            if (!empty($validated['logo'])) {
                $bank->clearMediaCollection('bank');
                $this->uploadMediaFile($bank, 'bank', [
                    'data'      => $validated['logo'],
                    'file_name' => 'logo.jpg',
                ]);
            }

            return response()->json([
                ...$bank->toArray(),
                'logo_url' => $bank->getFirstMediaUrl('bank', 'preview') ?: null,
            ], $bank->wasRecentlyCreated ? 201 : 200);
        }

        return response()->json(['message' => 'บันทึกข้อมูลไม่สำเร็จ'], 500);
    }

    /**
     * Delete a bank.
     */
    public function destroy(Bank $bank): JsonResponse
    {
        $bank->delete();

        return response()->json(['message' => 'Bank deleted.']);
    }

    /**
     * Toggle publish status.
     */
    public function publish(Bank $bank): JsonResponse
    {
        $bank->update(['publish' => !$bank->publish]);

        return response()->json($bank);
    }

    /**
     * Reorder banks.
     */
    public function sort(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'orderedIds'   => ['required', 'array'],
            'orderedIds.*' => ['required', 'string'],
        ]);

        foreach ($validated['orderedIds'] as $index => $id) {
            Bank::where('id', $id)->update(['sort' => $index]);
        }

        return response()->json(['message' => 'Reordered successfully.']);
    }
}

