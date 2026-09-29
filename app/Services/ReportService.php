<?php

namespace App\Services;

use App\Models\AgreementPayment;
use App\Models\Rental;
use App\Models\RentalPayment;
use App\Models\VehicleMaintenance;
use Illuminate\Database\Eloquent\Builder;

class ReportService
{
    public function __construct(private CrmSettingsService $settings) {}

    public function build(string $type, ?string $dateFrom, ?string $dateTo, ?string $status = null, ?int $entityId = null): array
    {
        return match ($type) {
            'payments' => $this->payments($dateFrom, $dateTo, $status, $entityId),
            'maintenance' => $this->maintenance($dateFrom, $dateTo, $status, $entityId),
            'owner_payouts' => $this->ownerPayouts($dateFrom, $dateTo, $status, $entityId),
            default => $this->rentals($dateFrom, $dateTo, $status, $entityId),
        };
    }

    private function rentals(?string $dateFrom, ?string $dateTo, ?string $status, ?int $vehicleId): array
    {
        $query = Rental::query()
            ->select(['id', 'customer_id', 'vehicle_id', 'rental_number', 'starts_at', 'expected_return_at', 'status', 'total_amount', 'advance_paid', 'balance_amount'])
            ->with(['customer:id,name', 'vehicle:id,name,registration_number'])
            ->latest('starts_at');
        $this->dateFilter($query, 'starts_at', $dateFrom, $dateTo);
        if ($status) $query->where('status', $status);
        if ($vehicleId) $query->where('vehicle_id', $vehicleId);
        $rows = $query->limit(1000)->get()->map(fn (Rental $rental) => [
            $rental->rental_number,
            $rental->customer?->name,
            $rental->vehicle?->registration_number,
            $this->settings->formatDate($rental->starts_at, true, 'Y-m-d H:i'),
            $this->settings->formatDate($rental->expected_return_at, true, 'Y-m-d H:i'),
            ucfirst($rental->status),
            $this->settings->formatAmount($rental->total_amount),
            $this->settings->formatAmount($rental->advance_paid),
            $this->settings->formatAmount($rental->balance_amount),
        ])->all();
        return ['title' => 'Rental Report', 'columns' => ['Rental', 'Customer', 'Vehicle', 'Start', 'Expected Return', 'Status', 'Total', 'Paid', 'Balance'], 'rows' => $rows];
    }

    private function payments(?string $dateFrom, ?string $dateTo, ?string $status, ?int $rentalId): array
    {
        $query = RentalPayment::query()
            ->select(['id', 'rental_id', 'payment_number', 'payment_date', 'transaction_type', 'category', 'status', 'amount', 'payment_method', 'reference'])
            ->with(['rental:id,rental_number,customer_id', 'rental.customer:id,name'])
            ->latest('payment_date');
        $this->dateFilter($query, 'payment_date', $dateFrom, $dateTo);
        if ($status) $query->where('status', $status);
        if ($rentalId) $query->where('rental_id', $rentalId);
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

    private function maintenance(?string $dateFrom, ?string $dateTo, ?string $status, ?int $vehicleId): array
    {
        $query = VehicleMaintenance::query()
            ->select(['id', 'vehicle_id', 'service_type', 'service_date', 'next_due_date', 'vendor', 'status', 'cost', 'downtime_days'])
            ->with('vehicle:id,registration_number')
            ->latest('service_date');
        $this->dateFilter($query, 'service_date', $dateFrom, $dateTo);
        if ($status) $query->where('status', $status);
        if ($vehicleId) $query->where('vehicle_id', $vehicleId);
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

    private function ownerPayouts(?string $dateFrom, ?string $dateTo, ?string $status, ?int $agreementId): array
    {
        $query = AgreementPayment::query()
            ->select(['id', 'agreement_id', 'payment_date', 'status', 'amount', 'reference', 'notes'])
            ->with(['agreement:id,owner_id,agreement_series', 'agreement.owner:id,name'])
            ->latest('payment_date');
        $this->dateFilter($query, 'payment_date', $dateFrom, $dateTo);
        if ($status) $query->where('status', $status);
        if ($agreementId) $query->where('agreement_id', $agreementId);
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

    private function dateFilter(Builder $query, string $column, ?string $from, ?string $to): void
    {
        if ($from) $query->where($column, '>=', $from);
        if ($to) $query->where($column, '<', \Illuminate\Support\Carbon::parse($to)->addDay()->toDateString());
    }

}
