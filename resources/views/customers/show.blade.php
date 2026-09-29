@extends('layouts.app')

@section('title', 'Customer Profile | Car Rental & Fleet CRM')

@section('content')
@php
    $documentTypes = [
        'driving_license' => 'Driving Licence',
        'identity_kyc' => 'Identity / KYC',
        'other' => 'Other',
    ];
@endphp
<div class="container-fluid">
    <div class="crm-module-header crm-animate-fade-up">
        <div>
            <h4 class="crm-page-title">Customer Profile <span class="crm-hindi-translation">(ग्राहक प्रोफ़ाइल)</span></h4>
            <p class="crm-page-subtitle">{{ $customer->name }}</p>
        </div>
        <div class="d-flex gap-2">
            @can('permission', 'customers.edit')
                <a href="{{ route('customers.edit', $customer) }}" class="btn crm-secondary-btn"><i class="bi bi-pencil me-1"></i>Edit <span class="crm-hindi-translation">(संपादित करें)</span></a>
            @endcan
            <a href="{{ route('customers.index') }}" class="btn crm-primary-btn"><i class="bi bi-arrow-left me-1"></i>Back to Customers <span class="crm-hindi-translation">(ग्राहकों पर वापस)</span></a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12 col-xl-4">
            <div class="crm-card crm-animate-fade-up p-4 h-100">
                <div class="crm-user-table-profile mb-4">
                    @if($customer->profile_photo_path)
                        <img src="{{ asset('storage/'.$customer->profile_photo_path) }}" alt="{{ $customer->name }} profile photo" class="crm-table-avatar" style="width:56px;height:56px;object-fit:cover;border-radius:50%">
                    @else
                        <div class="crm-table-avatar" style="width:56px;height:56px;font-size:22px">{{ strtoupper(substr($customer->name, 0, 1)) }}</div>
                    @endif
                    <div><div class="crm-table-user-name">{{ $customer->name }}</div><div class="crm-table-user-id">Customer #{{ $customer->id }} <span class="crm-hindi-translation">(ग्राहक क्रमांक)</span></div></div>
                </div>
                <div class="mb-3">
                    <div class="crm-dashboard-label">Status <span class="crm-hindi-translation">(स्थिति)</span></div>
                    <span class="crm-status-badge {{ $customer->status === 'active' ? 'crm-status-active' : ($customer->status === 'blocked' ? 'crm-status-danger' : 'crm-status-inactive') }}"><span class="crm-status-dot"></span>{{ ucfirst($customer->status) }} <span class="crm-hindi-translation">({{ $customer->status === 'active' ? 'सक्रिय' : ($customer->status === 'blocked' ? 'प्रतिबंधित' : 'निष्क्रिय') }})</span></span>
                </div>
                <div class="mb-3"><div class="crm-dashboard-label">Phone <span class="crm-hindi-translation">(फ़ोन)</span></div><div>{{ $customer->phone }}</div></div>
                <div class="mb-3"><div class="crm-dashboard-label">Email <span class="crm-hindi-translation">(ईमेल)</span></div><div>{{ $customer->email ?: 'Not provided' }}</div></div>
                <div><div class="crm-dashboard-label">Date of Birth <span class="crm-hindi-translation">(जन्म तिथि)</span></div><div>{{ $crmFormatDate($customer->date_of_birth, false, 'M d, Y') ?? 'Not provided' }}</div></div>
            </div>
        </div>

        <div class="col-12 col-xl-8">
            <div class="crm-card crm-animate-fade-up p-4 mb-4">
                <h5 class="fw-bold mb-3">Driving Licence <span class="crm-hindi-translation">(ड्राइविंग लाइसेंस)</span></h5>
                <div class="row g-3">
                    <div class="col-md-4"><strong>Licence Number <span class="crm-hindi-translation">(लाइसेंस नंबर)</span>:</strong><div>{{ $customer->license_number ?: 'Not provided' }}</div></div>
                    <div class="col-md-4"><strong>Issued <span class="crm-hindi-translation">(जारी)</span>:</strong><div>{{ $crmFormatDate($customer->license_issued_at, false, 'M d, Y') ?? 'Not provided' }}</div></div>
                    <div class="col-md-4"><strong>Expires <span class="crm-hindi-translation">(समाप्त)</span>:</strong><div>{{ $crmFormatDate($customer->license_expires_at, false, 'M d, Y') ?? 'Not provided' }}</div></div>
                </div>
            </div>
            <div class="crm-card crm-animate-fade-up p-4">
                <h5 class="fw-bold mb-3">Address & Emergency Contact <span class="crm-hindi-translation">(पता और आपातकालीन संपर्क)</span></h5>
                <div class="row g-3">
                    <div class="col-12"><strong>Address <span class="crm-hindi-translation">(पता)</span>:</strong><div>{{ $customer->address ?: 'Not provided' }}</div></div>
                    <div class="col-md-3"><strong>City <span class="crm-hindi-translation">(शहर)</span>:</strong><div>{{ $customer->city ?: 'Not provided' }}</div></div>
                    <div class="col-md-3"><strong>State <span class="crm-hindi-translation">(राज्य)</span>:</strong><div>{{ $customer->state ?: 'Not provided' }}</div></div>
                    <div class="col-md-3"><strong>Country <span class="crm-hindi-translation">(देश)</span>:</strong><div>{{ $customer->country ?: 'Not provided' }}</div></div>
                    <div class="col-md-3"><strong>PIN <span class="crm-hindi-translation">(पिन)</span>:</strong><div>{{ $customer->pin_code ?: 'Not provided' }}</div></div>
                    <div class="col-md-6"><strong>Emergency Contact <span class="crm-hindi-translation">(आपातकालीन संपर्क)</span>:</strong><div>{{ $customer->emergency_contact_name ?: 'Not provided' }}</div></div>
                    <div class="col-md-6"><strong>Emergency Phone <span class="crm-hindi-translation">(आपातकालीन फ़ोन)</span>:</strong><div>{{ $customer->emergency_contact_phone ?: 'Not provided' }}</div></div>
                </div>
            </div>
        </div>
    </div>

    @if($customer->status === 'blocked' && $customer->restriction_reason)
        <div class="alert alert-warning mt-4"><strong>Restriction reason <span class="crm-hindi-translation">(प्रतिबंध का कारण)</span>:</strong> {{ $customer->restriction_reason }}</div>
    @endif

    <div class="crm-card crm-animate-fade-up p-4 mt-4">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
            <h5 class="fw-bold mb-0">KYC Documents <span class="crm-hindi-translation">(KYC दस्तावेज़)</span></h5>
            @can('permission', 'customers.edit')
                <a href="{{ route('customers.edit', $customer) }}" class="btn crm-secondary-btn btn-sm"><i class="bi bi-plus-lg me-1"></i>Add documents <span class="crm-hindi-translation">(दस्तावेज़ जोड़ें)</span></a>
            @endcan
        </div>
        @if($customer->documents->isNotEmpty())
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Type <span class="crm-hindi-translation">(प्रकार)</span></th><th>Preview <span class="crm-hindi-translation">(पूर्वावलोकन)</span></th><th>File <span class="crm-hindi-translation">(फ़ाइल)</span></th><th></th></tr></thead>
                    <tbody>
                        @foreach($customer->documents as $document)
                            <tr>
                                <td>{{ $documentTypes[$document->document_type] ?? ucfirst(str_replace('_', ' ', $document->document_type)) }}</td>
                                <td>
                                    @if(str_starts_with((string) $document->mime_type, 'image/'))
                                        <a href="{{ route('customers.documents.show', [$customer, $document]) }}" target="_blank" rel="noopener" aria-label="View {{ $document->original_name }}"><img src="{{ route('customers.documents.show', [$customer, $document]) }}" alt="{{ $document->original_name }}" class="crm-full-image crm-full-image--compact"></a>
                                    @else
                                        <i class="bi bi-file-earmark-pdf fs-4 text-muted" aria-label="Document file"></i>
                                    @endif
                                </td>
                                <td>{{ $document->original_name }}</td>
                                <td class="text-end"><a href="{{ route('customers.documents.show', [$customer, $document]) }}" target="_blank" rel="noopener" class="btn crm-secondary-btn btn-sm"><i class="bi bi-box-arrow-up-right me-1"></i>Open <span class="crm-hindi-translation">(खोलें)</span></a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-muted mb-0">No KYC documents uploaded <span class="crm-hindi-translation">(कोई KYC दस्तावेज़ अपलोड नहीं है)</span>.</p>
        @endif
    </div>

    @if($customer->notes)
        <div class="crm-card p-4 mt-4"><h5 class="fw-bold">Internal Notes <span class="crm-hindi-translation">(आंतरिक टिप्पणियाँ)</span></h5><p class="mb-0">{{ $customer->notes }}</p></div>
    @endif

    <div class="crm-card crm-animate-fade-up p-4 mt-4">
        <h5 class="fw-bold mb-3">Account History <span class="crm-hindi-translation">(खाते का इतिहास)</span></h5>
        @if($customer->histories->isNotEmpty())
            <div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Event <span class="crm-hindi-translation">(गतिविधि)</span></th><th>Change <span class="crm-hindi-translation">(बदलाव)</span></th><th>By <span class="crm-hindi-translation">(किसने)</span></th><th>Date <span class="crm-hindi-translation">(तिथि)</span></th></tr></thead><tbody>
                @foreach($customer->histories as $history)
                    <tr><td>{{ ucfirst(str_replace('_', ' ', $history->event_type)) }}</td><td>{{ $history->old_status ? ucfirst($history->old_status).' → ' : '' }}{{ ucfirst((string) $history->new_status) }}@if(data_get($history->metadata, 'restriction_reason'))<div class="small text-muted">{{ data_get($history->metadata, 'restriction_reason') }}</div>@endif</td><td>{{ $history->user?->name ?? 'System' }}</td><td>{{ $crmFormatDate($history->created_at, true, 'M d, Y H:i') }}</td></tr>
                @endforeach
            </tbody></table></div>
        @else
            <p class="text-muted mb-0">No account history available <span class="crm-hindi-translation">(खाते का कोई इतिहास उपलब्ध नहीं है)</span>.</p>
        @endif
    </div>

    <div class="crm-card crm-animate-fade-up p-4 mt-4">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
            <h5 class="fw-bold mb-0">Rental History <span class="crm-hindi-translation">(किराये का इतिहास)</span></h5>
            @can('permission', 'rentals.create')
                <a href="{{ route('rentals.create') }}" class="btn crm-secondary-btn btn-sm"><i class="bi bi-plus-lg me-1"></i>New Rental <span class="crm-hindi-translation">(नई बुकिंग)</span></a>
            @endcan
        </div>
        @if($customer->rentals->isNotEmpty())
            <div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Booking <span class="crm-hindi-translation">(बुकिंग)</span></th><th>Vehicle <span class="crm-hindi-translation">(गाड़ी)</span></th><th>Period <span class="crm-hindi-translation">(अवधि)</span></th><th>Status <span class="crm-hindi-translation">(स्थिति)</span></th><th>Total ({{ $crmCurrencySymbol }})</th></tr></thead><tbody>
                @foreach($customer->rentals as $rental)
                    <tr><td><a href="{{ route('rentals.show', $rental) }}">{{ $rental->rental_number }}</a></td><td>{{ $rental->vehicle?->name ?? 'Vehicle unavailable' }} · {{ $rental->vehicle?->registration_number }}</td><td>{{ $crmFormatDate($rental->starts_at, false, 'd M Y') }} – {{ $crmFormatDate($rental->expected_return_at, false, 'd M Y') }}</td><td>{{ ucfirst(str_replace('_', ' ', $rental->status)) }}</td><td>{{ $crmCurrencySymbol }}{{ number_format((float) $rental->total_amount, 2) }}</td></tr>
                @endforeach
            </tbody></table></div>
        @else
            <p class="text-muted mb-0">No rentals for this customer yet <span class="crm-hindi-translation">(इस ग्राहक की अभी कोई बुकिंग नहीं है)</span>.</p>
        @endif
    </div>
</div>
@endsection