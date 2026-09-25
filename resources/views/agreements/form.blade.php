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
            <h1 class="crm-page-title">{{ $isEdit ? 'Edit Agreement' : 'Add Agreement' }}</h1>
            <p class="crm-page-subtitle">
                {{ $isEdit ? 'Update agreement terms, dates and owner obligations.' : 'Create a new owner agreement and tie it to the relevant owner profile.' }}
            </p>
        </div>

        <a href="{{ route('agreements.index') }}" class="btn crm-secondary-btn">
            <i class="bi bi-arrow-left me-1"></i>
            Back to Agreements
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
                            <h5>Agreement Details</h5>
                            <p>Reference numbers, ownership and contract status.</p>
                        </div>
                    </div>

                    <div class="row g-4">
                        <div class="col-md-6">
                            <label for="agreement_reference" class="form-label crm-form-label">Agreement Reference <span class="text-danger">*</span></label>
                            <input type="text" id="agreement_reference" name="agreement_reference" class="form-control crm-form-control @error('agreement_reference') is-invalid @enderror" value="{{ old('agreement_reference', $agreement?->agreement_reference) }}" placeholder="AGR-2026-001" maxlength="150">
                            <div class="invalid-feedback d-block" id="error-agreement_reference">@error('agreement_reference') {{ $message }} @enderror</div>
                        </div>

                        <div class="col-md-6">
                            <label for="status" class="form-label crm-form-label">Status <span class="text-danger">*</span></label>
                            <select id="status" name="status" class="form-select crm-form-control @error('status') is-invalid @enderror">
                                <option value="draft" {{ old('status', $agreement?->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="active" {{ old('status', $agreement?->status) === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="expiring_soon" {{ old('status', $agreement?->status) === 'expiring_soon' ? 'selected' : '' }}>Expiring Soon</option>
                                <option value="expired" {{ old('status', $agreement?->status) === 'expired' ? 'selected' : '' }}>Expired</option>
                                <option value="terminated" {{ old('status', $agreement?->status) === 'terminated' ? 'selected' : '' }}>Terminated</option>
                            </select>
                            <div class="invalid-feedback d-block" id="error-status">@error('status') {{ $message }} @enderror</div>
                        </div>

                        <div class="col-md-6">
                            <label for="owner_id" class="form-label crm-form-label">Owner <span class="text-danger">*</span></label>
                            <select id="owner_id" name="owner_id" class="form-select crm-form-control @error('owner_id') is-invalid @enderror">
                                <option value="">Select owner</option>
                                @foreach($owners as $owner)
                                    <option value="{{ $owner->id }}" {{ old('owner_id', $agreement?->owner_id) == $owner->id ? 'selected' : '' }}>{{ $owner->name }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback d-block" id="error-owner_id">@error('owner_id') {{ $message }} @enderror</div>
                        </div>

                        <div class="col-md-6">
                            <label for="vehicle_reference" class="form-label crm-form-label">Vehicle / Fleet Reference</label>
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
                            <h5>Contract Period</h5>
                            <p>Agreement dates, duration and payment schedule.</p>
                        </div>
                    </div>

                    <div class="row g-4">
                        <div class="col-md-3">
                            <label for="start_date" class="form-label crm-form-label">Start Date <span class="text-danger">*</span></label>
                            <input type="date" id="start_date" name="start_date" class="form-control crm-form-control @error('start_date') is-invalid @enderror" value="{{ old('start_date', optional($agreement?->start_date)->format('Y-m-d')) }}">
                            <div class="invalid-feedback d-block" id="error-start_date">@error('start_date') {{ $message }} @enderror</div>
                        </div>

                        <div class="col-md-3">
                            <label for="end_date" class="form-label crm-form-label">End Date <span class="text-danger">*</span></label>
                            <input type="date" id="end_date" name="end_date" class="form-control crm-form-control @error('end_date') is-invalid @enderror" value="{{ old('end_date', optional($agreement?->end_date)->format('Y-m-d')) }}">
                            <div class="invalid-feedback d-block" id="error-end_date">@error('end_date') {{ $message }} @enderror</div>
                        </div>

                        <div class="col-md-3">
                            <label for="monthly_rent" class="form-label crm-form-label">Monthly Owner Rent <span class="text-danger">*</span></label>
                            <input type="number" id="monthly_rent" name="monthly_rent" step="0.01" min="0" class="form-control crm-form-control @error('monthly_rent') is-invalid @enderror" value="{{ old('monthly_rent', $agreement?->monthly_rent) }}" placeholder="0.00">
                            <div class="invalid-feedback d-block" id="error-monthly_rent">@error('monthly_rent') {{ $message }} @enderror</div>
                        </div>

                        <div class="col-md-3">
                            <label for="payment_due_day" class="form-label crm-form-label">Payment Due Day <span class="text-danger">*</span></label>
                            <input type="number" id="payment_due_day" name="payment_due_day" min="1" max="31" class="form-control crm-form-control @error('payment_due_day') is-invalid @enderror" value="{{ old('payment_due_day', $agreement?->payment_due_day ?? 5) }}" placeholder="5">
                            <div class="invalid-feedback d-block" id="error-payment_due_day">@error('payment_due_day') {{ $message }} @enderror</div>
                        </div>

                        <div class="col-md-4">
                            <label for="security_deposit" class="form-label crm-form-label">Security / Advance</label>
                            <input type="number" id="security_deposit" name="security_deposit" step="0.01" min="0" class="form-control crm-form-control @error('security_deposit') is-invalid @enderror" value="{{ old('security_deposit', $agreement?->security_deposit) }}" placeholder="0.00">
                            <div class="invalid-feedback d-block" id="error-security_deposit">@error('security_deposit') {{ $message }} @enderror</div>
                        </div>

                        <div class="col-md-4">
                            <label for="renewal_option" class="form-label crm-form-label">Renewal Option</label>
                            <select id="renewal_option" name="renewal_option" class="form-select crm-form-control @error('renewal_option') is-invalid @enderror">
                                <option value="none" {{ old('renewal_option', $agreement?->renewal_option) === 'none' ? 'selected' : '' }}>None</option>
                                <option value="auto_renewal" {{ old('renewal_option', $agreement?->renewal_option) === 'auto_renewal' ? 'selected' : '' }}>Auto Renewal</option>
                                <option value="manual_review" {{ old('renewal_option', $agreement?->renewal_option) === 'manual_review' ? 'selected' : '' }}>Manual Review</option>
                            </select>
                            <div class="invalid-feedback d-block" id="error-renewal_option">@error('renewal_option') {{ $message }} @enderror</div>
                        </div>

                        <div class="col-md-4">
                            <label for="vehicle_id" class="form-label crm-form-label">Internal Vehicle ID</label>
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
                            <h5>Documents & Terms</h5>
                            <p>Agreement document upload and terms and conditions.</p>
                        </div>
                    </div>

                    <div class="row g-4">
                        <div class="col-12">
                            <label for="terms" class="form-label crm-form-label">Terms & Conditions</label>
                            <textarea id="terms" name="terms" class="form-control crm-form-control @error('terms') is-invalid @enderror" rows="5" placeholder="Describe the agreement terms, obligations and conditions.">{{ old('terms', $agreement?->terms) }}</textarea>
                            <div class="invalid-feedback d-block" id="error-terms">@error('terms') {{ $message }} @enderror</div>
                        </div>

                        <div class="col-12">
                            <label for="document" class="form-label crm-form-label">Agreement Document</label>
                            <input type="file" id="document" name="document" class="form-control crm-form-control @error('document') is-invalid @enderror" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                            <div class="invalid-feedback d-block" id="error-document">@error('document') {{ $message }} @enderror</div>
                            @if($agreement?->document_path)
                                <div class="mt-2">
                                    <a href="{{ asset('storage/' . $agreement->document_path) }}" target="_blank" class="btn crm-secondary-btn btn-sm">
                                        <i class="bi bi-download me-1"></i>
                                        View Existing Document
                                    </a>
                                </div>
                            @endif
                        </div>

                        <div class="col-12">
                            <label for="notes" class="form-label crm-form-label">Notes</label>
                            <textarea id="notes" name="notes" class="form-control crm-form-control @error('notes') is-invalid @enderror" rows="3" placeholder="Internal notes for the agreement.">{{ old('notes', $agreement?->notes) }}</textarea>
                            <div class="invalid-feedback d-block" id="error-notes">@error('notes') {{ $message }} @enderror</div>
                        </div>
                    </div>
                </div>

                <div class="crm-form-actions">
                    <button type="submit" class="btn crm-primary-btn">
                        <i class="bi {{ $isEdit ? 'bi-check-lg' : 'bi-plus-lg' }} me-1"></i>
                        {{ $isEdit ? 'Update Agreement' : 'Save Agreement' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
