@extends('layouts.app')

@section('title', 'Owner Profile | Car Rental & Fleet CRM')

@section('content')

<div class="container-fluid">
    <div class="crm-module-header crm-animate-fade-up">
        <div>
            <h4 class="crm-page-title">Owner Profile</h4>
            <p class="crm-page-subtitle">
                {{ $owner->name }}
            </p>
        </div>

        <div class="d-flex gap-2">
            @can('permission', 'owners.edit')
                <a href="{{ route('owners.edit', $owner) }}" class="btn crm-secondary-btn">
                    <i class="bi bi-pencil me-1"></i>
                    Edit
                </a>
            @endcan
            <a href="{{ route('owners.index') }}" class="btn crm-primary-btn">
                <i class="bi bi-arrow-left me-1"></i>
                Back
            </a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12 col-xl-4">
            <div class="crm-card crm-animate-fade-up p-4">
                <div class="crm-user-table-profile mb-3">
                    <div class="crm-table-avatar" style="width: 56px; height: 56px; font-size: 22px;">{{ strtoupper(substr($owner->name, 0, 1)) }}</div>
                    <div>
                        <div class="crm-table-user-name">{{ $owner->name }}</div>
                        <div class="crm-table-user-id">Registration: {{ $owner->registration_number }}</div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="crm-dashboard-label">Status</div>
                    <span class="crm-status-badge {{ $owner->status === 'active' ? 'crm-status-active' : 'crm-status-inactive' }}">
                        <span class="crm-status-dot"></span>
                        {{ ucfirst($owner->status) }}
                    </span>
                </div>

                <div class="mb-3">
                    <div class="crm-dashboard-label">Agreement State</div>
                    <span class="crm-status-badge crm-status-active">
                        <span class="crm-status-dot"></span>
                        {{ ucfirst($owner->agreement_state) }}
                    </span>
                </div>

                <div class="mb-3">
                    <div class="crm-dashboard-label">Monthly Payout</div>
                    <div class="crm-dashboard-value" style="font-size: 24px;">${{ number_format((float) $owner->monthly_payout, 2) }}</div>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-8">
            <div class="crm-card crm-animate-fade-up p-4">
                <h5 class="fw-bold mb-3">Owner Summary</h5>
                <div class="row g-3">
                    <div class="col-md-6"><strong>Email:</strong> {{ $owner->email }}</div>
                    <div class="col-md-6"><strong>Phone:</strong> {{ $owner->phone ?: 'N/A' }}</div>
                    <div class="col-md-6"><strong>City:</strong> {{ $owner->city ?: 'N/A' }}</div>
                    <div class="col-md-6"><strong>Country:</strong> {{ $owner->country ?: 'N/A' }}</div>
                    <div class="col-12"><strong>Address:</strong> {{ $owner->address ?: 'N/A' }}</div>
                    <div class="col-md-6"><strong>KYC:</strong> {{ ucfirst($owner->kyc_status ?? 'pending') }}</div>
                    <div class="col-md-6"><strong>Bank:</strong> {{ $owner->bank_name ?: 'N/A' }}</div>
                    <div class="col-md-6"><strong>IBAN:</strong> {{ $owner->iban ?: 'N/A' }}</div>
                    <div class="col-md-6"><strong>SWIFT:</strong> {{ $owner->swift_code ?: 'N/A' }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
