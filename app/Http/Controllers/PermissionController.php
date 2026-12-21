<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller
{
    /**
     * List all permissions.
     */
    public function index(): JsonResponse
    {
        $permissions = Permission::orderBy('group')
            ->orderBy('name')
            ->get(['id', 'name', 'description', 'group', 'group_label', 'guard_name']);

        return response()->json($permissions);
    }

    /**
     * Batch-create permissions for a group.
     */
    public function batchStore(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'group'       => ['required', 'string', 'max:100'],
            'group_label' => ['required', 'string', 'max:100'],
            'actions'     => ['required', 'array', 'min:1'],
            'actions.*'   => ['required', 'string', 'in:view,create,edit,delete'],
        ]);

        $descriptionMap = [
            'view'   => 'ดูข้อมูล',
            'create' => 'เพิ่มข้อมูล',
            'edit'   => 'แก้ไขข้อมูล',
            'delete' => 'ลบข้อมูล',
        ];

        $created = [];
        foreach ($validated['actions'] as $action) {
            $name = "{$validated['group']}.{$action}";

            // Skip if already exists
            if (Permission::where('name', $name)->exists()) {
                continue;
            }

            $created[] = Permission::create([
                'name'        => $name,
                'description' => $descriptionMap[$action],
                'group'       => $validated['group'],
                'group_label' => $validated['group_label'],
                'guard_name'  => 'web',
            ]);
        }

        return response()->json($created, 201);
    }

    /**
     * Update an existing permission.
     */
    public function update(Request $request, Permission $permission): JsonResponse
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', "unique:permissions,name,{$permission->id}"],
            'description' => ['nullable', 'string', 'max:255'],
            'group'       => ['nullable', 'string', 'max:100'],
            'group_label' => ['nullable', 'string', 'max:100'],
        ]);

        $permission->update($validated);

        return response()->json($permission);
    }

    /**
     * Delete a permission.
     */
    public function destroy(Permission $permission): JsonResponse
    {
        $permission->delete();

        return response()->json(['message' => 'Permission deleted.']);
    }
}
