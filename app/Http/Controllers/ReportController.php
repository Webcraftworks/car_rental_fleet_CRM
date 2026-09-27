<?php

namespace App\Http\Controllers;

use App\Services\ReportService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __construct(protected ReportService $reportService) {}

    public function index(Request $request): View
    {
        abort_unless($request->user()->can('permission', 'reports.view'), 403);
        $filters = $this->filters($request);
        $report = $this->reportService->build(...array_values($filters));
        return view('reports.index', compact('report', 'filters'));
    }

    public function export(Request $request): StreamedResponse
    {
        abort_unless($request->user()->can('permission', 'reports.view'), 403);
        $filters = $this->filters($request);
        $report = $this->reportService->build(...array_values($filters));
        $filename = strtolower(str_replace(' ', '-', $report['title'])).'-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($report) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, $report['columns']);
            foreach ($report['rows'] as $row) fputcsv($handle, $row);
            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function filters(Request $request): array
    {
        $type = $request->input('type', 'rentals');
        if (! in_array($type, ['rentals', 'payments', 'maintenance', 'owner_payouts'], true)) $type = 'rentals';
        return [
            'type' => $type,
            'date_from' => $request->input('date_from'),
            'date_to' => $request->input('date_to'),
            'status' => $request->input('status'),
            'entity_id' => $request->integer('entity_id') ?: null,
        ];
    }
}
