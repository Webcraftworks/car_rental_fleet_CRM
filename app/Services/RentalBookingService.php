<?php

namespace App\Services;

use App\Models\Rental;
use App\Models\Vehicle;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

class RentalBookingService
{
    private const RESERVED_STATUSES = ['confirmed', 'ongoing', 'extended', 'overdue'];

    private const STATUS_TRANSITIONS = [
        'draft' => ['draft', 'confirmed', 'cancelled'],
        'confirmed' => ['confirmed', 'ongoing', 'cancelled'],
        'ongoing' => ['ongoing', 'extended', 'completed', 'overdue'],
        'extended' => ['extended', 'completed', 'overdue'],
        'overdue' => ['overdue', 'completed'],
        'completed' => ['completed'],
        'cancelled' => ['cancelled'],
    ];

    public function reservesVehicle(string $status): bool
    {
        return in_array($status, self::RESERVED_STATUSES, true);
    }

    public function calculateAmounts(array $data): array
    {
        $start = Carbon::parse($data['starts_at']);
        $end = Carbon::parse($data['expected_return_at']);
        $days = max(1, (int) ceil($start->diffInSeconds($end) / 86400));

        $units = match ($data['rental_type']) {
            'weekly' => max(1, (int) ceil($days / 7)),
            'monthly', 'long_term' => max(1, (int) ceil($days / 30)),
            default => $days,
        };

        $rate = round((float) $data['rate'], 2);
        $baseAmount = round($rate * $units, 2);
        $discount = round((float) ($data['discount'] ?? 0), 2);
        $additionalCharges = round((float) ($data['additional_charges'] ?? 0), 2);
        $taxAmount = round((float) ($data['tax_amount'] ?? 0), 2);
        $securityDeposit = round((float) ($data['security_deposit'] ?? 0), 2);
        $advancePaid = round((float) ($data['advance_paid'] ?? 0), 2);
        $preDiscountTotal = $baseAmount + $additionalCharges + $taxAmount;

        if ($discount > $preDiscountTotal) {
            throw ValidationException::withMessages([
                'discount' => 'Discount cannot exceed the rental amount, charges and tax.',
            ]);
        }

        $totalAmount = round($preDiscountTotal - $discount, 2);
        if ($advancePaid > $totalAmount) {
            throw ValidationException::withMessages([
                'advance_paid' => 'Advance payment cannot exceed the rental total.',
            ]);
        }

        return [
            'billable_units' => $units,
            'rate' => $rate,
            'base_amount' => $baseAmount,
            'discount' => $discount,
            'additional_charges' => $additionalCharges,
            'tax_amount' => $taxAmount,
            'security_deposit' => $securityDeposit,
            'advance_paid' => $advancePaid,
            'total_amount' => $totalAmount,
            'balance_amount' => round($totalAmount - $advancePaid, 2),
        ];
    }

    public function calculateLateReturnFee(string $expectedReturnAt, string $actualReturnAt, float $lateFeePerDay): array
    {
        $expected = Carbon::parse($expectedReturnAt);
        $actual = Carbon::parse($actualReturnAt);
        $lateSeconds = max(0, $actual->getTimestamp() - $expected->getTimestamp());
        $lateDays = $lateSeconds === 0 ? 0 : (int) ceil($lateSeconds / 86400);

        return [
            'late_days' => $lateDays,
            'late_fee' => round($lateDays * max(0, $lateFeePerDay), 2),
        ];
    }

    public function assertVehicleAvailable(Vehicle $vehicle, string $startsAt, string $expectedReturnAt, ?int $ignoreRentalId = null): void
    {
        $this->assertVehicleOperational($vehicle);

        $hasConflict = Rental::query()
            ->where('vehicle_id', $vehicle->id)
            ->whereIn('status', self::RESERVED_STATUSES)
            ->where('starts_at', '<', $expectedReturnAt)
            ->where('expected_return_at', '>', $startsAt)
            ->when($ignoreRentalId, fn ($query) => $query->where('id', '!=', $ignoreRentalId))
            ->exists();

        if ($hasConflict) {
            throw ValidationException::withMessages([
                'vehicle_id' => 'This vehicle already has a confirmed or active rental during the selected dates.',
            ]);
        }
    }

    public function availableVehicles(string $startsAt, string $expectedReturnAt, ?int $ignoreRentalId = null)
    {
        return Vehicle::query()
            ->whereNotIn('status', ['maintenance', 'damaged', 'inactive'])
            ->whereDoesntHave('rentals', function ($query) use ($startsAt, $expectedReturnAt, $ignoreRentalId) {
                $query->whereIn('status', self::RESERVED_STATUSES)
                    ->where('starts_at', '<', $expectedReturnAt)
                    ->where('expected_return_at', '>', $startsAt)
                    ->when($ignoreRentalId, fn ($query) => $query->where('rentals.id', '!=', $ignoreRentalId));
            })
            ->orderBy('name')
            ->get(['id', 'name', 'registration_number', 'status', 'daily_rate']);
    }

    public function bookedDatesForVehicle(int $vehicleId, ?int $ignoreRentalId = null): array
    {
        return Rental::query()
            ->where('vehicle_id', $vehicleId)
            ->whereIn('status', self::RESERVED_STATUSES)
            ->when($ignoreRentalId, fn ($query) => $query->where('id', '!=', $ignoreRentalId))
            ->orderBy('starts_at')
            ->get(['starts_at', 'expected_return_at'])
            ->map(fn (Rental $rental) => [
                'from' => $rental->starts_at->toDateString(),
                'to' => $rental->expected_return_at->toDateString(),
            ])
            ->all();
    }

    public function assertVehicleOperational(Vehicle $vehicle): void
    {
        Vehicle::query()->whereKey($vehicle->id)->lockForUpdate()->firstOrFail();
        $vehicle->refresh();

        if (in_array($vehicle->status, ['maintenance', 'damaged', 'inactive'], true)) {
            throw ValidationException::withMessages([
                'vehicle_id' => 'This vehicle is unavailable for rental.',
            ]);
        }
    }

    public function assertStatusTransition(string $currentStatus, string $nextStatus): void
    {
        if (! in_array($nextStatus, self::STATUS_TRANSITIONS[$currentStatus] ?? [], true)) {
            throw ValidationException::withMessages([
                'status' => 'This rental status transition is not allowed.',
            ]);
        }
    }

    public function syncVehicleStatus(Vehicle $vehicle): void
    {
        if (in_array($vehicle->status, ['maintenance', 'damaged', 'inactive'], true)) {
            return;
        }

        $isCurrentlyRented = Rental::query()
            ->where('vehicle_id', $vehicle->id)
            ->whereIn('status', ['ongoing', 'extended', 'overdue'])
            ->exists();

        $hasFutureReservation = Rental::query()
            ->where('vehicle_id', $vehicle->id)
            ->where('status', 'confirmed')
            ->where('expected_return_at', '>', now())
            ->exists();

        $vehicle->update([
            'status' => $isCurrentlyRented ? 'rented' : ($hasFutureReservation ? 'reserved' : 'available'),
        ]);
    }
}
