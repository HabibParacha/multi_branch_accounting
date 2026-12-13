<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionController extends Controller
{
    public function __construct()
    {
        // Roles are shared by all branches - only super admin changes them
        $this->middleware('role:super-admin');
        $this->middleware('permission:roles_permissions.view')->only(['show']);
        $this->middleware('permission:roles_permissions.update')->only(['edit', 'update']);
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        $roles = Role::where('name','!=','super-admin')->get();
        $roleNames = $roles->pluck('name')->toArray();

        $permissions = Permission::all();
        $groupedPermissions = [];

        foreach ($permissions as $permission) {
            $parts = explode('.', $permission->name);
            $moduleKey = implode('.', array_slice($parts, 0, -1)) ?: $parts[0];
            $groupedPermissions[$moduleKey][] = $permission;
        }

        $assignedMap = [];
        foreach ($roles as $role) {
            $assignedMap[$role->name] = $role->permissions->pluck('id')->toArray();
        }

        $formattedModules = [];
        foreach (array_keys($groupedPermissions) as $key) {
            $formattedModules[$key] = ucwords(str_replace(['.', '_'], ' ', $key));
        }

        return view('roles_permissions.show', compact(
            'groupedPermissions',
            'roleNames',
            'assignedMap',
            'formattedModules'
        ));
    }

   public function edit()
{
        $roles = Role::where('name','!=','super-admin')->get();
        $roleNames = $roles->pluck('name')->toArray();

        $permissions = Permission::all();
        $groupedPermissions = [];

        foreach ($permissions as $permission) {
            $parts = explode('.', $permission->name);
            $moduleKey = implode('.', array_slice($parts, 0, -1)) ?: $parts[0];

            $groupedPermissions[$moduleKey][] = $permission;
        }

        // Get assigned permissions
        $assignedMap = [];
        foreach ($roles as $role) {
            $assignedMap[$role->name] = $role->permissions->pluck('id')->toArray();
        }

        // Pre-format module names
        $formattedModules = [];
        foreach (array_keys($groupedPermissions) as $key) {
            $formattedModules[$key] = $this->formatModuleName($key);
        }

        return view('roles_permissions.edit', compact(
            'groupedPermissions', 
            'roleNames', 
            'assignedMap',
            'formattedModules'
        ));
    }

    public function update(Request $request)
    {
        $roleNames = collect(UserRole::cases())
            ->map(fn (UserRole $role) => $role->value)
            ->values()
            ->all();

        $validated = $request->validate([
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['array'],
            'permissions.*.*' => ['integer', 'exists:permissions,id'],
        ]);

        $roles = Role::query()
            ->whereIn('name', $roleNames)
            ->get()
            ->keyBy('name');

        foreach ($roleNames as $roleName) {
            $role = $roles->get($roleName);

            if (! $role) {
                continue;
            }

            $permissionIds = collect($validated['permissions'][$roleName] ?? [])
                ->map(fn ($id) => (int) $id)
                ->values();

            $permissions = Permission::query()
                ->whereIn('id', $permissionIds)
                ->get();

            $role->syncPermissions($permissions);
        }

        return redirect()
            ->back()
            ->with('success', 'Permissions updated successfully.');
    }

    // ==================== Helper Methods ====================

    // Helper Methods
    private function formatModuleName(string $moduleKey): string
    {
        $name = str_replace(['.', '_'], ' ', $moduleKey);
        return ucwords($name);
    }

    private function formatActionName(string $fullPermissionName, string $moduleKey): string
    {
        $actionPart = substr($fullPermissionName, strlen($moduleKey) + 1);
        $action = str_replace(['.', '_'], ' ', $actionPart);
        return ucwords(trim($action));
    }
}
