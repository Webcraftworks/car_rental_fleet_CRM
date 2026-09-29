@extends('layouts.app')

@section('title', 'Agreement Details | Car Rental & Fleet CRM')

@section('content')
<div class="container-fluid">
    <div class="crm-module-header crm-animate-fade-up">
        <div>
            <h4 class="crm-page-title">Agreement Details <span class="crm-hindi-translation">(समझौते की जानकारी)</span></h4>
            <p class="crm-page-subtitle">
                {{ $agreement->agreement_series ?: 'Agreement #' . $agreement->id }}
            </p>
        </div>

        <div class="d-flex gap-2 flex-wrap">
            @can('permission', 'agreements.edit')
                <a href="{{ route('agreements.edit', $agreement) }}" class="btn crm-secondary-btn">
                    <i class="bi bi-pencil me-1"></i>
                    Edit <span class="crm-hindi-translation">(बदलें)</span>
                </a>
            @endcan
            @if($agreement->vehicle_id)
                @can('permission', 'agreements.view')
                    <a href="{{ route('vehicle-inspections.show', [$agreement->vehicle_id, 'onboarding']) }}" class="btn crm-secondary-btn">
                        <i class="bi bi-clipboard-check me-1"></i>
                        Car Inspection <span class="crm-hindi-translation">(गाड़ी जाँच)</span>
                    </a>
                @endcan
            @endif
            <a href="{{ route('agreements.index') }}" class="btn crm-primary-btn">
                <i class="bi bi-arrow-left me-1"></i>
                Back <span class="crm-hindi-translation">(वापस)</span>
            </a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12 col-xl-4">
            <div class="crm-card crm-animate-fade-up p-4">
                <div class="crm-user-table-profile mb-3">
                    <div class="crm-table-avatar" style="width: 56px; height: 56px; font-size: 20px;">{{ strtoupper(substr((string) $agreement->agreement_series, 0, 1)) }}</div>
                    <div>
                        <div class="crm-table-user-name">{{ $agreement->agreement_series ?: 'Agreement #' . $agreement->id }}</div>
                        <div class="crm-table-user-id">Owner agreement <span class="crm-hindi-translation">(मालिक का समझौता)</span></div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="crm-dashboard-label">Status <span class="crm-hindi-translation">(स्थिति)</span></div>
                    <span class="crm-status-badge {{ $agreement->getStatusBadgeClass() }}">
                        <span class="crm-status-dot"></span>
                        {{ $agreement->getStatusLabel() }}
                    </span>
                </div>

                <div class="mb-3">
                    <div class="crm-dashboard-label">Monthly Owner Rent <span class="crm-hindi-translation">(मालिक को मासिक किराया)</span></div>
                    <div class="crm-dashboard-value" style="font-size: 24px;">{{ $crmCurrencySymbol }}{{ number_format((float) $agreement->monthly_rent, 2) }}</div>
                </div>

                <div class="mb-3">
                    <div class="crm-dashboard-label">Security / Advance <span class="crm-hindi-translation">(जमानत / अग्रिम)</span></div>
                    <div class="crm-dashboard-value">{{ $crmCurrencySymbol }}{{ number_format((float) $agreement->security_deposit, 2) }}</div>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-8">
            <div class="crm-card crm-animate-fade-up p-4">
                <h5 class="fw-bold mb-3">Agreement Information <span class="crm-hindi-translation">(समझौते का विवरण)</span></h5>
                <div class="row g-3">
                    <div class="col-md-6"><strong>Owner <span class="crm-hindi-translation">(मालिक)</span>:</strong> {{ $agreement->owner?->name ?? 'N/A' }}</div>
                    <div class="col-md-6"><strong>Vehicle <span class="crm-hindi-translation">(गाड़ी)</span>:</strong> {{ $agreement->vehicle_reference ?: 'Not assigned' }}</div>
                    <div class="col-md-6"><strong>Start Date <span class="crm-hindi-translation">(शुरू होने की तारीख)</span>:</strong> {{ $crmFormatDate($agreement->start_date, false, 'M d, Y') ?? 'N/A' }}</div>
                    <div class="col-md-6"><strong>End Date <span class="crm-hindi-translation">(समाप्ति की तारीख)</span>:</strong> {{ $crmFormatDate($agreement->end_date, false, 'M d, Y') ?? 'N/A' }}</div>
                    <div class="col-md-6"><strong>Duration <span class="crm-hindi-translation">(अवधि)</span>:</strong> {{ $agreement->duration_days ?? 0 }} days</div>
                    <div class="col-md-6"><strong>Payment Due Day <span class="crm-hindi-translation">(भुगतान की तारीख)</span>:</strong> {{ $agreement->payment_due_day ?? 'N/A' }}</div>
                    <div class="col-md-6"><strong>Renewal Option <span class="crm-hindi-translation">(नवीनीकरण विकल्प)</span>:</strong> {{ ucfirst(str_replace('_', ' ', $agreement->renewal_option ?? 'none')) }}</div>
                    <div class="col-md-6"><strong>Expiry <span class="crm-hindi-translation">(समाप्ति)</span>:</strong> {{ $crmFormatDate($agreement->expiry_date, false, 'M d, Y') ?? 'Not set' }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-1">
        <div class="col-12 col-xl-6">
            <div class="crm-card crm-animate-fade-up p-4">
                <h5 class="fw-bold mb-3">Owner Information <span class="crm-hindi-translation">(मालिक की जानकारी)</span></h5>
                <div class="row g-3">
                    <div class="col-12"><strong>Name <span class="crm-hindi-translation">(नाम)</span>:</strong> {{ $agreement->owner?->name ?? 'N/A' }}</div>
                    <div class="col-md-6"><strong>Email <span class="crm-hindi-translation">(ईमेल)</span>:</strong> {{ $agreement->owner?->email ?? 'N/A' }}</div>
                    <div class="col-md-6"><strong>Phone <span class="crm-hindi-translation">(फोन)</span>:</strong> {{ $agreement->owner?->phone ?? 'N/A' }}</div>
                    <div class="col-12"><strong>Address <span class="crm-hindi-translation">(पता)</span>:</strong> {{ $agreement->owner?->address ?? 'N/A' }}</div>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-6">
            <div class="crm-card crm-animate-fade-up p-4">
                <h5 class="fw-bold mb-3">Terms & Document <span class="crm-hindi-translation">(शर्तें और दस्तावेज़)</span></h5>
                <div class="mb-3">
                    <strong>Terms <span class="crm-hindi-translation">(शर्तें)</span>:</strong>
                    <p class="mb-0 mt-2">{{ $agreement->terms ?: 'No terms added.' }}</p>
                </div>
                <div>
                    <strong>Document <span class="crm-hindi-translation">(दस्तावेज़)</span>:</strong>
                    @if($agreement->document_path)
                        <div class="mt-2">
                            <a href="{{ route('agreements.document', $agreement) }}" target="_blank" class="btn crm-secondary-btn btn-sm">
                                <i class="bi bi-download me-1"></i>
                                {{ $agreement->document_name ?? 'Download agreement document' }}
                            </a>
                        </div>
                    @endif
                    @foreach($agreement->documents as $document)
                        <div class="agreement-saved-document mt-2">
                            @if(str_starts_with((string) $document->mime_type, 'image/'))
                                <a href="{{ route('agreements.documents.show', [$agreement, $document]) }}" target="_blank" rel="noopener">
                                    <img src="{{ route('agreements.documents.show', [$agreement, $document]) }}" alt="{{ $document->document_name }}" class="agreement-document-image">
                                </a>
                            @endif
                            <a href="{{ route('agreements.documents.show', [$agreement, $document]) }}" target="_blank" rel="noopener" class="btn crm-secondary-btn btn-sm">
                                <i class="bi bi-download me-1"></i>{{ $document->document_name }}
                            </a>
                        </div>
                    @endforeach
                    @if(!$agreement->document_path && $agreement->documents->isEmpty())
                        <p class="mb-0 mt-2 text-muted">No agreement document uploaded <span class="crm-hindi-translation">(समझौते का दस्तावेज़ अपलोड नहीं है)</span>.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-1">
        <div class="col-12 col-xl-6">
            <div class="crm-card crm-animate-fade-up p-4">
                @php
                    $ownerPaid = (float) $agreement->payments->where('status', 'paid')->sum('amount');
                    $ownerPending = (float) $agreement->payments->whereIn('status', ['pending', 'overdue'])->sum('amount');
                @endphp
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3"><h5 class="fw-bold mb-0">Owner Payouts <span class="crm-hindi-translation">(मालिक भुगतान)</span></h5><div class="text-end"><div class="crm-dashboard-label">Paid / Pending</div><strong>{{ $crmCurrencySymbol }}{{ number_format($ownerPaid, 2) }} / {{ $crmCurrencySymbol }}{{ number_format($ownerPending, 2) }}</strong></div></div>
                @can('permission', 'agreements.edit')
                    <form method="POST" action="{{ route('agreements.payments.store', $agreement) }}" data-owner-payout-form class="border rounded p-3 mb-4">
                        @csrf
                        <div class="row g-3 align-items-end">
                            <div class="col-12 col-md-4"><label class="form-label crm-form-label" for="payout_amount">Amount ({{ $crmCurrencySymbol }}) <span class="crm-hindi-translation">(राशि)</span></label><input id="payout_amount" type="number" name="amount" class="form-control crm-form-control" min="0.01" step="0.01" required></div>
                            <div class="col-12 col-md-4"><label class="form-label crm-form-label" for="payout_date">Payment Date <span class="crm-hindi-translation">(भुगतान तारीख़)</span></label><input id="payout_date" type="date" name="payment_date" class="form-control crm-form-control" value="{{ now()->format('Y-m-d') }}" required></div>
                            <div class="col-12 col-md-4"><label class="form-label crm-form-label" for="payout_status">Status <span class="crm-hindi-translation">(स्थिति)</span></label><select id="payout_status" name="status" class="form-select crm-form-control" required><option value="paid">Paid (भुगतान किया)</option><option value="pending">Pending (बाकी)</option></select></div>
                            <div class="col-12 col-md-8"><label class="form-label crm-form-label" for="payout_reference">Reference <span class="crm-hindi-translation">(संदर्भ)</span></label><input id="payout_reference" type="text" name="reference" class="form-control crm-form-control" maxlength="120"></div>
                            <div class="col-12 col-md-4"><button type="submit" class="btn crm-primary-btn w-100"><i class="bi bi-wallet2 me-1"></i>Record Payout</button></div>
                            <div class="col-12"><label class="form-label crm-form-label" for="payout_notes">Notes <span class="crm-hindi-translation">(टिप्पणी)</span></label><input id="payout_notes" type="text" name="notes" class="form-control crm-form-control" maxlength="500"></div>
                        </div>
                        <div class="small text-danger mt-2 d-none" data-payout-error role="alert"></div>
                    </form>
                @endcan
                @if($agreement->payments->isNotEmpty())
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Amount ({{ $crmCurrencySymbol }}) <span class="crm-hindi-translation">(राशि)</span></th>
                                    <th>Status</th>
                                    <th>Reference</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($agreement->payments as $payment)
                                    <tr>
                                        <td>{{ $crmFormatDate($payment->payment_date, false, 'M d, Y') }}</td>
                                        <td>{{ $crmCurrencySymbol }}{{ number_format((float) $payment->amount, 2) }}</td>
                                        <td>{{ ucfirst($payment->status) }}</td>
                                        <td>{{ $payment->reference ?: '—' }}</td>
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
                <h5 class="fw-bold mb-3">Agreement Timeline <span class="crm-hindi-translation">(समझौते की गतिविधियाँ)</span></h5>
                @if($agreement->histories->isNotEmpty())
                    <div class="timeline">
                        @foreach($agreement->histories as $history)
                            <div class="d-flex mb-3">
                                <div class="me-3 text-primary">
                                    <i class="bi bi-circle-fill"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold">{{ $history->event_type }}</div>
                                    <div class="small text-muted">{{ $crmFormatDate($history->created_at, true, 'M d, Y H:i') }}</div>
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('[data-owner-payout-form]');
    const error = document.querySelector('[data-payout-error]');

    form?.addEventListener('submit', async function (event) {
        event.preventDefault();
        error?.classList.add('d-none');
        const button = form.querySelector('button[type="submit"]');
        button.disabled = true;
        try {
            const response = await fetch(form.action, { method: 'POST', headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, body: new FormData(form) });
            const data = await response.json();
            if (!response.ok) throw new Error(Object.values(data.errors || {}).flat()[0] || data.message || 'Unable to record payout.');
            window.location.reload();
        } catch (submissionError) {
            if (error) { error.textContent = submissionError.message; error.classList.remove('d-none'); }
        } finally {
            button.disabled = false;
        }
    });
});
</script>
@endpush
