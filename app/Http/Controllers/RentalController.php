<?php

namespace App\Http\Controllers;

use App\Http\Requests\Rental\StoreRentalRequest;
use App\Http\Requests\Rental\StoreRentalInspectionRequest;
use App\Http\Requests\Rental\UpdateRentalRequest;
use App\Models\Customer;
use App\Models\Rental;
use App\Models\RentalInspectionPhoto;
use App\Models\RentalPayment;
use App\Models\Vehicle;
use App\Services\RentalBookingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class RentalController extends Controller
{
    public function __construct(protected RentalBookingService $bookingService) {}

    public function index(Request $request): View
    {
        abort_unless($request->user()->can('permission', 'rentals.view'), 403);

        return view('rentals.index');
    }

    public function list(Request $request): JsonResponse
    {
        abort_unless($request->user()->can('permission', 'rentals.view'), 403);

        $query = Rental::query()
            ->select([
                'id', 'rental_number', 'rental_type', 'customer_id', 'vehicle_id',
                'starts_at', 'expected_return_at', 'total_amount', 'balance_amount', 'status',
            ])
            ->with(['customer:id,name,phone', 'vehicle:id,name,registration_number']);
        $search = trim((string) $request->input('search', ''));

        if ($search !== '') {
            $query->where(function ($rentalQuery) use ($search) {
                $rentalQuery->where('rental_number', 'like', "%{$search}%")
                    ->orWhereHas('customer', fn ($customerQuery) => $customerQuery->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('vehicle', function ($vehicleQuery) use ($search) {
                        $vehicleQuery->where('registration_number', 'like', "%{$search}%")
                            ->orWhere('name', 'like', "%{$search}%");
                    });
            });
        }

        $status = $request->input('status');
        if (in_array($status, ['draft', 'confirmed', 'ongoing', 'extended', 'completed', 'cancelled', 'overdue'], true)) {
            $query->where('status', $status);
        }

        $schedule = $request->input('schedule');
        $todayStart = today();
        $tomorrowStart = $todayStart->copy()->addDay();

        if ($schedule === 'active') {
            $query->whereIn('status', ['ongoing', 'extended', 'overdue']);
        } elseif ($schedule === 'today_pickup') {
            $query->whereIn('status', ['confirmed', 'ongoing'])
                ->where('starts_at', '>=', $todayStart)
                ->where('starts_at', '<', $tomorrowStart);
        } elseif ($schedule === 'today_return') {
            $query->whereIn('status', ['ongoing', 'extended', 'overdue'])
                ->where('expected_return_at', '>=', $todayStart)
                ->where('expected_return_at', '<', $tomorrowStart);
        }

        $perPage = (int) $request->input('per_page', 10);
        if (! in_array($perPage, [10, 25, 50], true)) {
            $perPage = 10;
        }

        $rentals = $query->latest('id')->paginate($perPage)->withQueryString();

        return response()->json([
            'success' => true,
            'html' => view('rentals.partials.table', compact('rentals'))->render(),
            'pagination' => view('rentals.partials.pagination', compact('rentals'))->render(),
            'meta' => [
                'current_page' => $rentals->currentPage(),
                'last_page' => $rentals->lastPage(),
                'total' => $rentals->total(),
            ],
        ]);
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->can('permission', 'rentals.create'), 403);

        return view('rentals.form', [
            'rental' => null,
            'customers' => Customer::query()->where('status', 'active')->orderBy('name')->get(['id', 'name', 'phone', 'email', 'license_number', 'profile_photo_path']),
            'vehicles' => Vehicle::query()->whereNotIn('status', ['maintenance', 'damaged', 'inactive'])->orderBy('name')->get(['id', 'name', 'registration_number', 'status', 'daily_rate']),
            'isEdit' => false,
        ]);
    }

    public function availableVehicles(Request $request): JsonResponse
    {
        abort_unless(
            $request->user()->can('permission', 'rentals.create')
                || $request->user()->can('permission', 'rentals.edit'),
            403
        );

        $validated = $request->validate([
            'starts_at' => ['required', 'date'],
            'expected_return_at' => ['required', 'date', 'after:starts_at'],
            'ignore_rental_id' => ['nullable', 'integer'],
        ]);

        $vehicles = $this->bookingService->availableVehicles(
            $validated['starts_at'],
            $validated['expected_return_at'],
            $validated['ignore_rental_id'] ?? null
        );

        return response()->json([
            'success' => true,
            'vehicles' => $vehicles,
        ]);
    }

    public function vehicleBookedDates(Request $request): JsonResponse
    {
        abort_unless(
            $request->user()->can('permission', 'rentals.create')
                || $request->user()->can('permission', 'rentals.edit'),
            403
        );

        $validated = $request->validate([
            'vehicle_id' => ['required', 'integer', 'exists:vehicles,id'],
            'ignore_rental_id' => ['nullable', 'integer'],
        ]);

        return response()->json([
            'success' => true,
            'booked_dates' => $this->bookingService->bookedDatesForVehicle(
                $validated['vehicle_id'],
                $validated['ignore_rental_id'] ?? null
            ),
        ]);
    }

    public function store(StoreRentalRequest $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();
        $termsDocument = $validated['terms_document'] ?? null;
        unset($validated['terms_document']);
        $status = $validated['status'] ?? 'draft';
        $vehicle = Vehicle::query()->findOrFail($validated['vehicle_id']);
        $storedTermsDocumentPath = null;

        try {
            $rental = DB::transaction(function () use ($request, $validated, $status, $vehicle, $termsDocument, &$storedTermsDocumentPath) {
                if ($this->bookingService->reservesVehicle($status)) {
                    $this->bookingService->assertVehicleAvailable($vehicle, $validated['starts_at'], $validated['expected_return_at']);
                } else {
                    $this->bookingService->assertVehicleOperational($vehicle);
                }

                $amounts = $this->bookingService->calculateAmounts($validated);
                $rental = Rental::create(array_merge($validated, $amounts, [
                    'rental_number' => null,
                    'status' => $status,
                ]));
                $rental->update(['rental_number' => $this->rentalNumberForId($rental->id)]);
                if ($termsDocument instanceof UploadedFile) {
                    $storedTermsDocumentPath = $this->storeTermsDocument($rental, $termsDocument);
                }
                if ((float) $rental->advance_paid > 0) {
                    $advancePayment = $rental->payments()->create([
                        'user_id' => $request->user()->id,
                        'payment_number' => 'TMP-'.Str::uuid(),
                        'transaction_type' => 'payment',
                        'category' => 'rental',
                        'payment_date' => now(),
                        'amount' => $rental->advance_paid,
                        'payment_method' => 'other',
                        'reference' => 'Booking advance',
                        'notes' => 'Advance recorded during booking creation.',
                        'status' => 'posted',
                    ]);
                    $advancePayment->update(['payment_number' => $this->paymentNumberForId($advancePayment->id)]);
                }
                $rental->histories()->create([
                    'user_id' => $request->user()->id,
                    'event_type' => 'created',
                    'new_status' => $rental->status,
                    'message' => 'Rental booking created.',
                ]);

                $this->bookingService->syncVehicleStatus($vehicle);
                return $rental;
            });
        } catch (Throwable $exception) {
            if ($storedTermsDocumentPath) {
                Storage::disk('local')->delete($storedTermsDocumentPath);
            }
            throw $exception;
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Rental booking created successfully.',
                'rental_id' => $rental->id,
            ], 201);
        }

        return redirect()->route('rentals.index')->with('success', 'Rental booking created successfully.');
    }

    public function show(Request $request, Rental $rental): View
    {
        abort_unless($request->user()->can('permission', 'rentals.view'), 403);

        $rental->load(['customer', 'vehicle.owner', 'vehicle.images', 'histories.user', 'inspections.photos', 'charges', 'payments.user']);

        return view('rentals.show', compact('rental'));
    }

    public function edit(Request $request, Rental $rental): View
    {
        abort_unless($request->user()->can('permission', 'rentals.edit'), 403);

        $customers = Customer::query()->where('status', 'active')->orderBy('name')->get(['id', 'name', 'phone', 'email', 'license_number', 'profile_photo_path']);
        if (! $customers->contains('id', $rental->customer_id)) {
            $customers->push($rental->customer()->first(['id', 'name', 'phone', 'email', 'license_number', 'profile_photo_path']));
        }

        $vehicles = Vehicle::query()
            ->whereNotIn('status', ['maintenance', 'damaged', 'inactive'])
            ->orWhere('id', $rental->vehicle_id)
            ->orderBy('name')
            ->get(['id', 'name', 'registration_number', 'status', 'daily_rate']);

        return view('rentals.form', compact('rental', 'customers', 'vehicles') + ['isEdit' => true]);
    }

    public function showTermsDocument(Request $request, Rental $rental): StreamedResponse
    {
        abort_unless($request->user()->can('permission', 'rentals.view'), 403);
        abort_unless($rental->terms_document_path && Storage::disk('local')->exists($rental->terms_document_path), 404);

        return Storage::disk('local')->response(
            $rental->terms_document_path,
            $rental->terms_document_name,
            ['Content-Type' => $rental->terms_document_mime ?? 'application/octet-stream']
        );
    }

    public function update(UpdateRentalRequest $request, Rental $rental): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();
        $termsDocument = $validated['terms_document'] ?? null;
        $deleteTermsDocument = (bool) ($validated['delete_terms_document'] ?? false);
        unset($validated['terms_document'], $validated['delete_terms_document']);
        $oldStatus = $rental->status;
        $oldVehicle = $rental->vehicle()->firstOrFail();
        $vehicle = Vehicle::query()->findOrFail($validated['vehicle_id']);
        $nextStatus = $validated['status'];
        $storedTermsDocumentPath = null;

        $this->bookingService->assertStatusTransition($oldStatus, $nextStatus);
        if ($oldStatus === 'confirmed' && $nextStatus === 'ongoing') {
            throw ValidationException::withMessages([
                'status' => 'Start this rental by submitting its pickup inspection.',
            ]);
        }
        try {
            DB::transaction(function () use ($request, $rental, &$validated, $vehicle, $oldVehicle, $oldStatus, $nextStatus, $termsDocument, $deleteTermsDocument, &$storedTermsDocumentPath) {
                $lockedRental = Rental::query()->lockForUpdate()->findOrFail($rental->id);
                $depositHeld = (float) $lockedRental->payments()
                    ->reorder()
                    ->where('category', 'security_deposit')
                    ->where('status', 'posted')
                    ->selectRaw("COALESCE(SUM(CASE WHEN transaction_type = 'payment' THEN amount ELSE -amount END), 0) AS net_amount")
                    ->value('net_amount');

                if ((float) ($validated['security_deposit'] ?? 0) < $depositHeld) {
                    throw ValidationException::withMessages([
                        'security_deposit' => 'Security deposit cannot be lower than the amount currently held from the customer.',
                    ]);
                }
                $validated['advance_paid'] = (float) $lockedRental->advance_paid;
                if ($termsDocument instanceof UploadedFile) {
                    $storedTermsDocumentPath = $this->storeTermsDocument($lockedRental, $termsDocument);
                } elseif ($deleteTermsDocument) {
                    $this->deleteTermsDocument($lockedRental);
                }

                if ($this->bookingService->reservesVehicle($nextStatus)) {
                    $this->bookingService->assertVehicleAvailable($vehicle, $validated['starts_at'], $validated['expected_return_at'], $rental->id);
                } elseif ($vehicle->id !== $oldVehicle->id) {
                    $this->bookingService->assertVehicleOperational($vehicle);
                }

                $amounts = $this->bookingService->calculateAmounts($validated);
                $lockedRental->update(array_merge($validated, $amounts));

                $lockedRental->histories()->create([
                    'user_id' => $request->user()->id,
                    'event_type' => $oldStatus === $nextStatus ? 'updated' : 'status_changed',
                    'old_status' => $oldStatus,
                    'new_status' => $nextStatus,
                    'message' => $oldStatus === $nextStatus ? 'Rental booking updated.' : 'Rental status changed.',
                ]);

                $this->bookingService->syncVehicleStatus($oldVehicle);
                if ($vehicle->id !== $oldVehicle->id) {
                    $this->bookingService->syncVehicleStatus($vehicle);
                }
            });
        } catch (Throwable $exception) {
            if ($storedTermsDocumentPath) {
                Storage::disk('local')->delete($storedTermsDocumentPath);
            }
            throw $exception;
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Rental booking updated successfully.']);
        }

        return redirect()->route('rentals.index')->with('success', 'Rental booking updated successfully.');
    }

    public function recordInspection(StoreRentalInspectionRequest $request, Rental $rental, string $phase): RedirectResponse|JsonResponse
    {
        $validated = $request->validated();
        $oldStatus = $rental->status;
        $existingInspection = $rental->inspections()->where('phase', $phase)->first();

        if ($phase === 'pickup') {
            if (! $existingInspection) {
                $this->bookingService->assertStatusTransition($rental->status, 'ongoing');
            }
            if (! $existingInspection && $rental->status !== 'confirmed') {
                throw ValidationException::withMessages(['phase' => 'Only a confirmed booking can be picked up.']);
            }
        } elseif (! $existingInspection && ! in_array($rental->status, ['ongoing', 'extended', 'overdue'], true)) {
            throw ValidationException::withMessages(['phase' => 'Only an active rental can be returned.']);
        }

        $happenedAt = \Illuminate\Support\Carbon::parse($validated['happened_at']);
        if ($phase === 'pickup' && $happenedAt->lt($rental->starts_at)) {
            throw ValidationException::withMessages(['happened_at' => 'Pickup time cannot be earlier than the booked start time.']);
        }
        if ($phase === 'return') {
            if (! $rental->inspections()->where('phase', 'pickup')->exists()) {
                throw ValidationException::withMessages(['phase' => 'Record the pickup inspection before returning this vehicle.']);
            }
            $actualReturnAt = \Illuminate\Support\Carbon::parse($validated['actual_return_at']);
            if ($actualReturnAt->lt($rental->starts_at)) {
                throw ValidationException::withMessages(['actual_return_at' => 'Return time cannot be earlier than pickup.']);
            }
            $happenedAt = $actualReturnAt;
            $pickupOdometer = $rental->inspections()->where('phase', 'pickup')->value('odometer');
            if ($pickupOdometer !== null && isset($validated['odometer']) && (float) $validated['odometer'] < (float) $pickupOdometer) {
                throw ValidationException::withMessages([
                    'odometer' => 'Return odometer cannot be lower than pickup odometer.',
                ]);
            }
        }

        $uploadedPaths = [];
        try {
            DB::transaction(function () use ($request, $rental, $phase, $validated, $happenedAt, $oldStatus, &$uploadedPaths) {
                $inspection = $rental->inspections()->updateOrCreate(
                    ['phase' => $phase],
                    [
                        'happened_at' => $happenedAt,
                        'location' => $validated['location'] ?? null,
                        'odometer' => $validated['odometer'] ?? null,
                        'fuel_level' => $validated['fuel_level'] ?? null,
                        'exterior_condition' => $validated['exterior_condition'] ?? null,
                        'interior_condition' => $validated['interior_condition'] ?? null,
                        'damage_notes' => $validated['damage_notes'] ?? null,
                        'accessories' => $validated['accessories'] ?? [],
                        'customer_acknowledged' => $validated['customer_acknowledged'] ?? false,
                        'customer_signature_name' => $validated['customer_signature_name'] ?? null,
                        'vehicle_damaged' => $phase === 'return' && ($validated['vehicle_damaged'] ?? false),
                    ]
                );

                foreach ($request->file('photos', []) as $photo) {
                    if (! $photo instanceof UploadedFile) {
                        continue;
                    }

                    $path = $photo->store('rentals/'.$rental->id.'/inspections/'.$phase, 'local');
                    if ($path === false) {
                        throw new \RuntimeException('Unable to store inspection photo.');
                    }
                    $uploadedPaths[] = $path;
                    $inspection->photos()->create([
                        'path' => $path,
                        'original_name' => $photo->getClientOriginalName(),
                        'mime_type' => $photo->getMimeType(),
                        'file_size' => $photo->getSize(),
                    ]);
                }

                $vehicle = $rental->vehicle()->firstOrFail();
                $vehicleUpdates = array_filter([
                    'odometer' => $validated['odometer'] ?? null,
                    'fuel_level' => $validated['fuel_level'] ?? null,
                    'location' => $validated['location'] ?? null,
                ], fn ($value) => $value !== null);
                if ($vehicleUpdates !== []) {
                    $vehicle->update($vehicleUpdates);
                }

                if ($phase === 'pickup') {
                    if ($oldStatus === 'confirmed') {
                        $rental->update(['status' => 'ongoing']);
                    }
                    $rental->histories()->create([
                        'user_id' => $request->user()->id,
                        'event_type' => $oldStatus === 'confirmed' ? 'pickup_recorded' : 'pickup_updated',
                        'old_status' => $oldStatus,
                        'new_status' => $oldStatus === 'confirmed' ? 'ongoing' : $oldStatus,
                        'message' => $oldStatus === 'confirmed' ? 'Vehicle pickup inspection recorded.' : 'Vehicle pickup inspection updated.',
                        'metadata' => ['inspection_id' => $inspection->id],
                    ]);
                    app(RentalBookingService::class)->syncVehicleStatus($vehicle);

                    return;
                }

                $actualReturnAt = \Illuminate\Support\Carbon::parse($validated['actual_return_at']);
                $late = app(RentalBookingService::class)->calculateLateReturnFee(
                    $rental->expected_return_at->toDateTimeString(),
                    $actualReturnAt->toDateTimeString(),
                    (float) $rental->late_fee_per_day
                );
                $charges = collect($validated['charges'] ?? [])
                    ->filter(fn ($charge) => isset($charge['description'], $charge['amount']) && trim($charge['description']) !== '')
                    ->values()
                    ->all();
                $existingChargeTotal = (float) $rental->charges()->sum('amount');
                $inspection->charges()->delete();
                $baseAdditionalCharges = max(0, (float) $rental->additional_charges - $existingChargeTotal);
                $additionalCharges = $baseAdditionalCharges
                    + $late['late_fee']
                    + collect($charges)->sum(fn ($charge) => (float) $charge['amount']);
                $billingEnd = $actualReturnAt->gt($rental->expected_return_at)
                    ? $actualReturnAt
                    : $rental->expected_return_at;
                $amounts = app(RentalBookingService::class)->calculateAmounts([
                    'starts_at' => $rental->starts_at->toDateTimeString(),
                    'expected_return_at' => $billingEnd->toDateTimeString(),
                    'rental_type' => $rental->rental_type,
                    'rate' => $rental->rate,
                    'discount' => $rental->discount,
                    'additional_charges' => $additionalCharges,
                    'tax_amount' => $rental->tax_amount,
                    'security_deposit' => $rental->security_deposit,
                    'advance_paid' => $rental->advance_paid,
                ]);

                $rental->update(array_merge($amounts, [
                    'actual_return_at' => $actualReturnAt,
                    'completed_at' => $actualReturnAt,
                    'status' => 'completed',
                ]));

                if ($late['late_fee'] > 0) {
                    $rental->charges()->create([
                        'rental_inspection_id' => $inspection->id,
                        'charge_type' => 'late_fee',
                        'description' => $late['late_days'].' late day(s) × ₹'.number_format((float) $rental->late_fee_per_day, 2).'/day',
                        'amount' => $late['late_fee'],
                    ]);
                }
                foreach ($charges as $charge) {
                    $rental->charges()->create([
                        'rental_inspection_id' => $inspection->id,
                        'charge_type' => $charge['charge_type'],
                        'description' => $charge['description'],
                        'amount' => $charge['amount'],
                    ]);
                }

                $rental->histories()->create([
                    'user_id' => $request->user()->id,
                    'event_type' => 'return_recorded',
                    'old_status' => $oldStatus,
                    'new_status' => 'completed',
                    'message' => 'Vehicle return inspection and settlement recorded.',
                    'metadata' => ['inspection_id' => $inspection->id, 'late_days' => $late['late_days']],
                ]);

                if ($inspection->vehicle_damaged) {
                    $vehicle->update(['status' => 'damaged']);
                } else {
                    app(RentalBookingService::class)->syncVehicleStatus($vehicle);
                }
            });
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($uploadedPaths);
            throw $exception;
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => ucfirst($phase).' inspection recorded successfully.']);
        }

        return redirect()->route('rentals.show', $rental)->with('success', ucfirst($phase).' inspection recorded successfully.');
    }

    public function showInspectionPhoto(Request $request, Rental $rental, RentalInspectionPhoto $inspectionPhoto): StreamedResponse
    {
        abort_unless($request->user()->can('permission', 'rentals.view'), 403);
        abort_unless($inspectionPhoto->inspection()->where('rental_id', $rental->id)->exists(), 404);
        abort_unless(Storage::disk('local')->exists($inspectionPhoto->path), 404);

        return Storage::disk('local')->response(
            $inspectionPhoto->path,
            $inspectionPhoto->original_name,
            ['Content-Type' => $inspectionPhoto->mime_type ?? 'application/octet-stream']
        );
    }

    public function destroyInspectionPhoto(Request $request, Rental $rental, RentalInspectionPhoto $inspectionPhoto): JsonResponse
    {
        abort_unless($request->user()->can('permission', 'rentals.edit'), 403);
        abort_unless($inspectionPhoto->inspection()->where('rental_id', $rental->id)->exists(), 404);

        DB::transaction(function () use ($inspectionPhoto) {
            $path = $inspectionPhoto->path;
            $inspectionPhoto->delete();
            Storage::disk('local')->delete($path);
        });

        return response()->json(['success' => true, 'message' => 'Inspection photo deleted successfully.']);
    }

    public function destroy(Request $request, Rental $rental): JsonResponse
    {
        abort_unless($request->user()->can('permission', 'rentals.delete'), 403);
        abort_unless(in_array($rental->status, ['draft', 'cancelled'], true), 422, 'Only draft or cancelled rentals can be removed.');

        $vehicle = $rental->vehicle()->firstOrFail();
        $rental->delete();
        $this->bookingService->syncVehicleStatus($vehicle);

        return response()->json([
            'success' => true,
            'message' => 'Rental booking removed successfully.',
            'rental_id' => $rental->id,
        ]);
    }

    private function rentalNumberForId(int $rentalId): string
    {
        $sequence = $rentalId;

        do {
            $number = sprintf('RNT-%s-%04d', now()->year, $sequence++);
        } while (Rental::withTrashed()->where('rental_number', $number)->exists());

        return $number;
    }

    private function paymentNumberForId(int $paymentId): string
    {
        $sequence = $paymentId;

        do {
            $number = sprintf('PAY-%s-%05d', now()->year, $sequence++);
        } while (RentalPayment::withTrashed()->where('payment_number', $number)->exists());

        return $number;
    }

    private function storeTermsDocument(Rental $rental, UploadedFile $document): string
    {
        $path = $document->store('rentals/'.$rental->id.'/terms', 'local');
        if ($path === false) {
            throw new \RuntimeException('Unable to store booking terms document.');
        }

        $oldPath = $rental->terms_document_path;
        $rental->update([
            'terms_document_path' => $path,
            'terms_document_name' => $document->getClientOriginalName(),
            'terms_document_mime' => $document->getMimeType(),
        ]);

        if ($oldPath && $oldPath !== $path) {
            DB::afterCommit(fn () => Storage::disk('local')->delete($oldPath));
        }

        return $path;
    }

    private function deleteTermsDocument(Rental $rental): void
    {
        if (! $rental->terms_document_path) {
            return;
        }

        $path = $rental->terms_document_path;
        $rental->update([
            'terms_document_path' => null,
            'terms_document_name' => null,
            'terms_document_mime' => null,
        ]);

        DB::afterCommit(fn () => Storage::disk('local')->delete($path));
    }
}
