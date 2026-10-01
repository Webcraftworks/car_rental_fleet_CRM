<?php

namespace App\Http\Controllers;

use App\Http\Requests\Owner\StoreOwnerRequest;
use App\Http\Requests\Owner\UpdateOwnerRequest;
use App\Models\Owner;
use Illuminate\Http\UploadedFile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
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

        $query = Owner::query()
            ->select([
                'id', 'name', 'owner_series', 'email', 'phone', 'agreement_state',
                'monthly_payout', 'status',
            ])
            ->withCount('vehicles');

        $search = trim((string) $request->input('search', ''));

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('owner_series', 'like', "%{$search}%");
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
            'ownerSeries' => $this->ownerSeriesForId((int) Owner::withTrashed()->max('id') + 1),
            'isEdit' => false,
        ]);
    }

    public function show(Request $request, Owner $owner): View
    {
        abort_unless(
            $request->user()->can('permission', 'owners.view'),
            403
        );

        $owner->load(['images', 'agreements.payments']);

        return view('owners.show', compact('owner'));
    }

    public function store(StoreOwnerRequest $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validated();
        $images = $validated['images'] ?? [];
        unset($validated['images']);

        $owner = DB::transaction(function () use ($validated, $images) {
            $owner = Owner::create(array_merge($validated, [
                'owner_series' => null,
                'status' => $validated['status'] ?? 'active',
                'agreement_state' => $validated['agreement_state'] ?? 'pending',
                'monthly_payout' => $validated['monthly_payout'] ?? 0,
                'kyc_status' => $validated['kyc_status'] ?? 'pending',
            ]));

            $owner->update([
                'owner_series' => $this->ownerSeriesForId($owner->id),
            ]);

            $this->storeImages($owner, $images);

            return $owner;
        });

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

        $owner->load('images');

        return view('owners.form', [
            'owner' => $owner,
            'isEdit' => true,
        ]);
    }

    public function update(UpdateOwnerRequest $request, Owner $owner): RedirectResponse|JsonResponse
    {
        $validated = $request->validated();
        $images = $validated['images'] ?? [];
        $deleteImageIds = $validated['delete_images'] ?? [];
        unset($validated['images']);
        unset($validated['delete_images']);

        DB::transaction(function () use ($owner, $validated, $images, $deleteImageIds) {
            $owner->update(array_merge($validated, [
                'status' => $validated['status'] ?? $owner->status ?? 'active',
                'agreement_state' => $validated['agreement_state'] ?? $owner->agreement_state ?? 'pending',
                'monthly_payout' => $validated['monthly_payout'] ?? $owner->monthly_payout ?? 0,
                'kyc_status' => $validated['kyc_status'] ?? $owner->kyc_status ?? 'pending',
            ]));

            $this->deleteImages($owner, $deleteImageIds);
            $this->storeImages($owner, $images);
        });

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

    private function ownerSeriesForId(int $ownerId): string
    {
        $series = $ownerId;

        do {
            $ownerSeries = sprintf('OWN-%s-%03d', now()->year, $series++);
        } while (Owner::withTrashed()->where('owner_series', $ownerSeries)->exists());

        return $ownerSeries;
    }

    /** @param array<int, UploadedFile> $images */
    private function storeImages(Owner $owner, array $images): void
    {
        foreach ($images as $image) {
            $path = $image->store('owners/'.$owner->id, 'public');
            if ($path === false) {
                throw new \RuntimeException('Unable to store owner photo.');
            }

            $owner->images()->create([
                'path' => $path,
                'original_name' => $image->getClientOriginalName(),
            ]);
        }
    }

    /** @param array<int, int|string> $imageIds */
    private function deleteImages(Owner $owner, array $imageIds): void
    {
        if ($imageIds === []) {
            return;
        }

        $paths = $owner->images()->whereKey($imageIds)->pluck('path')->all();
        $owner->images()->whereKey($imageIds)->delete();

        DB::afterCommit(fn () => Storage::disk('public')->delete($paths));
    }
}
