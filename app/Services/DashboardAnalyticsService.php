<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardAnalyticsService
{
    /**
     * Build a dashboard payload using real database data when the CRM tables exist.
     */
    public function getAnalytics(string $period = '30d'): array
    {
        $range = $this->resolveRange($period);

        $kpis = [
            'total_fleet' => $this->countTableRows('vehicles'),
            'available_vehicles' => $this->countTableRows('vehicles', ['status' => 'available']),
            'reserved_vehicles' => $this->countTableRows('vehicles', ['status' => 'reserved']),
            'rented_vehicles' => $this->countTableRows('vehicles', ['status' => 'rented']),
            'maintenance_vehicles' => $this->countTableRows('vehicles', ['status' => 'maintenance']),
            'total_owners' => $this->countTableRows('owners'),
            'active_agreements' => $this->countTableRows('agreements', ['status' => 'active']),
            'agreement_expiry' => $this->countExpiringAgreements(),
            'total_customers' => $this->countTableRows('customers'),
            'active_rentals' => $this->countTableRows('rentals', ['status' => ['ongoing', 'extended', 'overdue']]),
            'today_pickup' => $this->countTableRows('rentals', ['status' => ['confirmed', 'ongoing']], 'starts_at', $range['day_start'], $range['day_end']),
            'today_return' => $this->countTableRows('rentals', ['status' => ['ongoing', 'extended', 'overdue']], 'expected_return_at', $range['day_start'], $range['day_end']),
            'pending_customer_payments' => $this->countPendingPayments(),
            'owner_payout_due' => $this->countOwnerPayouts(),
            'revenue' => $this->sumTableColumn('payments', 'amount', ['status' => 'paid']) + $this->sumTableColumn('rentals', 'total_amount', ['status' => 'completed']),
            'expenses' => $this->sumTableColumn('expenses', 'amount'),
        ];

        $kpis['estimated_profit'] = $kpis['revenue'] - $kpis['expenses'];

        $charts = [
            'revenue_by_period' => $this->buildRevenueSeries($period),
            'fleet_utilization' => [
                'labels' => ['Available', 'Reserved', 'Rented', 'Maintenance'],
                'values' => [
                    $kpis['available_vehicles'],
                    $kpis['reserved_vehicles'],
                    $kpis['rented_vehicles'],
                    $kpis['maintenance_vehicles'],
                ],
            ],
            'top_vehicles' => $this->buildTopVehicles(),
            'owner_summary' => $this->buildOwnerSummary(),
        ];

        $tables = [
            'upcoming_returns' => $this->buildUpcomingReturns(),
            'expiries' => $this->buildExpiringItems(),
        ];

        return [
            'success' => true,
            'period' => $period,
            'kpis' => $kpis,
            'charts' => $charts,
            'tables' => $tables,
        ];
    }

    protected function resolveRange(string $period): array
    {
        $now = now();

        return match ($period) {
            '7d' => [
                'day_start' => $now->copy()->subDays(6)->startOfDay(),
                'day_end' => $now->copy()->endOfDay(),
                'start' => $now->copy()->subDays(6)->startOfDay(),
                'end' => $now->copy()->endOfDay(),
            ],
            'month' => [
                'day_start' => $now->copy()->startOfMonth(),
                'day_end' => $now->copy()->endOfDay(),
                'start' => $now->copy()->startOfMonth(),
                'end' => $now->copy()->endOfDay(),
            ],
            'quarter' => [
                'day_start' => $now->copy()->startOfQuarter(),
                'day_end' => $now->copy()->endOfDay(),
                'start' => $now->copy()->startOfQuarter(),
                'end' => $now->copy()->endOfDay(),
            ],
            'year' => [
                'day_start' => $now->copy()->startOfYear(),
                'day_end' => $now->copy()->endOfDay(),
                'start' => $now->copy()->startOfYear(),
                'end' => $now->copy()->endOfDay(),
            ],
            default => [
                'day_start' => $now->copy()->startOfDay(),
                'day_end' => $now->copy()->endOfDay(),
                'start' => $now->copy()->subDays(29)->startOfDay(),
                'end' => $now->copy()->endOfDay(),
            ],
        };
    }

    protected function countTableRows(string $table, array $filters = [], ?string $dateColumn = null, $start = null, $end = null): int
    {
        if (! Schema::hasTable($table)) {
            return 0;
        }

        $query = DB::table($table);

        foreach ($filters as $column => $value) {
            if (! Schema::hasColumn($table, $column)) {
                continue;
            }

            if (is_array($value)) {
                $query->whereIn($column, $value);
            } else {
                $query->where($column, $value);
            }
        }

        if ($dateColumn !== null && Schema::hasColumn($table, $dateColumn)) {
            if ($start !== null) {
                $query->where($dateColumn, '>=', $start);
            }

            if ($end !== null) {
                $query->where($dateColumn, '<=', $end);
            }
        }

        return (int) $query->count();
    }

    protected function sumTableColumn(string $table, string $column, array $filters = [], ?string $dateColumn = null, $start = null, $end = null): float
    {
        if (! Schema::hasTable($table) || ! Schema::hasColumn($table, $column)) {
            return 0.0;
        }

        $query = DB::table($table)->whereNotNull($column);

        foreach ($filters as $field => $value) {
            if (! Schema::hasColumn($table, $field)) {
                continue;
            }

            if (is_array($value)) {
                $query->whereIn($field, $value);
            } else {
                $query->where($field, $value);
            }
        }

        if ($dateColumn !== null && Schema::hasColumn($table, $dateColumn)) {
            if ($start !== null) {
                $query->where($dateColumn, '>=', $start);
            }

            if ($end !== null) {
                $query->where($dateColumn, '<=', $end);
            }
        }

        return (float) $query->sum($column);
    }

    protected function countPendingPayments(): int
    {
        $tables = ['payments', 'customer_payments'];

        foreach ($tables as $table) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            $query = DB::table($table);
            $statusColumns = ['status', 'payment_status'];

            foreach ($statusColumns as $column) {
                if (Schema::hasColumn($table, $column)) {
                    $query->whereIn($column, ['pending', 'overdue', 'unpaid', 'not_paid']);
                }
            }

            if (Schema::hasColumn($table, 'paid_at')) {
                $query->orWhereNull('paid_at');
            }

            if (Schema::hasColumn($table, 'is_paid')) {
                $query->orWhere('is_paid', false);
            }

            if ($query->count() > 0) {
                return (int) $query->count();
            }
        }

        return 0;
    }

    protected function countOwnerPayouts(): int
    {
        $tables = ['owner_payouts', 'owner_payments', 'payouts'];

        foreach ($tables as $table) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            $query = DB::table($table);

            if (Schema::hasColumn($table, 'status')) {
                $query->whereIn('status', ['pending', 'due', 'overdue']);
            }

            if (Schema::hasColumn($table, 'paid_at')) {
                $query->whereNull('paid_at');
            }

            if ($query->count() > 0) {
                return (int) $query->count();
            }
        }

        return 0;
    }

    protected function countExpiringAgreements(): int
    {
        $table = 'agreements';

        if (! Schema::hasTable($table)) {
            return 0;
        }

        $dateColumns = ['expiry_date', 'expires_at', 'end_date'];

        foreach ($dateColumns as $column) {
            if (! Schema::hasColumn($table, $column)) {
                continue;
            }

            $count = DB::table($table)
                ->where($column, '>=', now()->startOfDay())
                ->where($column, '<=', now()->copy()->addDays(30)->endOfDay())
                ->count();

            if ($count > 0) {
                return (int) $count;
            }
        }

        return 0;
    }

    protected function buildRevenueSeries(string $period): array
    {
        $labels = [];
        $values = [];

        $paymentTables = ['payments', 'transactions'];
        $dateColumn = 'created_at';

        foreach ($paymentTables as $table) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            $query = DB::table($table);
            if (Schema::hasColumn($table, 'amount')) {
                $query->select(DB::raw('DATE(created_at) as label'), DB::raw('SUM(amount) as total'));

                if (Schema::hasColumn($table, 'status')) {
                    $query->whereIn('status', ['paid', 'completed']);
                }

                $result = $query
                    ->where('created_at', '>=', now()->copy()->subDays(29)->startOfDay())
                    ->groupBy(DB::raw('DATE(created_at)'))
                    ->orderBy(DB::raw('DATE(created_at)'))
                    ->get();

                foreach ($result as $row) {
                    $labels[] = $row->label;
                    $values[] = (float) $row->total;
                }

                return [
                    'labels' => $labels,
                    'values' => $values,
                ];
            }
        }

        if (Schema::hasTable('rentals')
            && Schema::hasColumn('rentals', 'completed_at')
            && Schema::hasColumn('rentals', 'total_amount')) {
            $range = $this->resolveRange($period);
            $result = DB::table('rentals')
                ->select(DB::raw('DATE(completed_at) as label'), DB::raw('SUM(total_amount) as total'))
                ->where('status', 'completed')
                ->whereBetween('completed_at', [$range['start'], $range['end']])
                ->groupBy(DB::raw('DATE(completed_at)'))
                ->orderBy(DB::raw('DATE(completed_at)'))
                ->get();

            return [
                'labels' => $result->pluck('label')->all(),
                'values' => $result->pluck('total')->map(fn ($total) => (float) $total)->all(),
            ];
        }

        return [
            'labels' => [],
            'values' => [],
        ];
    }

    protected function buildTopVehicles(): array
    {
        if (! Schema::hasTable('vehicles')) {
            return [];
        }

        if (! Schema::hasColumn('vehicles', 'revenue')) {
            return [];
        }

        return DB::table('vehicles')
            ->select('name', 'revenue')
            ->whereNotNull('revenue')
            ->orderByDesc('revenue')
            ->limit(5)
            ->get()
            ->map(fn ($vehicle) => [
                'label' => $vehicle->name ?? 'Vehicle',
                'value' => (float) $vehicle->revenue,
            ])
            ->toArray();
    }

    protected function buildOwnerSummary(): array
    {
        if (! Schema::hasTable('owners')) {
            return [];
        }

        $select = ['name'];
        $valueColumn = 'fleet_count';
        $payoutColumn = 'payout_due';

        if (! Schema::hasColumn('owners', $valueColumn) && ! Schema::hasColumn('owners', 'fleet')) {
            return [];
        }

        return DB::table('owners')
            ->select('name', DB::raw('COALESCE(fleet_count, fleet, 0) as fleet_count'), DB::raw('COALESCE(payout_due, 0) as payout_due'))
            ->orderByDesc('fleet_count')
            ->limit(5)
            ->get()
            ->map(fn ($owner) => [
                'label' => $owner->name ?? 'Owner',
                'value' => (int) ($owner->fleet_count ?? 0),
                'secondary' => '₹' . number_format((float) ($owner->payout_due ?? 0), 2),
            ])
            ->toArray();
    }

    protected function buildUpcomingReturns(): array
    {
        $tables = ['rentals'];

        foreach ($tables as $table) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            $dateColumn = collect(['return_date', 'expected_return_date', 'expected_return_at'])
                ->first(fn ($column) => Schema::hasColumn($table, $column));

            if ($dateColumn === null) {
                continue;
            }

            return DB::table($table)
                ->select('id', 'vehicle_id', 'customer_id', $dateColumn)
                ->where($dateColumn, '>=', now()->startOfDay())
                ->where($dateColumn, '<=', now()->copy()->addDays(14)->endOfDay())
                ->when(Schema::hasColumn($table, 'status'), fn ($query) => $query->whereIn('status', ['confirmed', 'ongoing', 'extended', 'overdue']))
                ->orderBy($dateColumn)
                ->limit(5)
                ->get()
                ->map(fn ($item) => [
                    'label' => 'Booking #' . ($item->id ?? 'N/A'),
                    'date' => $item->{$dateColumn} ?? now()->toDateString(),
                ])
                ->toArray();
        }

        return [];
    }

    protected function buildExpiringItems(): array
    {
        $sources = [
            ['table' => 'agreements', 'columns' => ['expiry_date', 'expires_at', 'end_date']],
            ['table' => 'customers', 'columns' => ['license_expires_at']],
            ['table' => 'documents', 'columns' => ['expiry_date', 'expires_at']],
            ['table' => 'maintenance', 'columns' => ['next_service_at', 'due_date', 'expiry_date']],
        ];

        foreach ($sources as $source) {
            $table = $source['table'];

            if (! Schema::hasTable($table)) {
                continue;
            }

            foreach ($source['columns'] as $column) {
                if (! Schema::hasColumn($table, $column)) {
                    continue;
                }

                $items = DB::table($table)
                    ->select('id', $column)
                    ->where($column, '>=', now()->startOfDay())
                    ->where($column, '<=', now()->copy()->addDays(30)->endOfDay())
                    ->orderBy($column)
                    ->limit(5)
                    ->get();

                if ($items->isNotEmpty()) {
                    return $items->map(fn ($item) => [
                        'label' => 'Record #' . ($item->id ?? 'N/A'),
                        'date' => $item->{$column} ?? now()->toDateString(),
                    ])->toArray();
                }
            }
        }

        return [];
    }
}
