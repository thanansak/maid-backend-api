<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    /**
     * Update the authenticated user's profile information.
     */
    public function update(Request $request): JsonResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', Rule::unique('users', 'username')->ignore($user->id)],
            'email'    => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
        ]);

        $user->update($validated);

        return response()->json($user->fresh());
    }

    /**
     * Update the authenticated user's avatar (base64).
     */
    public function updateAvatar(Request $request): JsonResponse
    {
        $request->validate([
            'avatar' => ['required', 'string'],
        ]);

        $user = $request->user();

        // Clear old avatar
        $user->clearMediaCollection('profile');

        // Use base Controller's shared upload method
        $this->uploadMediaFile($user, 'profile', [
            'data'      => $request->input('avatar'),
            'file_name' => 'avatar.jpg',
        ]);

        return response()->json([
            'message'    => 'อัปเดตรูปโปรไฟล์สำเร็จ',
            'avatar_url' => $user->getFirstMediaUrl('profile', 'preview'),
        ]);
    }

    /**
     * Change the authenticated user's password.
     */
    public function changePassword(Request $request): JsonResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'new_password'     => ['required', 'confirmed', Password::defaults()],
        ]);

        if (!Hash::check($validated['current_password'], $user->password)) {
            return response()->json([
                'message' => 'รหัสผ่านเดิมไม่ถูกต้อง',
                'errors'  => [
                    'current_password' => ['รหัสผ่านเดิมไม่ถูกต้อง'],
                ],
            ], 422);
        }

        $user->update([
            'password' => Hash::make($validated['new_password']),
        ]);

        return response()->json(['message' => 'เปลี่ยนรหัสผ่านสำเร็จ']);
    }
}
