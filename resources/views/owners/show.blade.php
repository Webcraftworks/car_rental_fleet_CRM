@extends('layouts.app')

@section('title', 'Owner Profile | Car Rental & Fleet CRM')

@section('content')

<div class="container-fluid">
    <div class="crm-module-header crm-animate-fade-up">
        <div>
            <h4 class="crm-page-title">Owner Profile <span class="crm-hindi-translation">(मालिक की जानकारी)</span></h4>
            <p class="crm-page-subtitle">
                {{ $owner->name ?: 'Unnamed Owner' }}@if(!$owner->name) <span class="crm-hindi-translation">(बिना नाम का मालिक)</span>@endif
            </p>
        </div>

        <div class="d-flex gap-2">
            @can('permission', 'owners.edit')
                <a href="{{ route('owners.edit', $owner) }}" class="btn crm-secondary-btn">
                    <i class="bi bi-pencil me-1"></i>
                    Edit <span class="crm-hindi-translation">(बदलें)</span>
                </a>
            @endcan
            <a href="{{ route('owners.index') }}" class="btn crm-primary-btn">
                <i class="bi bi-arrow-left me-1"></i>
                Back <span class="crm-hindi-translation">(वापस)</span>
            </a>
        </div>
    </div>

    <div class="crm-card crm-animate-fade-up p-4 mb-4">
        <h5 class="fw-bold mb-3">Owner Photos <span class="crm-hindi-translation">(मालिक की तस्वीरें)</span></h5>
        @if($owner->images->isNotEmpty())
            <div class="row g-3" data-owner-image-gallery>
                @foreach($owner->images as $image)
                    <div class="col-6 col-md-4 col-xl-3">
                        <a href="{{ asset('storage/'.$image->path) }}" target="_blank" rel="noopener" aria-label="Open {{ $image->original_name }}">
                            <img src="{{ asset('storage/'.$image->path) }}" alt="{{ $image->original_name }}" class="crm-full-image">
                        </a>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-muted mb-0">No owner photos have been uploaded yet.</p>
        @endif
    </div>

    <div class="row g-4">
        <div class="col-12 col-xl-4">
            <div class="crm-card crm-animate-fade-up p-4">
                <div class="crm-user-table-profile mb-3">
                    <div class="crm-table-avatar" style="width: 56px; height: 56px; font-size: 22px;">{{ strtoupper(substr((string) $owner->name, 0, 1)) }}</div>
                    <div>
                        <div class="crm-table-user-name">{{ $owner->name ?: 'Unnamed Owner' }}</div>
                        <div class="crm-table-user-id">Owner Series <span class="crm-hindi-translation">(मालिक क्रमांक)</span>: {{ $owner->owner_series }}</div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="crm-dashboard-label">Status <span class="crm-hindi-translation">(स्थिति)</span></div>
                    <span class="crm-status-badge {{ $owner->status === 'active' ? 'crm-status-active' : 'crm-status-inactive' }}">
                        <span class="crm-status-dot"></span>
                        {{ ucfirst($owner->status) }}
                    </span>
                </div>

                <div class="mb-3">
                    <div class="crm-dashboard-label">Agreement State <span class="crm-hindi-translation">(समझौते की स्थिति)</span></div>
                    <span class="crm-status-badge crm-status-active">
                        <span class="crm-status-dot"></span>
                        {{ ucfirst($owner->agreement_state) }}
                    </span>
                </div>

                <div class="mb-3">
                    <div class="crm-dashboard-label">Monthly Payout <span class="crm-hindi-translation">(मासिक भुगतान)</span></div>
                    <div class="crm-dashboard-value" style="font-size: 24px;">{{ $crmCurrencySymbol }}{{ number_format((float) $owner->monthly_payout, 2) }}</div>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-8">
            <div class="crm-card crm-animate-fade-up p-4">
                <h5 class="fw-bold mb-3">Owner Summary <span class="crm-hindi-translation">(मालिक का सार)</span></h5>
                <div class="row g-3">
                    <div class="col-md-6"><strong>Email <span class="crm-hindi-translation">(ईमेल)</span>:</strong> {{ $owner->email }}</div>
                    <div class="col-md-6"><strong>Phone <span class="crm-hindi-translation">(फोन)</span>:</strong> {{ $owner->phone ?: 'N/A' }}</div>
                    <div class="col-md-6"><strong>City <span class="crm-hindi-translation">(शहर)</span>:</strong> {{ $owner->city ?: 'N/A' }}</div>
                    <div class="col-md-6"><strong>State <span class="crm-hindi-translation">(राज्य)</span>:</strong> {{ $owner->state ?: 'N/A' }}</div>
                    <div class="col-md-6"><strong>Country <span class="crm-hindi-translation">(देश)</span>:</strong> {{ $owner->country ?: 'N/A' }}</div>
                    <div class="col-md-6"><strong>PIN Code <span class="crm-hindi-translation">(पिन कोड)</span>:</strong> {{ $owner->pin_code ?: 'N/A' }}</div>
                    <div class="col-12"><strong>Address <span class="crm-hindi-translation">(पता)</span>:</strong> {{ $owner->address ?: 'N/A' }}</div>
                    <div class="col-md-6"><strong>KYC <span class="crm-hindi-translation">(पहचान सत्यापन)</span>:</strong> {{ ucfirst($owner->kyc_status ?? 'pending') }}</div>
                    <div class="col-md-6"><strong>Bank <span class="crm-hindi-translation">(बैंक)</span>:</strong> {{ $owner->bank_name ?: 'N/A' }}</div>
                    <div class="col-md-6"><strong>IFSC Code <span class="crm-hindi-translation">(बैंक शाखा कोड)</span>:</strong> {{ $owner->ifsc_code ?: 'N/A' }}</div>
                </div>
            </div>
        </div>
    </div>

    @php
        $ownerStatementPaid = $owner->agreements->flatMap->payments->where('status', 'paid')->sum('amount');
        $ownerStatementPending = $owner->agreements->flatMap->payments->whereIn('status', ['pending', 'overdue'])->sum('amount');
    @endphp
    <div class="crm-card crm-animate-fade-up p-4 mt-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3"><h5 class="fw-bold mb-0">Payout Statement <span class="crm-hindi-translation">(मालिक भुगतान विवरण)</span></h5><div class="d-flex gap-3"><div><div class="crm-dashboard-label">Paid</div><strong>{{ $crmCurrencySymbol }}{{ number_format((float) $ownerStatementPaid, 2) }}</strong></div><div><div class="crm-dashboard-label">Pending</div><strong>{{ $crmCurrencySymbol }}{{ number_format((float) $ownerStatementPending, 2) }}</strong></div></div></div>
        @if($owner->agreements->isNotEmpty())
            <div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Agreement</th><th>Vehicle</th><th>Monthly Rent</th><th>Paid</th><th>Pending</th><th>Status</th></tr></thead><tbody>
                @foreach($owner->agreements as $agreement)
                    <tr><td><a href="{{ route('agreements.show', $agreement) }}">{{ $agreement->agreement_series ?: 'Agreement #'.$agreement->id }}</a></td><td>{{ $agreement->vehicle_reference ?: 'Not assigned' }}</td><td>{{ $crmCurrencySymbol }}{{ number_format((float) $agreement->monthly_rent, 2) }}</td><td>{{ $crmCurrencySymbol }}{{ number_format((float) $agreement->payments->where('status', 'paid')->sum('amount'), 2) }}</td><td>{{ $crmCurrencySymbol }}{{ number_format((float) $agreement->payments->whereIn('status', ['pending', 'overdue'])->sum('amount'), 2) }}</td><td>{{ ucfirst(str_replace('_', ' ', $agreement->status)) }}</td></tr>
                @endforeach
            </tbody></table></div>
        @else
            <p class="text-muted mb-0">No owner agreements or payout records yet.</p>
        @endif
    </div>
</div>

@endsection
