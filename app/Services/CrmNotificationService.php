<?php

namespace App\Services;

use App\Models\Agreement;
use App\Models\CrmNotification;
use App\Models\Rental;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleMaintenance;
use Illuminate\Support\Carbon;

class CrmNotificationService
{
    public function __construct(protected CrmSettingsService $settings) {}

    public function syncForUser(User $user): void
    {
        $today = now()->startOfDay();
        if ($user->can('permission', 'rentals.view')) {
            $this->rentalsStartingToday($user, $today);
            $this->returnsDueToday($user, $today);
            $this->overdueRentals($user, $today);
            $this->pendingRentalPayments($user);
        }
        if ($user->can('permission', 'agreements.view')) {
            $this->expiringAgreements($user, $today);
            $this->dueOwnerPayouts($user, $today);
        }
        if ($user->can('permission', 'vehicles.view')) {
            $this->maintenanceDue($user, $today);
            $this->unavailableVehicles($user);
        }
    }

    private function rentalsStartingToday(User $user, Carbon $today): void
    {
        Rental::query()->whereDate('starts_at', $today)->where('status', 'confirmed')->get()->each(function (Rental $rental) use ($user, $today) {
            $this->create($user, 'booking_start', 'Booking starts today', $rental->rental_number.' pickup is scheduled today.', route('rentals.show', $rental), 'booking-start-'.$rental->id.'-'.$today->toDateString());
        });
    }

    private function returnsDueToday(User $user, Carbon $today): void
    {
        Rental::query()->whereDate('expected_return_at', $today)->whereIn('status', ['ongoing', 'extended'])->get()->each(function (Rental $rental) use ($user, $today) {
            $this->create($user, 'return_due', 'Return due today', $rental->rental_number.' is due for return today.', route('rentals.show', $rental), 'return-due-'.$rental->id.'-'.$today->toDateString());
        });
    }

    private function overdueRentals(User $user, Carbon $today): void
    {
        Rental::query()->where('expected_return_at', '<', $today)->whereIn('status', ['ongoing', 'extended', 'overdue'])->get()->each(function (Rental $rental) use ($user) {
            $this->create($user, 'rental_overdue', 'Rental overdue', $rental->rental_number.' has passed its expected return time.', route('rentals.show', $rental), 'rental-overdue-'.$rental->id);
        });
    }

    private function pendingRentalPayments(User $user): void
    {
        Rental::query()->where('balance_amount', '>', 0)->whereNotIn('status', ['draft', 'cancelled'])->get()->each(function (Rental $rental) use ($user) {
            $this->create($user, 'payment_pending', 'Customer payment pending', $rental->rental_number.' has an outstanding balance of ₹'.number_format((float) $rental->balance_amount, 2).'.', route('rentals.show', $rental), 'payment-pending-'.$rental->id.'-'.number_format((float) $rental->balance_amount, 2, '.', ''));
        });
    }

    private function expiringAgreements(User $user, Carbon $today): void
    {
        $days = (int) $this->settings->get('notification_agreement_days', 30);
        Agreement::query()->where('status', 'active')->whereBetween('end_date', [$today->toDateString(), $today->copy()->addDays($days)->toDateString()])->get()->each(function (Agreement $agreement) use ($user) {
            $this->create($user, 'agreement_expiry', 'Agreement expiring soon', ($agreement->agreement_series ?: 'Agreement #'.$agreement->id).' expires on '.$agreement->end_date?->format('M d, Y').'.', route('agreements.show', $agreement), 'agreement-expiry-'.$agreement->id.'-'.$agreement->end_date?->toDateString());
        });
    }

    private function dueOwnerPayouts(User $user, Carbon $today): void
    {
        Agreement::query()->where('status', 'active')->where('payment_due_day', '<=', $today->day)->get()->each(function (Agreement $agreement) use ($user, $today) {
            $this->create($user, 'owner_payout_due', 'Owner payout due', ($agreement->agreement_series ?: 'Owner agreement').' has a payout due for this month.', route('agreements.show', $agreement), 'owner-payout-'.$agreement->id.'-'.$today->format('Y-m'));
        });
    }

    private function maintenanceDue(User $user, Carbon $today): void
    {
        $days = (int) $this->settings->get('notification_maintenance_days', 7);
        VehicleMaintenance::query()->whereNotNull('next_due_date')->whereDate('next_due_date', '<=', $today->copy()->addDays($days))->whereIn('status', ['scheduled', 'ongoing', 'overdue'])->get()->each(function (VehicleMaintenance $maintenance) use ($user) {
            $this->create($user, 'maintenance_due', 'Maintenance due', $maintenance->vehicle->name.' maintenance is due.', route('vehicles.show', $maintenance->vehicle), 'maintenance-due-'.$maintenance->id.'-'.$maintenance->next_due_date?->toDateString());
        });
    }

    private function unavailableVehicles(User $user): void
    {
        Vehicle::query()->whereIn('status', ['damaged', 'inactive'])->get()->each(function (Vehicle $vehicle) use ($user) {
            $this->create($user, 'vehicle_unavailable', 'Vehicle unavailable', $vehicle->name.' ('.$vehicle->registration_number.') is '.$vehicle->status.'.', route('vehicles.show', $vehicle), 'vehicle-unavailable-'.$vehicle->id.'-'.$vehicle->status);
        });
    }

    private function create(User $user, string $type, string $title, string $message, string $link, string $dedupeKey): void
    {
        CrmNotification::query()->firstOrCreate(
            ['user_id' => $user->id, 'dedupe_key' => $dedupeKey],
            compact('type', 'title', 'message', 'link')
        );
    }
}
