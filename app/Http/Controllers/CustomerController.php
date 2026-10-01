<?php

namespace App\Http\Controllers;

use App\Http\Requests\Customer\StoreCustomerRequest;
use App\Http\Requests\Customer\UpdateCustomerRequest;
use App\Models\Customer;
use App\Models\CustomerDocument;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->can('permission', 'customers.view'), 403);

        return view('customers.index');
    }

    public function list(Request $request): JsonResponse
    {
        abort_unless($request->user()->can('permission', 'customers.view'), 403);

        $query = Customer::query()
            ->select([
                'id', 'name', 'city', 'profile_photo_path', 'phone', 'email',
                'license_number', 'license_expires_at', 'status',
            ])
            ->withCount('documents');
        $search = trim((string) $request->input('search', ''));

        if ($search !== '') {
            $query->where(function ($customerQuery) use ($search) {
                $customerQuery->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('license_number', 'like', "%{$search}%");
            });
        }

        $status = $request->input('status');
        if (in_array($status, ['active', 'blocked', 'inactive'], true)) {
            $query->where('status', $status);
        }

        $perPage = (int) $request->input('per_page', 10);
        if (! in_array($perPage, [10, 25, 50], true)) {
            $perPage = 10;
        }

        $customers = $query->latest('id')->paginate($perPage)->withQueryString();

        return response()->json([
            'success' => true,
            'html' => view('customers.partials.table', compact('customers'))->render(),
            'pagination' => view('customers.partials.pagination', compact('customers'))->render(),
            'meta' => [
                'current_page' => $customers->currentPage(),
                'last_page' => $customers->lastPage(),
                'total' => $customers->total(),
            ],
        ]);
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->can('permission', 'customers.create'), 403);

        return view('customers.form', [
            'customer' => null,
            'isEdit' => false,
            'returnToBooking' => $request->boolean('return_to_booking'),
        ]);
    }

    public function store(StoreCustomerRequest $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();
        $documents = $validated['documents'] ?? [];
        $documentType = $validated['document_type'] ?? 'identity_kyc';
        $profilePhoto = $validated['profile_photo'] ?? null;
        unset($validated['documents'], $validated['document_type'], $validated['profile_photo']);

        $customer = DB::transaction(function () use ($validated, $documents, $documentType, $profilePhoto, $request) {
            $customer = Customer::create(array_merge($validated, [
                'status' => $validated['status'] ?? 'active',
            ]));

            $customer->histories()->create([
                'user_id' => $request->user()->id,
                'event_type' => 'created',
                'new_status' => $customer->status,
                'message' => 'Customer profile created.',
            ]);
            $this->storeDocuments($customer, $documents, $documentType);
            $this->storeProfilePhoto($customer, $profilePhoto);

            return $customer;
        });

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Customer created successfully.',
                'customer_id' => $customer->id,
            ], 201);
        }

        if ($request->boolean('return_to_booking')) {
            return redirect()->route('rentals.create', ['customer_id' => $customer->id])
                ->with('success', 'Customer created successfully. Select the vehicle to continue the booking.');
        }

        return redirect()->route('customers.index')->with('success', 'Customer created successfully.');
    }

    public function show(Request $request, Customer $customer): View
    {
        abort_unless($request->user()->can('permission', 'customers.view'), 403);

        $customer->load(['documents', 'histories.user', 'rentals.vehicle']);

        return view('customers.show', compact('customer'));
    }

    public function edit(Request $request, Customer $customer): View
    {
        abort_unless($request->user()->can('permission', 'customers.edit'), 403);

        $customer->load('documents');

        return view('customers.form', ['customer' => $customer, 'isEdit' => true, 'returnToBooking' => false]);
    }

    public function update(UpdateCustomerRequest $request, Customer $customer): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();
        $documents = $validated['documents'] ?? [];
        $documentType = $validated['document_type'] ?? 'identity_kyc';
        $deleteDocumentIds = $validated['delete_documents'] ?? [];
        $profilePhoto = $validated['profile_photo'] ?? null;
        $deleteProfilePhoto = $validated['delete_profile_photo'] ?? false;
        $oldStatus = $customer->status;
        $oldRestrictionReason = $customer->restriction_reason;
        $userId = $request->user()->id;
        unset($validated['documents'], $validated['document_type'], $validated['delete_documents'], $validated['profile_photo'], $validated['delete_profile_photo']);

        DB::transaction(function () use ($customer, $validated, $documents, $documentType, $deleteDocumentIds, $profilePhoto, $deleteProfilePhoto, $oldStatus, $oldRestrictionReason, $userId) {
            $customer->update($validated);
            if ($customer->status !== $oldStatus || $customer->restriction_reason !== $oldRestrictionReason) {
                $customer->histories()->create([
                    'user_id' => $userId,
                    'event_type' => $customer->status !== $oldStatus ? 'status_changed' : 'restriction_reason_changed',
                    'old_status' => $oldStatus,
                    'new_status' => $customer->status,
                    'message' => 'Customer status updated from the profile.',
                    'metadata' => ['restriction_reason' => $customer->restriction_reason],
                ]);
            }
            $this->deleteDocuments($customer, $deleteDocumentIds);
            $this->storeDocuments($customer, $documents, $documentType);
            if ($deleteProfilePhoto) {
                $this->deleteProfilePhoto($customer);
            }
            $this->storeProfilePhoto($customer, $profilePhoto);
        });

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Customer updated successfully.',
            ]);
        }

        return redirect()->route('customers.index')->with('success', 'Customer updated successfully.');
    }

    public function destroy(Request $request, Customer $customer): JsonResponse
    {
        abort_unless($request->user()->can('permission', 'customers.delete'), 403);

        $customer->delete();

        return response()->json([
            'success' => true,
            'message' => 'Customer deleted successfully.',
            'customer_id' => $customer->id,
        ]);
    }

    public function status(Request $request, Customer $customer): JsonResponse
    {
        abort_unless($request->user()->can('permission', 'customers.edit'), 403);

        $validated = $request->validate([
            'status' => ['required', Rule::in(['active', 'blocked', 'inactive'])],
            'restriction_reason' => ['required_if:status,blocked', 'nullable', 'string', 'max:2000'],
        ]);

        $oldStatus = $customer->status;
        $oldRestrictionReason = $customer->restriction_reason;
        DB::transaction(function () use ($customer, $validated, $oldStatus, $oldRestrictionReason, $request) {
            $customer->update([
                'status' => $validated['status'],
                'restriction_reason' => $validated['status'] === 'blocked'
                    ? ($validated['restriction_reason'] ?? $customer->restriction_reason)
                    : null,
            ]);

            if ($customer->status !== $oldStatus || $customer->restriction_reason !== $oldRestrictionReason) {
                $customer->histories()->create([
                    'user_id' => $request->user()->id,
                    'event_type' => $customer->status !== $oldStatus ? 'status_changed' : 'restriction_reason_changed',
                    'old_status' => $oldStatus,
                    'new_status' => $customer->status,
                    'message' => 'Customer status updated.',
                    'metadata' => ['restriction_reason' => $customer->restriction_reason],
                ]);
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'Customer status updated successfully.',
        ]);
    }

    public function showDocument(Request $request, Customer $customer, CustomerDocument $customerDocument): StreamedResponse
    {
        abort_unless($request->user()->can('permission', 'customers.view'), 403);
        abort_unless($customerDocument->customer_id === $customer->id, 404);
        abort_unless(Storage::disk('local')->exists($customerDocument->path), 404);

        return Storage::disk('local')->response(
            $customerDocument->path,
            $customerDocument->original_name,
            ['Content-Type' => $customerDocument->mime_type ?? 'application/octet-stream']
        );
    }

    /** @param array<int, UploadedFile> $documents */
    private function storeDocuments(Customer $customer, array $documents, string $documentType): void
    {
        foreach ($documents as $file) {
            $path = $file->store('customers/'.$customer->id.'/documents', 'local');
            if ($path === false) {
                throw new \RuntimeException('Unable to store customer document.');
            }

            $customer->documents()->create([
                'document_type' => $documentType,
                'path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
            ]);
        }
    }

    /** @param array<int, int|string> $documentIds */
    private function deleteDocuments(Customer $customer, array $documentIds): void
    {
        if ($documentIds === []) {
            return;
        }

        $paths = $customer->documents()->whereKey($documentIds)->pluck('path')->all();
        $customer->documents()->whereKey($documentIds)->delete();

        DB::afterCommit(fn () => Storage::disk('local')->delete($paths));
    }

    private function storeProfilePhoto(Customer $customer, ?UploadedFile $photo): void
    {
        if (! $photo instanceof UploadedFile) {
            return;
        }

        $oldPath = $customer->profile_photo_path;
        $path = $photo->store('customers/'.$customer->id.'/profile', 'public');

        if ($path === false) {
            throw new \RuntimeException('Unable to store customer profile photo.');
        }

        $customer->update(['profile_photo_path' => $path]);

        if ($oldPath && $oldPath !== $path) {
            DB::afterCommit(fn () => Storage::disk('public')->delete($oldPath));
        }
    }

    private function deleteProfilePhoto(Customer $customer): void
    {
        if (! $customer->profile_photo_path) {
            return;
        }

        $path = $customer->profile_photo_path;
        $customer->update(['profile_photo_path' => null]);

        DB::afterCommit(fn () => Storage::disk('public')->delete($path));
    }
}
