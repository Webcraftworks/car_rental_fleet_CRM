<?php

namespace App\Http\Controllers;

use App\Http\Requests\Owner\StoreOwnerRequest;
use App\Http\Requests\Owner\UpdateOwnerRequest;
use App\Models\Owner;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OwnerController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless(
            $request->user()->can('permission', 'owners.view'),
            403
        );

        return view('owners.index');
    }

    public function list(Request $request): JsonResponse
    {
        abort_unless(
            $request->user()->can('permission', 'owners.view'),
            403
        );

        $query = Owner::query();

        $search = trim((string) $request->input('search', ''));

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('registration_number', 'like', "%{$search}%");
            });
        }

        $status = $request->input('status');

        if (in_array($status, ['active', 'inactive'], true)) {
            $query->where('status', $status);
        }

        $agreementState = $request->input('agreement_state');

        if (in_array($agreementState, ['active', 'expired', 'pending'], true)) {
            $query->where('agreement_state', $agreementState);
        }

        $perPage = (int) $request->input('per_page', 10);

        if (! in_array($perPage, [10, 25, 50], true)) {
            $perPage = 10;
        }

        $owners = $query
            ->latest('id')
            ->paginate($perPage)
            ->withQueryString();

        return response()->json([
            'success' => true,
            'html' => view('owners.partials.table', compact('owners'))->render(),
            'pagination' => view('owners.partials.pagination', compact('owners'))->render(),
            'meta' => [
                'current_page' => $owners->currentPage(),
                'last_page' => $owners->lastPage(),
                'total' => $owners->total(),
            ],
        ]);
    }

    public function create(Request $request): View
    {
        abort_unless(
            $request->user()->can('permission', 'owners.create'),
            403
        );

        return view('owners.form', [
            'owner' => null,
            'isEdit' => false,
        ]);
    }

    public function show(Request $request, Owner $owner): View
    {
        abort_unless(
            $request->user()->can('permission', 'owners.view'),
            403
        );

        return view('owners.show', compact('owner'));
    }

    public function store(StoreOwnerRequest $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validated();

        $owner = Owner::create($validated);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Owner created successfully.',
                'owner_id' => $owner->id,
            ], 201);
        }

        return redirect()
            ->route('owners.index')
            ->with('success', 'Owner created successfully.');
    }

    public function edit(Request $request, Owner $owner): View
    {
        abort_unless(
            $request->user()->can('permission', 'owners.edit'),
            403
        );

        return view('owners.form', [
            'owner' => $owner,
            'isEdit' => true,
        ]);
    }

    public function update(UpdateOwnerRequest $request, Owner $owner): RedirectResponse|JsonResponse
    {
        $validated = $request->validated();

        $owner->update($validated);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Owner updated successfully.',
            ]);
        }

        return redirect()
            ->route('owners.index')
            ->with('success', 'Owner updated successfully.');
    }

    public function destroy(Request $request, Owner $owner): JsonResponse
    {
        abort_unless(
            $request->user()->can('permission', 'owners.delete'),
            403
        );

        $owner->delete();

        return response()->json([
            'success' => true,
            'message' => 'Owner deleted successfully.',
            'owner_id' => $owner->id,
        ]);
    }

    public function status(Request $request, Owner $owner): JsonResponse
    {
        abort_unless(
            $request->user()->can('permission', 'owners.edit'),
            403
        );

        $validated = $request->validate([
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        $owner->update([
            'status' => $validated['status'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Owner status updated successfully.',
        ]);
    }
}
