<?php

namespace App\Services;

use App\Models\AgreementPayment;
use App\Models\Customer;
use App\Models\Owner;
use App\Models\Rental;
use App\Models\RentalPayment;
use App\Models\Vehicle;
use App\Models\VehicleMaintenance;
use Illuminate\Database\Eloquent\Builder;

class ReportService
{
    public function __construct(private CrmSettingsService $settings) {}

    public function build(array $filters): array
    {
        return match ($filters['type']) {
            'customers' => $this->customers($filters),
            'owners' => $this->owners($filters),
            'vehicles' => $this->vehicles($filters),
            'bookings' => $this->bookings($filters),
            'payments' => $this->payments($filters),
            'maintenance' => $this->maintenance($filters),
            'owner_payouts' => $this->ownerPayouts($filters),
            default => $this->rentals($filters),
        };
    }

    private function customers(array $filters): array
    {
        $query = Customer::query()->latest('id');
        $this->dateFilter($query, 'created_at', $filters['date_from'], $filters['date_to']);
        $this->exactFilters($query, $filters, ['status']);
        foreach ([
            'email', 'phone', 'city', 'state', 'country', 'pin_code', 'address',
            'license_number', 'emergency_contact_name', 'emergency_contact_phone',
            'restriction_reason',
        ] as $column) {
            $this->whereLike($query, $column, $filters[$column]);
        }
        $this->dateFilter($query, 'date_of_birth', $filters['date_of_birth_from'], $filters['date_of_birth_to']);
        $this->dateFilter($query, 'license_issued_at', $filters['license_issued_from'], $filters['license_issued_to']);
        $this->dateFilter($query, 'license_expires_at', $filters['license_expires_from'], $filters['license_expires_to']);
        $this->whereSearch($query, $filters['query'], [
            'name', 'email', 'phone', 'license_number', 'city', 'state', 'country',
            'pin_code', 'address', 'emergency_contact_name', 'emergency_contact_phone',
            'restriction_reason',
        ]);

        $customers = $query->get();
        $rows = $customers->map(fn (Customer $customer) => [
            $customer->profile_photo_path ? asset('storage/'.$customer->profile_photo_path) : null,
            $customer->name,
            $customer->email,
            $customer->phone,
            $this->settings->formatDate($customer->date_of_birth, false, 'Y-m-d'),
            $customer->address,
            $customer->city,
            $customer->state,
            $customer->country,
            $customer->pin_code,
            $customer->emergency_contact_name,
            $customer->emergency_contact_phone,
            $customer->license_number,
            $this->settings->formatDate($customer->license_issued_at, false, 'Y-m-d'),
            $this->settings->formatDate($customer->license_expires_at, false, 'Y-m-d'),
            ucfirst($customer->status),
            $customer->restriction_reason,
            $customer->notes,
            $this->settings->formatDate($customer->created_at, false, 'Y-m-d'),
        ])->all();

        return [
            'title' => 'Customer Details Report',
            'columns' => ['Image', 'Name', 'Email', 'Phone', 'Date of Birth', 'Address', 'City', 'State', 'Country', 'PIN Code', 'Emergency Contact', 'Emergency Phone', 'License Number', 'License Issued', 'License Expires', 'Status', 'Restriction Reason', 'Notes', 'Created'],
            'rows' => $rows,
            'image_paths' => $customers->map(fn (Customer $customer) => $customer->profile_photo_path)->all(),
        ];
    }

