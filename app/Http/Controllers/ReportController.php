<?php

namespace App\Http\Controllers;

use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __construct(
        protected ReportService $reportService,
        protected \App\Services\ExcelReportExporter $excelReportExporter,
    ) {}

    public function index(Request $request): View
    {
        abort_unless($request->user()->can('permission', 'reports.view'), 403);
        $filters = $this->filters($request);
        $report = $this->reportService->build($filters);
        return view('reports.index', compact('report', 'filters'));
    }

    public function export(Request $request): BinaryFileResponse|StreamedResponse
    {
        abort_unless($request->user()->can('permission', 'reports.view'), 403);
        $filters = $this->filters($request);
        $report = $this->reportService->build($filters);
        $format = $filters['format'] ?? 'csv';
        $extension = $format === 'excel' ? 'xlsx' : 'csv';
        $filename = strtolower(str_replace(' ', '-', $report['title'])).'-'.now()->format('Ymd-His').'.'.$extension;

        if ($format === 'excel') {
            $path = $this->excelReportExporter->create($report);

            return response()->download($path, $filename, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ])->deleteFileAfterSend(true);
        }

        return response()->streamDownload(function () use ($report) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, $report['columns']);
            foreach ($report['rows'] as $row) {
                fputcsv($handle, array_map(fn ($value) => $this->safeCsvValue($value), $row));
            }
            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function filters(Request $request): array
    {
        $validated = $request->validate([
            'type' => ['nullable', Rule::in(['customers', 'owners', 'vehicles', 'bookings', 'rentals', 'payments', 'maintenance', 'owner_payouts'])],
            'format' => ['nullable', Rule::in(['csv', 'excel'])],
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:date_from'],
            'license_expires_from' => ['nullable', 'date_format:Y-m-d'],
            'license_expires_to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:license_expires_from'],
            'date_of_birth_from' => ['nullable', 'date_format:Y-m-d'],
            'date_of_birth_to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:date_of_birth_from'],
            'license_issued_from' => ['nullable', 'date_format:Y-m-d'],
            'license_issued_to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:license_issued_from'],
            'return_from' => ['nullable', 'date_format:Y-m-d'],
            'return_to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:return_from'],
            'status' => ['nullable', 'string', 'max:50'],
            'entity_id' => ['nullable', 'integer', 'min:1'],
            'query' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'emergency_contact_name' => ['nullable', 'string', 'max:255'],
            'emergency_contact_phone' => ['nullable', 'string', 'max:50'],
            'restriction_reason' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'state' => ['nullable', 'string', 'max:255'],
            'country' => ['nullable', 'string', 'max:255'],
            'license_number' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'pin_code' => ['nullable', 'string', 'max:20'],
            'agreement_state' => ['nullable', Rule::in(['active', 'expired', 'pending'])],
            'kyc_status' => ['nullable', Rule::in(['verified', 'pending', 'rejected'])],
            'owner_series' => ['nullable', 'string', 'max:255'],
            'bank_name' => ['nullable', 'string', 'max:255'],
            'payout_min' => ['nullable', 'numeric', 'min:0'],
            'payout_max' => ['nullable', 'numeric', 'min:0', 'gte:payout_min'],
            'owner_id' => ['nullable', 'integer', 'min:1'],
            'make' => ['nullable', 'string', 'max:255'],
            'model' => ['nullable', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:255'],
            'fuel_type' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'color' => ['nullable', 'string', 'max:255'],
            'year' => ['nullable', 'integer', 'between:1900,2100'],
            'seating_capacity' => ['nullable', 'integer', 'min:1', 'max:99'],
            'odometer_min' => ['nullable', 'numeric', 'min:0'],
            'odometer_max' => ['nullable', 'numeric', 'min:0', 'gte:odometer_min'],
            'registration_number' => ['nullable', 'string', 'max:255'],
            'daily_rate_min' => ['nullable', 'numeric', 'min:0'],
            'daily_rate_max' => ['nullable', 'numeric', 'min:0', 'gte:daily_rate_min'],
            'rental_type' => ['nullable', Rule::in(['daily', 'weekly', 'monthly', 'custom', 'long_term'])],
            'customer_id' => ['nullable', 'integer', 'min:1'],
            'vehicle_id' => ['nullable', 'integer', 'min:1'],
            'rental_number' => ['nullable', 'string', 'max:255'],
            'pickup_location' => ['nullable', 'string', 'max:255'],
            'dropoff_location' => ['nullable', 'string', 'max:255'],
            'customer_query' => ['nullable', 'string', 'max:255'],
            'vehicle_query' => ['nullable', 'string', 'max:255'],
            'total_min' => ['nullable', 'numeric', 'min:0'],
            'total_max' => ['nullable', 'numeric', 'min:0', 'gte:total_min'],
            'balance_min' => ['nullable', 'numeric', 'min:0'],
            'balance_max' => ['nullable', 'numeric', 'min:0', 'gte:balance_min'],
            'advance_min' => ['nullable', 'numeric', 'min:0'],
            'advance_max' => ['nullable', 'numeric', 'min:0', 'gte:advance_min'],
        ]);

        return array_merge(array_fill_keys([
            'license_expires_from', 'license_expires_to', 'query', 'email', 'phone',
            'date_of_birth_from', 'date_of_birth_to', 'license_issued_from', 'license_issued_to',
            'return_from', 'return_to',
            'address', 'pin_code', 'city', 'state', 'country', 'license_number',
            'emergency_contact_name', 'emergency_contact_phone', 'restriction_reason',
            'agreement_state', 'kyc_status', 'owner_series', 'bank_name',
            'payout_min', 'payout_max', 'owner_id',
            'make', 'model', 'category', 'fuel_type', 'location', 'color', 'year',
            'seating_capacity', 'odometer_min', 'odometer_max',
            'registration_number', 'daily_rate_min', 'daily_rate_max', 'rental_type',
            'customer_id', 'vehicle_id', 'rental_number', 'pickup_location',
            'dropoff_location', 'customer_query', 'vehicle_query', 'total_min',
            'total_max', 'balance_min', 'balance_max', 'advance_min', 'advance_max',
        ], null), $validated, [
            'type' => $validated['type'] ?? 'rentals',
            'date_from' => $validated['date_from'] ?? null,
            'date_to' => $validated['date_to'] ?? null,
            'license_expires_from' => $validated['license_expires_from'] ?? null,
            'license_expires_to' => $validated['license_expires_to'] ?? null,
            'status' => $validated['status'] ?? null,
            'entity_id' => $validated['entity_id'] ?? null,
            'query' => $validated['query'] ?? null,
            'format' => $validated['format'] ?? 'csv',
        ]);
    }

    private function safeCsvValue(mixed $value): mixed
    {
        if (is_string($value) && preg_match('/^[\s]*[=+\-@]/', $value)) {
            return "'".$value;
        }

        return $value;
    }
}
