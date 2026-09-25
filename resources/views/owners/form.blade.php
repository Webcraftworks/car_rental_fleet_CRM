@extends('layouts.app')

@section('title', $isEdit ? 'Edit Owner' : 'Add Owner')

@section('content')

@php
    $isEdit = $isEdit ?? false;
    $owner = $owner ?? null;
@endphp

<div class="crm-form-page">
    <div class="crm-module-header mb-4">
        <div>
            <h1 class="crm-page-title">{{ $isEdit ? 'Edit Owner' : 'Add Owner' }}</h1>
            <p class="crm-page-subtitle">
                {{ $isEdit ? 'Update owner information and financial settings.' : 'Create a new owner profile and onboard them to the CRM.' }}
            </p>
        </div>

        <a href="{{ route('owners.index') }}" class="btn crm-secondary-btn">
            <i class="bi bi-arrow-left me-1"></i>
            Back to Owners
        </a>
    </div>

    <div class="card crm-form-card">
        <div class="card-body">
            <form id="ownerForm" method="POST" action="{{ $isEdit ? route('owners.update', $owner) : route('owners.store') }}" novalidate>
                @csrf

                @if($isEdit)
                    @method('PUT')
                @endif

                <div class="crm-form-section">
                    <div class="crm-form-section-header">
                        <div class="crm-form-section-icon">
                            <i class="bi bi-person-vcard"></i>
                        </div>
                        <div>
                            <h5>Owner Details</h5>
                            <p>Basic owner contact and registration information.</p>
                        </div>
                    </div>

                    <div class="row g-4">
                        <div class="col-md-6">
                            <label for="name" class="form-label crm-form-label">Owner Name <span class="text-danger">*</span></label>
                            <input type="text" id="name" name="name" class="form-control crm-form-control @error('name') is-invalid @enderror" value="{{ old('name', $owner?->name) }}" placeholder="Enter owner name" maxlength="255" autocomplete="organization">
                            <div class="invalid-feedback d-block" id="error-name">@error('name') {{ $message }} @enderror</div>
                        </div>

                        <div class="col-md-6">
                            <label for="registration_number" class="form-label crm-form-label">Registration Number <span class="text-danger">*</span></label>
                            <input type="text" id="registration_number" name="registration_number" class="form-control crm-form-control @error('registration_number') is-invalid @enderror" value="{{ old('registration_number', $owner?->registration_number) }}" placeholder="OWN-2026-001" maxlength="100">
                            <div class="invalid-feedback d-block" id="error-registration_number">@error('registration_number') {{ $message }} @enderror</div>
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label crm-form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" id="email" name="email" class="form-control crm-form-control @error('email') is-invalid @enderror" value="{{ old('email', $owner?->email) }}" placeholder="owner@example.com" maxlength="255" autocomplete="email">
                            <div class="invalid-feedback d-block" id="error-email">@error('email') {{ $message }} @enderror</div>
                        </div>

                        <div class="col-md-6">
                            <label for="phone" class="form-label crm-form-label">Phone</label>
                            <input type="text" id="phone" name="phone" class="form-control crm-form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $owner?->phone) }}" placeholder="+1234567890" maxlength="50" autocomplete="tel">
                            <div class="invalid-feedback d-block" id="error-phone">@error('phone') {{ $message }} @enderror</div>
                        </div>
                    </div>
                </div>

                <div class="crm-form-section">
                    <div class="crm-form-section-header">
                        <div class="crm-form-section-icon">
                            <i class="bi bi-geo-alt"></i>
                        </div>
                        <div>
                            <h5>Address & Location</h5>
                            <p>Primary location and place of contact.</p>
                        </div>
                    </div>

                    <div class="row g-4">
                        <div class="col-12">
                            <label for="address" class="form-label crm-form-label">Address</label>
                            <textarea id="address" name="address" class="form-control crm-form-control @error('address') is-invalid @enderror" rows="3" placeholder="Enter full address">{{ old('address', $owner?->address) }}</textarea>
                            <div class="invalid-feedback d-block" id="error-address">@error('address') {{ $message }} @enderror</div>
                        </div>

                        <div class="col-md-6">
                            <label for="city" class="form-label crm-form-label">City</label>
                            <input type="text" id="city" name="city" class="form-control crm-form-control @error('city') is-invalid @enderror" value="{{ old('city', $owner?->city) }}" placeholder="City" maxlength="120">
                            <div class="invalid-feedback d-block" id="error-city">@error('city') {{ $message }} @enderror</div>
                        </div>

                        <div class="col-md-6">
                            <label for="country" class="form-label crm-form-label">Country</label>
                            <input type="text" id="country" name="country" class="form-control crm-form-control @error('country') is-invalid @enderror" value="{{ old('country', $owner?->country) }}" placeholder="Country" maxlength="120">
                            <div class="invalid-feedback d-block" id="error-country">@error('country') {{ $message }} @enderror</div>
                        </div>
                    </div>
                </div>

                <div class="crm-form-section">
                    <div class="crm-form-section-header">
                        <div class="crm-form-section-icon">
                            <i class="bi bi-bank"></i>
                        </div>
                        <div>
                            <h5>Finance & Compliance</h5>
                            <p>Payout, banking and compliance information.</p>
                        </div>
                    </div>

                    <div class="row g-4">
                        <div class="col-md-4">
                            <label for="monthly_payout" class="form-label crm-form-label">Monthly Payout</label>
                            <input type="number" id="monthly_payout" name="monthly_payout" step="0.01" min="0" class="form-control crm-form-control @error('monthly_payout') is-invalid @enderror" value="{{ old('monthly_payout', $owner?->monthly_payout) }}" placeholder="0.00">
                            <div class="invalid-feedback d-block" id="error-monthly_payout">@error('monthly_payout') {{ $message }} @enderror</div>
                        </div>

                        <div class="col-md-4">
                            <label for="agreement_state" class="form-label crm-form-label">Agreement State</label>
                            <select id="agreement_state" name="agreement_state" class="form-select crm-form-control @error('agreement_state') is-invalid @enderror">
                                <option value="">Select</option>
                                <option value="active" {{ old('agreement_state', $owner?->agreement_state) === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="expired" {{ old('agreement_state', $owner?->agreement_state) === 'expired' ? 'selected' : '' }}>Expired</option>
                                <option value="pending" {{ old('agreement_state', $owner?->agreement_state) === 'pending' ? 'selected' : '' }}>Pending</option>
                            </select>
                            <div class="invalid-feedback d-block" id="error-agreement_state">@error('agreement_state') {{ $message }} @enderror</div>
                        </div>

                        <div class="col-md-4">
                            <label for="status" class="form-label crm-form-label">Status <span class="text-danger">*</span></label>
                            <select id="status" name="status" class="form-select crm-form-control @error('status') is-invalid @enderror">
                                <option value="active" {{ old('status', $owner?->status) === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status', $owner?->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            <div class="invalid-feedback d-block" id="error-status">@error('status') {{ $message }} @enderror</div>
                        </div>

                        <div class="col-md-6">
                            <label for="bank_name" class="form-label crm-form-label">Bank Name</label>
                            <input type="text" id="bank_name" name="bank_name" class="form-control crm-form-control @error('bank_name') is-invalid @enderror" value="{{ old('bank_name', $owner?->bank_name) }}" placeholder="Bank name">
                            <div class="invalid-feedback d-block" id="error-bank_name">@error('bank_name') {{ $message }} @enderror</div>
                        </div>

                        <div class="col-md-6">
                            <label for="account_holder_name" class="form-label crm-form-label">Account Holder</label>
                            <input type="text" id="account_holder_name" name="account_holder_name" class="form-control crm-form-control @error('account_holder_name') is-invalid @enderror" value="{{ old('account_holder_name', $owner?->account_holder_name) }}" placeholder="Account holder name">
                            <div class="invalid-feedback d-block" id="error-account_holder_name">@error('account_holder_name') {{ $message }} @enderror</div>
                        </div>

                        <div class="col-md-4">
                            <label for="bank_account_number" class="form-label crm-form-label">Account Number</label>
                            <input type="text" id="bank_account_number" name="bank_account_number" class="form-control crm-form-control @error('bank_account_number') is-invalid @enderror" value="{{ old('bank_account_number', $owner?->bank_account_number) }}" placeholder="Account number">
                            <div class="invalid-feedback d-block" id="error-bank_account_number">@error('bank_account_number') {{ $message }} @enderror</div>
                        </div>

                        <div class="col-md-4">
                            <label for="iban" class="form-label crm-form-label">IBAN</label>
                            <input type="text" id="iban" name="iban" class="form-control crm-form-control @error('iban') is-invalid @enderror" value="{{ old('iban', $owner?->iban) }}" placeholder="IBAN">
                            <div class="invalid-feedback d-block" id="error-iban">@error('iban') {{ $message }} @enderror</div>
                        </div>

                        <div class="col-md-4">
                            <label for="swift_code" class="form-label crm-form-label">SWIFT</label>
                            <input type="text" id="swift_code" name="swift_code" class="form-control crm-form-control @error('swift_code') is-invalid @enderror" value="{{ old('swift_code', $owner?->swift_code) }}" placeholder="SWIFT code">
                            <div class="invalid-feedback d-block" id="error-swift_code">@error('swift_code') {{ $message }} @enderror</div>
                        </div>

                        <div class="col-md-6">
                            <label for="kyc_status" class="form-label crm-form-label">KYC Status</label>
                            <select id="kyc_status" name="kyc_status" class="form-select crm-form-control @error('kyc_status') is-invalid @enderror">
                                <option value="">Select</option>
                                <option value="verified" {{ old('kyc_status', $owner?->kyc_status) === 'verified' ? 'selected' : '' }}>Verified</option>
                                <option value="pending" {{ old('kyc_status', $owner?->kyc_status) === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="rejected" {{ old('kyc_status', $owner?->kyc_status) === 'rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                            <div class="invalid-feedback d-block" id="error-kyc_status">@error('kyc_status') {{ $message }} @enderror</div>
                        </div>
                    </div>
                </div>

                <div class="crm-form-section">
                    <div class="crm-form-section-header">
                        <div class="crm-form-section-icon">
                            <i class="bi bi-journal-text"></i>
                        </div>
                        <div>
                            <h5>Notes</h5>
                            <p>Internal notes or owner-specific remarks.</p>
                        </div>
                    </div>

                    <div class="row g-4">
                        <div class="col-12">
                            <label for="notes" class="form-label crm-form-label">Notes</label>
                            <textarea id="notes" name="notes" class="form-control crm-form-control @error('notes') is-invalid @enderror" rows="4" placeholder="Add any internal notes">{{ old('notes', $owner?->notes) }}</textarea>
                            <div class="invalid-feedback d-block" id="error-notes">@error('notes') {{ $message }} @enderror</div>
                        </div>
                    </div>
                </div>

                <div class="crm-form-actions">
                    <button type="submit" class="btn crm-primary-btn">
                        <i class="bi {{ $isEdit ? 'bi-check-lg' : 'bi-plus-lg' }} me-1"></i>
                        {{ $isEdit ? 'Update Owner' : 'Save Owner' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