    private function owners(array $filters): array
    {
        $query = Owner::query()->with('images:id,owner_id,path')->latest('id');
        $this->dateFilter($query, 'created_at', $filters['date_from'], $filters['date_to']);
        $this->exactFilters($query, $filters, ['status', 'agreement_state', 'kyc_status']);
        foreach (['owner_series', 'email', 'phone', 'city', 'state', 'country', 'pin_code', 'bank_name'] as $column) {
            $this->whereLike($query, $column, $filters[$column]);
        }
        $this->rangeFilter($query, 'monthly_payout', $filters['payout_min'], $filters['payout_max']);
        $this->whereSearch($query, $filters['query'], [
            'name', 'owner_series', 'email', 'phone', 'city', 'state', 'country', 'pin_code', 'bank_name',
        ]);

        $owners = $query->get();
        $rows = $owners->map(fn (Owner $owner) => [
            $owner->images->first()?->path ? asset('storage/'.$owner->images->first()->path) : null,
            $owner->name,
            $owner->owner_series,
            $owner->email,
            $owner->phone,
            $owner->city,
            $owner->state,
            $owner->country,
            $owner->pin_code,
            $this->settings->formatAmount($owner->monthly_payout),
            ucfirst($owner->status),
            ucfirst($owner->agreement_state),
            ucfirst($owner->kyc_status),
            $this->settings->formatDate($owner->created_at, false, 'Y-m-d'),
        ])->all();

        return [
            'title' => 'Owner Report',
            'columns' => ['Image', 'Name', 'Owner ID', 'Email', 'Phone', 'City', 'State', 'Country', 'PIN Code', 'Monthly Payout', 'Status', 'Agreement', 'KYC', 'Created'],
            'rows' => $rows,
            'image_paths' => $owners->map(fn (Owner $owner) => $owner->images->first()?->path)->all(),
        ];
    }

    private function vehicles(array $filters): array
    {
        $query = Vehicle::query()->with('owner:id,name')->latest('id');
        $this->dateFilter($query, 'created_at', $filters['date_from'], $filters['date_to']);
        $this->exactFilters($query, $filters, ['status', 'owner_id', 'year', 'seating_capacity']);
        $this->whereLike($query, 'registration_number', $filters['registration_number']);
        foreach (['make', 'model', 'category', 'fuel_type', 'location', 'color'] as $column) {
            $this->whereLike($query, $column, $filters[$column]);
        }
        $this->rangeFilter($query, 'daily_rate', $filters['daily_rate_min'], $filters['daily_rate_max']);
        $this->rangeFilter($query, 'odometer', $filters['odometer_min'], $filters['odometer_max']);
        $this->whereSearch($query, $filters['query'], [
            'name', 'registration_number', 'make', 'model', 'variant', 'category', 'location', 'color',
        ]);

        $rows = $query->get()->map(fn (Vehicle $vehicle) => [
            $vehicle->name,
            $vehicle->registration_number,
            $vehicle->owner?->name,
            $vehicle->make,
            $vehicle->model,
            $vehicle->variant,
            $vehicle->year,
            $vehicle->category,
            $vehicle->fuel_type,
            $vehicle->color,
            $vehicle->seating_capacity,
            $vehicle->location,
            $this->settings->formatAmount($vehicle->daily_rate),
            ucfirst($vehicle->status),
            $this->settings->formatDate($vehicle->created_at, false, 'Y-m-d'),
        ])->all();

        return [
            'title' => 'Vehicle Report',
            'columns' => ['Vehicle', 'Registration', 'Owner', 'Make', 'Model', 'Variant', 'Year', 'Category', 'Fuel', 'Color', 'Seats', 'Location', 'Daily Rate', 'Status', 'Created'],
            'rows' => $rows,
        ];
    }

