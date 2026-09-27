@extends('layouts.app')

@section('title', 'Reports & Exports | Car Rental & Fleet CRM')

@section('content')
<div class="container-fluid">
    <div class="crm-module-header crm-animate-fade-up"><div><h4 class="crm-page-title">Reports & Exports <span class="crm-hindi-translation">(रिपोर्ट और निर्यात)</span></h4><p class="crm-page-subtitle">Filter operational and financial data, then export the same result as CSV.</p></div></div>
    <div class="crm-card crm-animate-fade-up p-4 mb-4">
        <form method="GET" action="{{ route('reports.index') }}" class="row g-3 align-items-end">
            <div class="col-12 col-md-3"><label class="form-label crm-form-label" for="report_type">Report <span class="crm-hindi-translation">(रिपोर्ट)</span></label><select id="report_type" name="type" class="form-select crm-form-control"><option value="rentals" @selected($filters['type'] === 'rentals')>Rentals</option><option value="payments" @selected($filters['type'] === 'payments')>Customer Payments</option><option value="maintenance" @selected($filters['type'] === 'maintenance')>Maintenance Expenses</option><option value="owner_payouts" @selected($filters['type'] === 'owner_payouts')>Owner Payouts</option></select></div>
            <div class="col-12 col-md-2"><label class="form-label crm-form-label" for="date_from">From <span class="crm-hindi-translation">(से)</span></label><input id="date_from" type="text" name="date_from" data-flatpickr data-date-format="Y-m-d" value="{{ $filters['date_from'] }}" placeholder="Select date" autocomplete="off" class="form-control crm-form-control"></div>
            <div class="col-12 col-md-2"><label class="form-label crm-form-label" for="date_to">To <span class="crm-hindi-translation">(तक)</span></label><input id="date_to" type="text" name="date_to" data-flatpickr data-date-format="Y-m-d" value="{{ $filters['date_to'] }}" placeholder="Select date" autocomplete="off" class="form-control crm-form-control"></div>
            <div class="col-12 col-md-2"><label class="form-label crm-form-label" for="status">Status</label><input id="status" type="text" name="status" value="{{ $filters['status'] }}" placeholder="Optional" class="form-control crm-form-control"></div>
            <div class="col-12 col-md-3 d-flex gap-2"><button type="submit" class="btn crm-primary-btn"><i class="bi bi-funnel me-1"></i>Apply</button><a href="{{ route('reports.export', request()->query()) }}" class="btn crm-secondary-btn"><i class="bi bi-download me-1"></i>CSV</a></div>
        </form>
    </div>
    <div class="crm-card crm-animate-fade-up p-4"><div class="d-flex justify-content-between align-items-center gap-2 mb-3"><h5 class="fw-bold mb-0">{{ $report['title'] }}</h5><span class="text-muted small">{{ count($report['rows']) }} records</span></div>
        @if($report['rows'])<div class="table-responsive"><table class="table align-middle mb-0"><thead><tr>@foreach($report['columns'] as $column)<th>{{ $column }}</th>@endforeach</tr></thead><tbody>@foreach($report['rows'] as $row)<tr>@foreach($row as $value)<td>{{ $value ?? '—' }}</td>@endforeach</tr>@endforeach</tbody></table></div>@else<p class="text-muted mb-0">No records match the selected filters.</p>@endif
    </div>
</div>
@endsection
