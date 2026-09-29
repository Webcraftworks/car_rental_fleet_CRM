@extends('layouts.app')

@section('title', 'Owner Agreement Bills | Car Rental & Fleet CRM')

@section('content')
<div class="container-fluid">
    <div class="crm-module-header crm-animate-fade-up">
        <div>
            <h4 class="crm-page-title">Owner Agreement Bills <span class="crm-hindi-translation">(मालिक समझौता बिल)</span></h4>
            <p class="crm-page-subtitle">Open a printable agreement and monthly payout record for an owner.</p>
        </div>
        @can('permission', 'agreements.view')
            <a href="{{ route('agreements.index') }}" class="btn crm-secondary-btn"><i class="bi bi-file-earmark-text me-1"></i>Agreements</a>
        @endcan
    </div>

    <div class="crm-card crm-animate-fade-up p-3 p-lg-4">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr><th>Agreement</th><th>Owner</th><th>Vehicle</th><th>Monthly Rent</th><th>Term</th><th>Payments</th><th class="text-end">Bill</th></tr></thead>
                <tbody>
                    @forelse($agreements as $agreement)
                        <tr>
                            <td>@can('permission', 'agreements.view')<a href="{{ route('agreements.show', $agreement) }}" class="fw-semibold">{{ $agreement->agreement_series ?: 'Agreement #'.$agreement->id }}</a>@else<strong>{{ $agreement->agreement_series ?: 'Agreement #'.$agreement->id }}</strong>@endcan<div class="small text-muted">{{ $agreement->getStatusLabel() }}</div></td>
                            <td>{{ $agreement->owner?->name ?? 'Owner unavailable' }}</td>
                            <td>{{ $agreement->vehicle_reference ?: ($agreement->vehicle?->registration_number ?? 'Not assigned') }}</td>
                            <td>{{ $crmCurrencySymbol }}{{ number_format((float) $agreement->monthly_rent, 2) }}</td>
                            <td>{{ $crmFormatDate($agreement->start_date, false, 'M d, Y') ?? 'N/A' }} – {{ $crmFormatDate($agreement->end_date, false, 'M d, Y') ?? 'N/A' }}</td>
                            <td>{{ $agreement->payments_count }}</td>
                            <td class="text-end"><a href="{{ route('agreement-bills.show', $agreement) }}" class="btn crm-primary-btn btn-sm"><i class="bi bi-printer me-1"></i>Print / PDF</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7"><p class="text-muted text-center my-3">No owner agreements are available yet.</p></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
