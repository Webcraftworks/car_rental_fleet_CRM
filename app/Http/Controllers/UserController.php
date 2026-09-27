<?php

namespace App\Http\Controllers;

use App\Http\Requests\User\StoreUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Users listing page.
     */
    public function index(Request $request): View
    {
        abort_unless(
            $request->user()->can('permission', 'users.view'),
            403
        );

        $roles = Role::query()
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('users.index', compact('roles'));
    }

    /**
     * AJAX users list.
     */
    public function list(Request $request): JsonResponse
    {
        abort_unless(
            $request->user()->can('permission', 'users.view'),
            403
        );

        $query = User::query()
            ->with([
                'roles:id,name',
            ])
            ->select([
                'id',
                'name',
                'email',
                'status',
                'created_at',
            ]);

        /*
        |--------------------------------------------------------------------------
        | Search
        |--------------------------------------------------------------------------
        */

        $search = trim((string) $request->input('search'));

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhereHas('roles', function ($roleQuery) use ($search) {
                        $roleQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        /*
        |--------------------------------------------------------------------------
        | Status Filter
        |--------------------------------------------------------------------------
        */

        $status = $request->input('status');

        if (in_array($status, ['active', 'inactive'], true)) {
            $query->where('status', $status);
        }

        /*
        |--------------------------------------------------------------------------
        | Role Filter
        |--------------------------------------------------------------------------
        */

        $roleId = $request->input('role_id');

        if ($roleId !== null && $roleId !== '') {
            $query->whereHas('roles', function ($roleQuery) use ($roleId) {
                $roleQuery->where('roles.id', $roleId);
            });
        }

        /*
        |--------------------------------------------------------------------------
        | Pagination
        |--------------------------------------------------------------------------
        */

        $perPage = (int) $request->input('per_page', 10);

        if (! in_array($perPage, [10, 25, 50], true)) {
            $perPage = 10;
        }

        $users = $query
            ->latest('id')
            ->paginate($perPage)
            ->withQueryString();

        return response()->json([
            'success' => true,
            'html' => view('users.partials.table', compact('users'))->render(),
            'pagination' => view('users.partials.pagination', compact('users'))->render(),
            'meta' => [
                'current_page' => $users->currentPage(),
                'last_page' => $users->lastPage(),
                'total' => $users->total(),
            ],
        ]);
    }

    /**
     * Create form.
     */
    public function create(Request $request): View
    {
        abort_unless(
            $request->user()->can('permission', 'users.create'),
            403
        );

        $canAssignRoles = $request->user()->can('permission', 'roles.manage');
        $roles = $canAssignRoles
            ? Role::query()->where('status', 'active')->orderBy('name')->get(['id', 'name'])
            : collect();

        return view('users.form', [
            'user' => null,
            'roles' => $roles,
            'canAssignRoles' => $canAssignRoles,
            'isEdit' => false,
        ]);
    }

    /**
     * Store user.
     */
    public function store(StoreUserRequest $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();

        $user = DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'status' => $validated['status'],
            ]);

            if (isset($validated['role_id'])) {
                $user->roles()->sync([$validated['role_id']]);
            }

            return $user;
        });

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'User created successfully.',
                'user_id' => $user->id,
            ], 201);
        }

        return redirect()
            ->route('users.index')
            ->with('success', 'User created successfully.');
    }

    /**
     * Edit form.
     */
    public function edit(Request $request, User $user): View
    {
        abort_unless(
            $request->user()->can('permission', 'users.edit'),
            403
        );

        $canAssignRoles = $request->user()->can('permission', 'roles.manage');
        $roles = $canAssignRoles
            ? Role::query()->where('status', 'active')->orderBy('name')->get(['id', 'name'])
            : collect();

        $user->load('roles:id,name');

        return view('users.form', [
            'user' => $user,
            'roles' => $roles,
            'canAssignRoles' => $canAssignRoles,
            'isEdit' => true,
        ]);
    }

    /**
     * Update user.
     */
    public function update(
        UpdateUserRequest $request,
        User $user
    ): JsonResponse|RedirectResponse {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $user) {
            $data = [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'status' => $validated['status'],
            ];

            if (! empty($validated['password'])) {
                $data['password'] = $validated['password'];
            }

            $user->update($data);

            if (isset($validated['role_id'])) {
                $user->roles()->sync([$validated['role_id']]);
            }
        });

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'User updated successfully.',
            ]);
        }

        return redirect()
            ->route('users.index')
            ->with('success', 'User updated successfully.');
    }

    /**
     * Delete user.
     */
    public function destroy(
        Request $request,
        User $user
    ): JsonResponse {
        abort_unless(
            $request->user()->can('permission', 'users.delete'),
            403
        );

        /*
        |--------------------------------------------------------------------------
        | Prevent deleting currently logged-in admin/user.
        |--------------------------------------------------------------------------
        */

        if ($request->user()->id === $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot delete your own account.',
            ], 422);
        }

        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'User deleted successfully.',
            'user_id' => $user->id,
        ]);
    }

    /**
     * Change user status.
     */
    public function status(Request $request, User $user): JsonResponse
    {
        abort_unless(
            $request->user()->can('permission', 'users.edit'),
            403
        );

        $validated = $request->validate([
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        $user->update([
            'status' => $validated['status'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'User status updated successfully.',
        ]);
    }
}
