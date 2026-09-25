@extends('layouts.app')

@section('title', 'Agreement Details | Car Rental & Fleet CRM')

@section('content')
<div class="container-fluid">
    <div class="crm-module-header crm-animate-fade-up">
        <div>
            <h4 class="crm-page-title">Agreement Details</h4>
            <p class="crm-page-subtitle">
                {{ $agreement->agreement_reference }}
            </p>
        </div>

        <div class="d-flex gap-2">
            @can('permission', 'agreements.edit')
                <a href="{{ route('agreements.edit', $agreement) }}" class="btn crm-secondary-btn">
                    <i class="bi bi-pencil me-1"></i>
                    Edit
                </a>
            @endcan
            <a href="{{ route('agreements.index') }}" class="btn crm-primary-btn">
                <i class="bi bi-arrow-left me-1"></i>
                Back
            </a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12 col-xl-4">
            <div class="crm-card crm-animate-fade-up p-4">
                <div class="crm-user-table-profile mb-3">
                    <div class="crm-table-avatar" style="width: 56px; height: 56px; font-size: 20px;">{{ strtoupper(substr($agreement->agreement_reference, 0, 1)) }}</div>
                    <div>
                        <div class="crm-table-user-name">{{ $agreement->agreement_reference }}</div>
                        <div class="crm-table-user-id">Owner agreement</div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="crm-dashboard-label">Status</div>
                    <span class="crm-status-badge {{ $agreement->getStatusBadgeClass() }}">
                        <span class="crm-status-dot"></span>
                        {{ $agreement->getStatusLabel() }}
                    </span>
                </div>

                <div class="mb-3">
                    <div class="crm-dashboard-label">Monthly Owner Rent</div>
                    <div class="crm-dashboard-value" style="font-size: 24px;">${{ number_format((float) $agreement->monthly_rent, 2) }}</div>
                </div>

                <div class="mb-3">
                    <div class="crm-dashboard-label">Security / Advance</div>
                    <div class="crm-dashboard-value">${{ number_format((float) $agreement->security_deposit, 2) }}</div>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-8">
            <div class="crm-card crm-animate-fade-up p-4">
                <h5 class="fw-bold mb-3">Agreement Information</h5>
                <div class="row g-3">
                    <div class="col-md-6"><strong>Owner:</strong> {{ $agreement->owner?->name ?? 'N/A' }}</div>
                    <div class="col-md-6"><strong>Vehicle:</strong> {{ $agreement->vehicle_reference ?: 'Not assigned' }}</div>
                    <div class="col-md-6"><strong>Start Date:</strong> {{ $agreement->start_date?->format('M d, Y') ?? 'N/A' }}</div>
                    <div class="col-md-6"><strong>End Date:</strong> {{ $agreement->end_date?->format('M d, Y') ?? 'N/A' }}</div>
                    <div class="col-md-6"><strong>Duration:</strong> {{ $agreement->duration_days ?? 0 }} days</div>
                    <div class="col-md-6"><strong>Payment Due Day:</strong> {{ $agreement->payment_due_day ?? 'N/A' }}</div>
                    <div class="col-md-6"><strong>Renewal Option:</strong> {{ ucfirst(str_replace('_', ' ', $agreement->renewal_option ?? 'none')) }}</div>
                    <div class="col-md-6"><strong>Expiry:</strong> {{ $agreement->expiry_date?->format('M d, Y') ?? 'Not set' }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-1">
        <div class="col-12 col-xl-6">
            <div class="crm-card crm-animate-fade-up p-4">
                <h5 class="fw-bold mb-3">Owner Information</h5>
                <div class="row g-3">
                    <div class="col-12"><strong>Name:</strong> {{ $agreement->owner?->name ?? 'N/A' }}</div>
                    <div class="col-md-6"><strong>Email:</strong> {{ $agreement->owner?->email ?? 'N/A' }}</div>
                    <div class="col-md-6"><strong>Phone:</strong> {{ $agreement->owner?->phone ?? 'N/A' }}</div>
                    <div class="col-12"><strong>Address:</strong> {{ $agreement->owner?->address ?? 'N/A' }}</div>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-6">
            <div class="crm-card crm-animate-fade-up p-4">
                <h5 class="fw-bold mb-3">Terms & Document</h5>
                <div class="mb-3">
                    <strong>Terms:</strong>
                    <p class="mb-0 mt-2">{{ $agreement->terms ?: 'No terms added.' }}</p>
                </div>
                <div>
                    <strong>Document:</strong>
                    @if($agreement->document_path)
                        <div class="mt-2">
                            <a href="{{ asset('storage/' . $agreement->document_path) }}" target="_blank" class="btn crm-secondary-btn btn-sm">
                                <i class="bi bi-download me-1"></i>
                                {{ $agreement->document_name ?? 'Download agreement document' }}
                            </a>
                        </div>
                    @else
                        <p class="mb-0 mt-2 text-muted">No agreement document uploaded.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-1">
        <div class="col-12 col-xl-6">
            <div class="crm-card crm-animate-fade-up p-4">
                <h5 class="fw-bold mb-3">Payment History</h5>
                @if($agreement->payments->isNotEmpty())
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($agreement->payments as $payment)
                                    <tr>
                                        <td>{{ $payment->payment_date?->format('M d, Y') }}</td>
                                        <td>${{ number_format((float) $payment->amount, 2) }}</td>
                                        <td>{{ ucfirst($payment->status) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="crm-empty-state">
                        <div class="crm-state-icon">
                            <i class="bi bi-wallet2"></i>
                        </div>
                        <h6>No Payment History</h6>
                        <p>No payment entries have been recorded for this agreement.</p>
                    </div>
                @endif
            </div>
        </div>

        <div class="col-12 col-xl-6">
            <div class="crm-card crm-animate-fade-up p-4">
                <h5 class="fw-bold mb-3">Agreement Timeline</h5>
                @if($agreement->histories->isNotEmpty())
                    <div class="timeline">
                        @foreach($agreement->histories as $history)
                            <div class="d-flex mb-3">
                                <div class="me-3 text-primary">
                                    <i class="bi bi-circle-fill"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold">{{ $history->event_type }}</div>
                                    <div class="small text-muted">{{ $history->created_at?->format('M d, Y H:i') }}</div>
                                    <div class="mt-1">{{ $history->message }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="crm-empty-state">
                        <div class="crm-state-icon">
                            <i class="bi bi-clock-history"></i>
                        </div>
                        <h6>No Timeline Entries</h6>
                        <p>This agreement has not recorded any history yet.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