    private function bookings(array $filters): array
    {
        $query = Rental::query()
            ->with(['customer:id,name,phone', 'vehicle:id,name,registration_number'])
            ->latest('starts_at');
        $this->dateFilter($query, 'starts_at', $filters['date_from'], $filters['date_to']);
        $this->dateFilter($query, 'expected_return_at', $filters['return_from'], $filters['return_to']);
        $this->exactFilters($query, $filters, ['status', 'rental_type', 'customer_id', 'vehicle_id']);
        $this->whereLike($query, 'rental_number', $filters['rental_number']);
        $this->whereLike($query, 'pickup_location', $filters['pickup_location']);
        $this->whereLike($query, 'dropoff_location', $filters['dropoff_location']);
        $this->rangeFilter($query, 'total_amount', $filters['total_min'], $filters['total_max']);
        $this->rangeFilter($query, 'balance_amount', $filters['balance_min'], $filters['balance_max']);
        $this->rangeFilter($query, 'advance_paid', $filters['advance_min'], $filters['advance_max']);

        if ($filters['customer_query'] !== null && $filters['customer_query'] !== '') {
            $query->whereHas('customer', fn (Builder $customerQuery) => $customerQuery
                ->where('name', 'like', '%'.$filters['customer_query'].'%')
                ->orWhere('phone', 'like', '%'.$filters['customer_query'].'%'));
        }

        if ($filters['vehicle_query'] !== null && $filters['vehicle_query'] !== '') {
            $query->whereHas('vehicle', fn (Builder $vehicleQuery) => $vehicleQuery
                ->where('name', 'like', '%'.$filters['vehicle_query'].'%')
                ->orWhere('registration_number', 'like', '%'.$filters['vehicle_query'].'%'));
        }

        $this->whereSearch($query, $filters['query'], ['rental_number', 'pickup_location', 'dropoff_location']);
        $rows = $query->get()->map(fn (Rental $rental) => [
            $rental->rental_number,
            $rental->customer?->name,
            $rental->customer?->phone,
            $rental->vehicle?->name,
            $rental->vehicle?->registration_number,
            ucfirst(str_replace('_', ' ', $rental->rental_type)),
            $this->settings->formatDate($rental->starts_at, true, 'Y-m-d H:i'),
            $this->settings->formatDate($rental->expected_return_at, true, 'Y-m-d H:i'),
            $rental->pickup_location,
            $rental->dropoff_location,
            $rental->km_limit_per_day !== null ? $rental->km_limit_per_day.' km/day' : null,
            $rental->total_included_km,
            ucfirst($rental->status),
            $this->settings->formatAmount($rental->total_amount),
            $this->settings->formatAmount($rental->advance_paid),
            $this->settings->formatAmount($rental->balance_amount),
        ])->all();

        return [
            'title' => 'Booking Report',
            'columns' => ['Booking', 'Customer', 'Customer Phone', 'Vehicle', 'Registration', 'Rental Type', 'Start', 'Expected Return', 'Pickup', 'Dropoff', 'Included KM/Day', 'Total Included KM', 'Status', 'Total', 'Paid', 'Balance'],
            'rows' => $rows,
        ];
    }

    private function rentals(array $filters): array
    {
        $query = Rental::query()
            ->select(['id', 'customer_id', 'vehicle_id', 'rental_number', 'starts_at', 'expected_return_at', 'status', 'total_amount', 'advance_paid', 'balance_amount', 'km_limit_per_day'])
            ->with(['customer:id,name', 'vehicle:id,name,registration_number'])
            ->latest('starts_at');
        $this->dateFilter($query, 'starts_at', $filters['date_from'], $filters['date_to']);
        if ($filters['status']) $query->where('status', $filters['status']);
        if ($filters['entity_id']) $query->where('vehicle_id', $filters['entity_id']);
        $rows = $query->limit(1000)->get()->map(fn (Rental $rental) => [
            $rental->rental_number,
            $rental->customer?->name,
            $rental->vehicle?->registration_number,
            $this->settings->formatDate($rental->starts_at, true, 'Y-m-d H:i'),
            $this->settings->formatDate($rental->expected_return_at, true, 'Y-m-d H:i'),
            $rental->km_limit_per_day !== null ? $rental->km_limit_per_day.' km/day' : null,
            $rental->total_included_km,
            ucfirst($rental->status),
            $this->settings->formatAmount($rental->total_amount),
            $this->settings->formatAmount($rental->advance_paid),
            $this->settings->formatAmount($rental->balance_amount),
        ])->all();
        return ['title' => 'Rental Report', 'columns' => ['Rental', 'Customer', 'Vehicle', 'Start', 'Expected Return', 'Included KM/Day', 'Total Included KM', 'Status', 'Total', 'Paid', 'Balance'], 'rows' => $rows];
    }

    private function payments(array $filters): array
    {
        $query = RentalPayment::query()
            ->select(['id', 'rental_id', 'payment_number', 'payment_date', 'transaction_type', 'category', 'status', 'amount', 'payment_method', 'reference'])
            ->with(['rental:id,rental_number,customer_id', 'rental.customer:id,name'])
            ->latest('payment_date');
        $this->dateFilter($query, 'payment_date', $filters['date_from'], $filters['date_to']);
        if ($filters['status']) $query->where('status', $filters['status']);
        if ($filters['entity_id']) $query->where('rental_id', $filters['entity_id']);
        $rows = $query->limit(1000)->get()->map(fn (RentalPayment $payment) => [
            $payment->payment_number,
            $payment->rental?->rental_number,
            $payment->rental?->customer?->name,
            $this->settings->formatDate($payment->payment_date, false, 'Y-m-d'),
            ucfirst($payment->transaction_type),
            ucfirst(str_replace('_', ' ', $payment->category)),
            ucfirst($payment->status),
            $this->settings->formatAmount($payment->amount),
            ucfirst(str_replace('_', ' ', $payment->payment_method)),
            $payment->reference,
        ])->all();
        return ['title' => 'Customer Payment Report', 'columns' => ['Payment', 'Rental', 'Customer', 'Date', 'Transaction', 'Category', 'Status', 'Amount', 'Method', 'Reference'], 'rows' => $rows];
    }

