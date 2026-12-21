<?php

namespace App\Http\Controllers;

use App\Helpers\RoleHierarchy;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    /**
     * List all roles with their permissions.
     * Filtered by current user's role hierarchy.
     */
    public function index(Request $request): JsonResponse
    {
        $visibleRoles = RoleHierarchy::getVisibleRoles($request->user());

        $roles = Role::with('permissions:id,name')
            ->whereIn('name', $visibleRoles)
            ->orderBy('name')
            ->get()
            ->map(fn($role) => [
                'id'          => $role->id,
                'name'        => $role->name,
                'description' => $role->description,
                'guard_name'  => $role->guard_name,
                'permissions' => $role->permissions->pluck('name'),
            ]);

        return response()->json($roles);
    }

    /**
     * Create a new role.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'unique:roles,name'],
            'description' => ['nullable', 'string', 'max:255'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ]);

        $role = Role::create([
            'name'        => $validated['name'],
            'description' => $validated['description'] ?? null,
            'guard_name'  => 'web',
        ]);

        if (!empty($validated['permissions'])) {
            $role->syncPermissions($validated['permissions']);
        }

        return response()->json([
            'id'          => $role->id,
            'name'        => $role->name,
            'description' => $role->description,
            'guard_name'  => $role->guard_name,
            'permissions' => $role->permissions->pluck('name'),
        ], 201);
    }

    /**
     * Update an existing role.
     * Guard: cannot edit your own role's permissions.
     */
    public function update(Request $request, Role $role): JsonResponse
    {
        // Guard 1: ห้ามแก้ role ที่ตัวเองเป็นอยู่
        if ($request->user()->hasRole($role->name)) {
            return response()->json([
                'message' => 'ไม่สามารถแก้ไข Role ของตัวเองได้',
            ], 403);
        }

        $validated = $request->validate([
            'name'        => ['required', 'string', "unique:roles,name,{$role->id}"],
            'description' => ['nullable', 'string', 'max:255'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ]);

        $role->update([
            'name'        => $validated['name'],
            'description' => $validated['description'] ?? null,
        ]);

        $role->syncPermissions($validated['permissions'] ?? []);

        return response()->json([
            'id'          => $role->id,
            'name'        => $role->name,
            'description' => $role->description,
            'guard_name'  => $role->guard_name,
            'permissions' => $role->permissions->pluck('name'),
        ]);
    }

    /**
     * Delete a role.
     * Guard: cannot delete a role that has users assigned.
     */
    public function destroy(Role $role): JsonResponse
    {
        // Guard 4: ห้ามลบ role ที่มี users อยู่
        if ($role->users()->count() > 0) {
            return response()->json([
                'message' => 'ไม่สามารถลบ Role ที่มีผู้ใช้งานอยู่ได้',
            ], 422);
        }

        $role->delete();

        return response()->json(['message' => 'Role deleted.']);
    }
}
