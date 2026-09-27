<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RoleController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorizeRoleManagement($request);
        $roles = Role::query()->withCount(['users', 'permissions'])->orderBy('name')->get();
        return view('roles.index', compact('roles'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeRoleManagement($request);
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['required', 'string', 'max:120', 'alpha_dash:ascii', 'unique:roles,slug'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);
        abort_if(in_array($validated['slug'], ['admin', 'super-admin'], true), 422, 'System role identifiers are reserved.');

        Role::query()->create($validated + ['status' => 'active']);
        return redirect()->route('roles.index')->with('success', 'Role created. Assign permissions from its edit page.');
    }

    public function edit(Request $request, Role $role): View
    {
        $this->authorizeRoleManagement($request);
        $role->load('permissions:id,name,slug,module');
        $permissions = Permission::query()->where('status', 'active')->orderBy('module')->orderBy('name')->get()->groupBy('module');
        return view('roles.edit', compact('role', 'permissions'));
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        $this->authorizeRoleManagement($request);
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'permission_ids' => ['nullable', 'array'],
            'permission_ids.*' => ['integer', 'distinct', Rule::exists('permissions', 'id')->where('status', 'active')],
        ]);
        $permissionIds = $validated['permission_ids'] ?? [];
        $protectedIds = Permission::query()->whereIn('slug', ['roles.manage', 'permissions.manage'])->pluck('id')->all();

        if ($role->slug !== 'super-admin' && array_intersect($permissionIds, $protectedIds) !== []) {
            return back()->withErrors(['permission_ids' => 'Only the super administrator role can receive role-management permissions.'])->withInput();
        }
        if ($role->slug === 'super-admin') {
            $permissionIds = array_values(array_unique(array_merge($permissionIds, $protectedIds)));
        }
        if ($role->slug === 'super-admin' && $validated['status'] !== 'active') {
            return back()->withErrors(['status' => 'The super administrator role must remain active.'])->withInput();
        }

        DB::transaction(function () use ($role, $validated, $permissionIds) {
            $role->update([
                'name' => $role->slug === 'super-admin' ? 'Super Administrator' : $validated['name'],
                'description' => $validated['description'] ?? null,
                'status' => $role->slug === 'super-admin' ? 'active' : $validated['status'],
            ]);
            $role->permissions()->sync($permissionIds);
        });

        return redirect()->route('roles.index')->with('success', 'Role permissions updated.');
    }

    public function destroy(Request $request, Role $role): RedirectResponse
    {
        $this->authorizeRoleManagement($request);
        abort_if(in_array($role->slug, ['admin', 'super-admin'], true), 422, 'System roles cannot be deleted.');
        if ($role->users()->exists()) {
            return back()->with('error', 'Reassign this role’s users before deleting it.');
        }
        $role->delete();
        return redirect()->route('roles.index')->with('success', 'Role deleted.');
    }

    private function authorizeRoleManagement(Request $request): void
    {
        abort_unless($request->user()->can('permission', 'roles.manage'), 403);
    }
}
