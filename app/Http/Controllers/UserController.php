<?php

namespace App\Http\Controllers;

use App\Helpers\RoleHierarchy;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    /**
     * List all users with their roles.
     * Guard 5: hide users with roles above current user's level.
     */
    public function index(Request $request): JsonResponse
    {
        $visibleRoles = RoleHierarchy::getVisibleRoles($request->user());

        $users = User::with('roles:id,name')
            ->whereHas('roles', function ($query) use ($visibleRoles) {
                $query->whereIn('name', $visibleRoles);
            })
            ->orderBy('name')
            ->get()
            ->map(fn($user) => $this->formatUser($user));

        return response()->json($users);
    }

    /**
     * Create a new user.
     * Guard 2: can only assign roles at same level or below.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users,username'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', Password::defaults()],
            'role'     => ['nullable', 'string', 'exists:roles,name'],
            'avatar'   => ['nullable', 'string'],
        ]);

        // Guard 2: ตรวจสอบสิทธิ์ในการ assign role
        if (!empty($validated['role']) && !RoleHierarchy::canAssignRole($request->user(), $validated['role'])) {
            return response()->json([
                'message' => 'ไม่สามารถกำหนด Role ที่สูงกว่าตัวเองได้',
            ], 403);
        }

        $user = User::create([
            'name'     => $validated['name'],
            'username' => $validated['username'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        if (!empty($validated['role'])) {
            $user->assignRole($validated['role']);
        }

        // Upload avatar if provided
        if (!empty($validated['avatar'])) {
            $user->clearMediaCollection('profile');
            $this->uploadMediaFile($user, 'profile', [
                'data'      => $validated['avatar'],
                'file_name' => 'avatar.jpg',
            ]);
        }

        return response()->json($this->formatUser($user), 201);
    }

    /**
     * Update an existing user.
     * Guard 2: can only assign roles at same level or below.
     * Guard 3: cannot change own role.
     */
    public function update(Request $request, User $user): JsonResponse
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', Rule::unique('users', 'username')->ignore($user->id)],
            'email'    => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', Password::defaults()],
            'role'     => ['nullable', 'string', 'exists:roles,name'],
            'avatar'   => ['nullable', 'string'],
        ]);

        // Guard 4: ห้ามแก้ email ตัวเองในหน้าจัดการผู้ใช้งาน (ให้ไปแก้ที่โปรไฟล์)
        $isSelf = $request->user()->id === $user->id;

        $user->update([
            'name'     => $validated['name'],
            'username' => $validated['username'],
            ...($isSelf ? [] : ['email' => $validated['email']]),
            ...(
                !empty($validated['password'])
                ? ['password' => Hash::make($validated['password'])]
                : []
            ),
        ]);

        if (!$isSelf) {
            // Guard 2: ตรวจสอบสิทธิ์ในการ assign role
            if (!empty($validated['role']) && !RoleHierarchy::canAssignRole($request->user(), $validated['role'])) {
                return response()->json([
                    'message' => 'ไม่สามารถกำหนด Role ที่สูงกว่าตัวเองได้',
                ], 403);
            }

            $user->syncRoles($validated['role'] ?? []);
        }

        // Upload avatar if provided
        if (!empty($validated['avatar'])) {
            $user->clearMediaCollection('profile');
            $this->uploadMediaFile($user, 'profile', [
                'data'      => $validated['avatar'],
                'file_name' => 'avatar.jpg',
            ]);
        }

        return response()->json($this->formatUser($user));
    }

    /**
     * Delete a user.
     */
    public function destroy(User $user): JsonResponse
    {
        $user->delete();

        return response()->json(['message' => 'User deleted.']);
    }

    /**
     * Upload or replace user avatar.
     */
    public function uploadAvatar(Request $request, User $user): JsonResponse
    {
        $request->validate([
            'avatar' => ['required', 'image', 'max:2048'],
        ]);

        $file = $request->file('avatar');
        $extension = $file->guessExtension() ?: 'jpg';

        $user->clearMediaCollection('profile');
        $user->addMediaFromRequest('avatar')
            ->usingFileName("avatar.{$extension}")
            ->toMediaCollection('profile');

        return response()->json([
            'avatar_url' => $user->getFirstMediaUrl('profile', 'preview'),
        ]);
    }

    /**
     * Delete user avatar.
     */
    public function deleteAvatar(User $user): JsonResponse
    {
        $user->clearMediaCollection('profile');

        return response()->json(null, 204);
    }

    /**
     * Format user data for API response (reusable).
     */
    private function formatUser(User $user): array
    {
        return [
            'id'         => $user->id,
            'name'       => $user->name,
            'username'   => $user->username,
            'email'      => $user->email,
            'role'       => $user->roles->first()?->name ?? '—',
            'avatar_url' => $user->getFirstMediaUrl('profile', 'preview') ?: null,
            'created_at' => $user->created_at->toDateTimeString(),
        ];
    }
}
