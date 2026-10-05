@extends('layouts.app')

@section('title', $isEdit ? 'Edit Agreement' : 'Add Agreement')

@section('content')

@php
    $isEdit = $isEdit ?? false;
    $agreement = $agreement ?? null;
@endphp

<div class="crm-form-page">
    <div class="crm-module-header mb-4">
        <div>
            <h1 class="crm-page-title">{{ $isEdit ? 'Edit Agreement' : 'Add Agreement' }} <span class="crm-hindi-translation">{{ $isEdit ? '(समझौता बदलें)' : '(समझौता जोड़ें)' }}</span></h1>
            <p class="crm-page-subtitle">
                {{ $isEdit ? 'Update agreement terms, dates and owner obligations.' : 'Create a new owner agreement and tie it to the relevant owner profile.' }}
                <span class="crm-hindi-translation">(मालिक और गाड़ी के बीच समझौते की जानकारी भरें।)</span>
            </p>
        </div>

        <a href="{{ route('agreements.index') }}" class="btn crm-secondary-btn">
            <i class="bi bi-arrow-left me-1"></i>
            Back to Agreements <span class="crm-hindi-translation">(समझौतों पर वापस)</span>
        </a>
    </div>

    <div class="card crm-form-card">
        <div class="card-body">
            <form id="agreementForm" method="POST" action="{{ $isEdit ? route('agreements.update', $agreement) : route('agreements.store') }}" enctype="multipart/form-data" novalidate>
                @csrf

                @if($isEdit)
                    @method('PUT')
                @endif

                <div class="crm-form-section">
                    <div class="crm-form-section-header">
                        <div class="crm-form-section-icon">
                            <i class="bi bi-file-earmark-text"></i>
                        </div>
                        <div>
                            <h5>Agreement Details <span class="crm-hindi-translation">(समझौते की जानकारी)</span></h5>
                                                <p>Owner, vehicle and contract status <span class="crm-hindi-translation">(मालिक, गाड़ी और समझौते की स्थिति)</span>.</p>
                        </div>
                    </div>

                    <div class="row g-4">
                        <div class="col-md-6">
                            <label for="agreement_series" class="form-label crm-form-label">Agreement Series <span class="crm-hindi-translation">(समझौता क्रमांक)</span></label>
                                <input type="text" id="agreement_series" name="agreement_series" class="form-control crm-form-control" value="{{ old('agreement_series', $agreement?->agreement_series ?? $agreementSeries ?? '') }}" readonly>
                        </div>

                        <div class="col-md-6">
                            <label for="status" class="form-label crm-form-label">Status <span class="crm-hindi-translation">(स्थिति)</span></label>
                                <select id="status" name="status" class="form-select crm-form-control @error('status') is-invalid @enderror">
                                <option value="draft" {{ old('status', $agreement?->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="active" {{ old('status', $agreement?->status) === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="expiring_soon" {{ old('status', $agreement?->status) === 'expiring_soon' ? 'selected' : '' }}>Expiring Soon</option>
                                <option value="expired" {{ old('status', $agreement?->status) === 'expired' ? 'selected' : '' }}>Expired</option>
                                <option value="terminated" {{ old('status', $agreement?->status) === 'terminated' ? 'selected' : '' }}>Terminated</option>
                            </select>
                            <div class="invalid-feedback d-block" id="error-status">@error('status') {{ $message }} @enderror</div>
                            <div class="form-text crm-hindi-translation">Draft = मसौदा; Active = चालू; Expiring Soon = जल्द समाप्त; Expired = समाप्त; Terminated = रद्द।</div>
                        </div>

                        <div class="col-md-6">
                            <label for="owner_id" class="form-label crm-form-label">Owner <span class="crm-hindi-translation">(मालिक)</span></label>
                                <select id="owner_id" name="owner_id" class="form-select crm-form-control @error('owner_id') is-invalid @enderror">
                                <option value="">Select owner</option>
                                @foreach($owners as $owner)
                                    <option value="{{ $owner->id }}" {{ old('owner_id', $agreement?->owner_id) == $owner->id ? 'selected' : '' }}>{{ $owner->name ?: 'Unnamed Owner' }} ({{ $owner->owner_series }})</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback d-block" id="error-owner_id">@error('owner_id') {{ $message }} @enderror</div>
                        </div>

                        <div class="col-md-6">
                            <label for="vehicle_reference" class="form-label crm-form-label">Vehicle / Fleet Reference <span class="crm-hindi-translation">(गाड़ी / वाहन बेड़ा क्रमांक)</span></label>
                                <input type="text" id="vehicle_reference" name="vehicle_reference" class="form-control crm-form-control @error('vehicle_reference') is-invalid @enderror" value="{{ old('vehicle_reference', $agreement?->vehicle_reference) }}" placeholder="SUV-101, VAN-503...">
                            <div class="invalid-feedback d-block" id="error-vehicle_reference">@error('vehicle_reference') {{ $message }} @enderror</div>
                        </div>
                    </div>
                </div>

                <div class="crm-form-section">
                    <div class="crm-form-section-header">
                        <div class="crm-form-section-icon">
                            <i class="bi bi-calendar3"></i>
                        </div>
                        <div>
                            <h5>Contract Period <span class="crm-hindi-translation">(समझौते की अवधि)</span></h5>
                            <p>Agreement dates, duration and payment schedule <span class="crm-hindi-translation">(तारीखें, अवधि और भुगतान का समय)</span>.</p>
                        </div>
                    </div>

                    <div class="row g-4">
                        <div class="col-md-3">
                            <label for="start_date" class="form-label crm-form-label">Start Date <span class="crm-hindi-translation">(शुरू होने की तारीख)</span></label>
                            <input type="text" id="start_date" name="start_date" data-flatpickr data-date-format="Y-m-d" class="form-control crm-form-control @error('start_date') is-invalid @enderror" value="{{ old('start_date', optional($agreement?->start_date)->format('Y-m-d')) }}" placeholder="Select start date" autocomplete="off">
                            <div class="invalid-feedback d-block" id="error-start_date">@error('start_date') {{ $message }} @enderror</div>
                        </div>

                        <div class="col-md-3">
                            <label for="end_date" class="form-label crm-form-label">End Date <span class="crm-hindi-translation">(समाप्ति की तारीख)</span></label>
                            <input type="text" id="end_date" name="end_date" data-flatpickr data-date-format="Y-m-d" class="form-control crm-form-control @error('end_date') is-invalid @enderror" value="{{ old('end_date', optional($agreement?->end_date)->format('Y-m-d')) }}" placeholder="Select end date" autocomplete="off">
                            <div class="invalid-feedback d-block" id="error-end_date">@error('end_date') {{ $message }} @enderror</div>
                        </div>

                        <div class="col-md-3">
                            <label for="monthly_rent" class="form-label crm-form-label">Monthly Owner Rent ({{ $crmCurrencySymbol }}) <span class="crm-hindi-translation">(मालिक को मासिक किराया, भारतीय रुपये)</span></label>
                            <input type="number" id="monthly_rent" name="monthly_rent" step="0.01" min="0" class="form-control crm-form-control @error('monthly_rent') is-invalid @enderror" value="{{ old('monthly_rent', $agreement?->monthly_rent) }}" placeholder="0.00">
                            <div class="invalid-feedback d-block" id="error-monthly_rent">@error('monthly_rent') {{ $message }} @enderror</div>
                        </div>

                        <div class="col-md-3">
                            <label for="payment_due_day" class="form-label crm-form-label">Payment Due Day <span class="crm-hindi-translation">(भुगतान की तारीख)</span></label>
                            <input type="number" id="payment_due_day" name="payment_due_day" min="1" max="31" class="form-control crm-form-control @error('payment_due_day') is-invalid @enderror" value="{{ old('payment_due_day', $agreement?->payment_due_day ?? 5) }}" placeholder="5">
                            <div class="invalid-feedback d-block" id="error-payment_due_day">@error('payment_due_day') {{ $message }} @enderror</div>
                        </div>

                        <div class="col-md-4">
                            <label for="security_deposit" class="form-label crm-form-label">Security / Advance ({{ $crmCurrencySymbol }}) <span class="crm-hindi-translation">(जमानत / अग्रिम, भारतीय रुपये)</span></label>
                            <input type="number" id="security_deposit" name="security_deposit" step="0.01" min="0" class="form-control crm-form-control @error('security_deposit') is-invalid @enderror" value="{{ old('security_deposit', $agreement?->security_deposit) }}" placeholder="0.00">
                            <div class="invalid-feedback d-block" id="error-security_deposit">@error('security_deposit') {{ $message }} @enderror</div>
                        </div>

                        <div class="col-md-4">
                            <label for="renewal_option" class="form-label crm-form-label">Renewal Option <span class="crm-hindi-translation">(नवीनीकरण विकल्प)</span></label>
                            <select id="renewal_option" name="renewal_option" class="form-select crm-form-control @error('renewal_option') is-invalid @enderror">
                                <option value="none" {{ old('renewal_option', $agreement?->renewal_option) === 'none' ? 'selected' : '' }}>None</option>
                                <option value="auto_renewal" {{ old('renewal_option', $agreement?->renewal_option) === 'auto_renewal' ? 'selected' : '' }}>Auto Renewal</option>
                                <option value="manual_review" {{ old('renewal_option', $agreement?->renewal_option) === 'manual_review' ? 'selected' : '' }}>Manual Review</option>
                            </select>
                            <div class="invalid-feedback d-block" id="error-renewal_option">@error('renewal_option') {{ $message }} @enderror</div>
                            <div class="form-text crm-hindi-translation">None = नहीं; Auto Renewal = अपने-आप नवीनीकरण; Manual Review = मालिक से पूछकर नवीनीकरण।</div>
                        </div>

                        <div class="col-md-4">
                            <label for="vehicle_id" class="form-label crm-form-label">Internal Vehicle ID <span class="crm-hindi-translation">(आंतरिक गाड़ी ID)</span></label>
                            <input type="number" id="vehicle_id" name="vehicle_id" min="0" class="form-control crm-form-control @error('vehicle_id') is-invalid @enderror" value="{{ old('vehicle_id', $agreement?->vehicle_id) }}" placeholder="Vehicle id if linked">
                            <div class="invalid-feedback d-block" id="error-vehicle_id">@error('vehicle_id') {{ $message }} @enderror</div>
                        </div>
                    </div>
                </div>

                <div class="crm-form-section">
                    <div class="crm-form-section-header">
                        <div class="crm-form-section-icon">
                            <i class="bi bi-file-earmark-arrow-up"></i>
                        </div>
                        <div>
                            <h5>Documents & Terms <span class="crm-hindi-translation">(दस्तावेज़ और शर्तें)</span></h5>
                            <p>Upload the signed agreement and enter its terms <span class="crm-hindi-translation">(हस्ताक्षरित समझौता अपलोड करें और शर्तें लिखें)</span>.</p>
                        </div>
                    </div>

                    <div class="row g-4">
                        <div class="col-12">
                            <label for="terms" class="form-label crm-form-label">Terms & Conditions <span class="crm-hindi-translation">(नियम और शर्तें)</span></label>
                            <textarea id="terms" name="terms" class="form-control crm-form-control @error('terms') is-invalid @enderror" rows="5" placeholder="Describe the agreement terms, obligations and conditions.">{{ old('terms', $agreement?->terms) }}</textarea>
                            <div class="invalid-feedback d-block" id="error-terms">@error('terms') {{ $message }} @enderror</div>
                        </div>

                        <div class="col-12">
                            <label class="form-label crm-form-label">Agreement Documents <span class="crm-hindi-translation">(समझौते के दस्तावेज़)</span></label>
                            <div class="agreement-document-picker" data-agreement-document-picker tabindex="0" role="button" aria-describedby="agreementDocumentHelp">
                                <input type="file" id="documents" name="documents[]" class="visually-hidden" data-agreement-document-input accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png" multiple>
                                <div class="agreement-document-picker-icon"><i class="bi bi-cloud-arrow-up"></i></div>
                                <div class="agreement-document-picker-copy">
                                    <strong data-agreement-document-name>Drop files here or browse <span class="crm-hindi-translation">(फाइलें यहाँ डालें या चुनें)</span></strong>
                                    <small id="agreementDocumentHelp">Up to 10 files; images up to 1 MB, other files up to 5 MB <span class="crm-hindi-translation">(अधिकतम 10 फ़ाइलें; तस्वीर 1 MB, अन्य फ़ाइल 5 MB तक)</span></small>
                                </div>
                                <button type="button" class="btn crm-secondary-btn btn-sm" data-agreement-document-browse>
                                    <i class="bi bi-folder2-open me-1"></i>Browse <span class="crm-hindi-translation">(फाइल चुनें)</span>
                                </button>
                            </div>
                            @if($errors->has('documents') || $errors->has('documents.*'))
                                <small class="invalid-feedback d-block" id="error-documents">{{ $errors->first('documents') ?: $errors->first('documents.*') }}</small>
                            @endif
                            <small class="small text-danger mt-2 d-none" data-agreement-document-error role="alert"></small>
                            <div class="agreement-document-preview mt-3 d-none" data-agreement-document-preview aria-live="polite"></div>
                            @if($agreement?->document_path || $agreement?->documents?->isNotEmpty())
                                <div class="mt-3" data-agreement-existing-document>
                                    <div class="small fw-semibold mb-2">Existing files <span class="crm-hindi-translation">(पहले से अपलोड फाइलें)</span></div>
                                    @if($agreement?->document_path)
                                    <a href="{{ route('agreements.document', $agreement) }}" target="_blank" class="btn crm-secondary-btn btn-sm">
                                        <i class="bi bi-download me-1"></i>
                                        View Existing Document <span class="crm-hindi-translation">(मौजूदा दस्तावेज़ देखें)</span>
                                    </a>
                                    @endif
                                    @foreach($agreement?->documents ?? [] as $existingDocument)
                                        <a href="{{ route('agreements.documents.show', [$agreement, $existingDocument]) }}" target="_blank" class="btn crm-secondary-btn btn-sm me-1 mb-1">
                                            <i class="bi bi-download me-1"></i>{{ $existingDocument->document_name }}
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <div class="col-12">
                            <label for="notes" class="form-label crm-form-label">Notes <span class="crm-hindi-translation">(टिप्पणियाँ)</span></label>
                            <textarea id="notes" name="notes" class="form-control crm-form-control @error('notes') is-invalid @enderror" rows="3" placeholder="Internal notes for the agreement.">{{ old('notes', $agreement?->notes) }}</textarea>
                            <div class="invalid-feedback d-block" id="error-notes">@error('notes') {{ $message }} @enderror</div>
                        </div>
                    </div>
                </div>

                <div class="crm-form-actions">
                    <button type="submit" class="btn crm-primary-btn">
                        <i class="bi {{ $isEdit ? 'bi-check-lg' : 'bi-plus-lg' }} me-1"></i>
                        {{ $isEdit ? 'Update Agreement' : 'Save Agreement' }} <span class="crm-hindi-translation">{{ $isEdit ? '(समझौता अपडेट करें)' : '(समझौता सेव करें)' }}</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