    private function maintenance(array $filters): array
    {
        $query = VehicleMaintenance::query()
            ->select(['id', 'vehicle_id', 'service_type', 'service_date', 'next_due_date', 'vendor', 'status', 'cost', 'downtime_days'])
            ->with('vehicle:id,registration_number')
            ->latest('service_date');
        $this->dateFilter($query, 'service_date', $filters['date_from'], $filters['date_to']);
        if ($filters['status']) $query->where('status', $filters['status']);
        if ($filters['entity_id']) $query->where('vehicle_id', $filters['entity_id']);
        $rows = $query->limit(1000)->get()->map(fn (VehicleMaintenance $maintenance) => [
            $maintenance->vehicle?->registration_number,
            $maintenance->service_type,
            $this->settings->formatDate($maintenance->service_date, false, 'Y-m-d'),
            $this->settings->formatDate($maintenance->next_due_date, false, 'Y-m-d'),
            $maintenance->vendor,
            ucfirst($maintenance->status),
            $this->settings->formatAmount($maintenance->cost),
            $maintenance->downtime_days,
        ])->all();
        return ['title' => 'Maintenance Expense Report', 'columns' => ['Vehicle', 'Service', 'Service Date', 'Next Due', 'Vendor', 'Status', 'Cost', 'Downtime Days'], 'rows' => $rows];
    }

    private function ownerPayouts(array $filters): array
    {
        $query = AgreementPayment::query()
            ->select(['id', 'agreement_id', 'payment_date', 'status', 'amount', 'reference', 'notes'])
            ->with(['agreement:id,owner_id,agreement_series', 'agreement.owner:id,name'])
            ->latest('payment_date');
        $this->dateFilter($query, 'payment_date', $filters['date_from'], $filters['date_to']);
        if ($filters['status']) $query->where('status', $filters['status']);
        if ($filters['entity_id']) $query->where('agreement_id', $filters['entity_id']);
        $rows = $query->limit(1000)->get()->map(fn (AgreementPayment $payment) => [
            $payment->agreement?->agreement_series,
            $payment->agreement?->owner?->name,
            $this->settings->formatDate($payment->payment_date, false, 'Y-m-d'),
            ucfirst($payment->status),
            $this->settings->formatAmount($payment->amount),
            $payment->reference,
            $payment->notes,
        ])->all();
        return ['title' => 'Owner Payout Report', 'columns' => ['Agreement', 'Owner', 'Date', 'Status', 'Amount', 'Reference', 'Notes'], 'rows' => $rows];
    }

    private function exactFilters(Builder $query, array $filters, array $columns): void
    {
        foreach ($columns as $column) {
            if (($filters[$column] ?? null) !== null && $filters[$column] !== '') {
                $query->where($column, $filters[$column]);
            }
        }
    }

    private function whereLike(Builder $query, string $column, ?string $value): void
    {
        if ($value !== null && $value !== '') {
            $query->where($column, 'like', '%'.$value.'%');
        }
    }

    private function whereSearch(Builder $query, ?string $search, array $columns): void
    {
        if ($search === null || $search === '') {
            return;
        }

        $query->where(function (Builder $query) use ($columns, $search) {
            foreach ($columns as $index => $column) {
                $method = $index === 0 ? 'where' : 'orWhere';
                $query->{$method}($column, 'like', '%'.$search.'%');
            }
        });
    }

    private function rangeFilter(Builder $query, string $column, ?string $minimum, ?string $maximum): void
    {
        if ($minimum !== null && $minimum !== '') {
            $query->where($column, '>=', $minimum);
        }
        if ($maximum !== null && $maximum !== '') {
            $query->where($column, '<=', $maximum);
        }
    }

    private function dateFilter(Builder $query, string $column, ?string $from, ?string $to): void
    {
        if ($from) $query->where($column, '>=', $from);
        if ($to) $query->where($column, '<', \Illuminate\Support\Carbon::parse($to)->addDay()->toDateString());
    }
}
