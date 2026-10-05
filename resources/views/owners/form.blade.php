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
            <form id="ownerForm" method="POST" enctype="multipart/form-data" action="{{ $isEdit ? route('owners.update', $owner) : route('owners.store') }}" novalidate>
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
                            <h5>Owner Details <span class="crm-hindi-translation">(मालिक की जानकारी)</span></h5>
                            <p>Basic owner contact and series information <span class="crm-hindi-translation">(संपर्क और मालिक का क्रमांक)</span>.</p>
                        </div>
                    </div>

                    <div class="row g-4">
                        <div class="col-md-6">
                            <label for="name" class="form-label crm-form-label">Owner Name <span class="crm-hindi-translation">(मालिक का नाम)</span></label>
                            <input type="text" id="name" name="name" class="form-control crm-form-control @error('name') is-invalid @enderror" value="{{ old('name', $owner?->name) }}" placeholder="e.g. Aisha Khan or Apex Motors" maxlength="255" autocomplete="organization">
                            <div class="invalid-feedback d-block" id="error-name">@error('name') {{ $message }} @enderror</div>
                        </div>

                        <div class="col-md-6">
                            <label for="owner_series" class="form-label crm-form-label">Owner Series <span class="crm-hindi-translation">(मालिक क्रमांक)</span></label>
                            <input type="text" id="owner_series" name="owner_series" class="form-control crm-form-control" value="{{ old('owner_series', $owner?->owner_series ?? $ownerSeries ?? '') }}" readonly>
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label crm-form-label">Email <span class="crm-hindi-translation">(ईमेल)</span></label>
                            <input type="email" id="email" name="email" class="form-control crm-form-control @error('email') is-invalid @enderror" value="{{ old('email', $owner?->email) }}" placeholder="owner@example.com" maxlength="255" autocomplete="email">
                            <div class="invalid-feedback d-block" id="error-email">@error('email') {{ $message }} @enderror</div>
                        </div>

                        <div class="col-md-6">
                            <label for="phone" class="form-label crm-form-label">Phone <span class="crm-hindi-translation">(फोन)</span></label>
                            <input type="text" id="phone" name="phone" class="form-control crm-form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $owner?->phone) }}" placeholder="e.g. +91 98765 43210" maxlength="50" autocomplete="tel">
                            <div class="invalid-feedback d-block" id="error-phone">@error('phone') {{ $message }} @enderror</div>
                        </div>
                    </div>
                </div>

                <div class="crm-form-section">
                    <div class="crm-form-section-header">
                        <div class="crm-form-section-icon"><i class="bi bi-images"></i></div>
                        <div>
                            <h5>Owner Photos <span class="crm-hindi-translation">(मालिक की तस्वीरें)</span></h5>
                            <p>Upload up to 10 JPG, PNG, or WebP photos, up to 1 MB each. <span class="crm-hindi-translation">(अधिकतम 10 तस्वीरें अपलोड करें; हर तस्वीर 1 MB तक हो सकती है।)</span></p>
                        </div>
                    </div>

                    <div class="agreement-document-picker" data-image-picker tabindex="0" role="button" aria-describedby="ownerImageHelp">
                        <input type="file" id="images" name="images[]" class="visually-hidden" data-image-input accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" multiple>
                        <div class="agreement-document-picker-icon"><i class="bi bi-cloud-arrow-up"></i></div>
                        <div class="agreement-document-picker-copy">
                            <strong data-image-name>Drop photos here or browse <span class="crm-hindi-translation">(तस्वीरें यहाँ डालें या चुनें)</span></strong>
                            <small id="ownerImageHelp">Up to 10 photos; JPG, PNG or WebP; 1 MB each <span class="crm-hindi-translation">(10 तस्वीरें तक, हर तस्वीर अधिकतम 1 MB)</span></small>
                        </div>
                        <button type="button" class="btn crm-secondary-btn btn-sm" data-image-browse>
                            <i class="bi bi-folder2-open me-1"></i>Browse <span class="crm-hindi-translation">(तस्वीरें चुनें)</span>
                        </button>
                    </div>
                    @if($errors->has('images') || $errors->has('images.*'))
                        <small class="invalid-feedback d-block mt-2">{{ $errors->first('images') ?: $errors->first('images.*') }}</small>
                    @endif
                    <small class="small text-danger mt-2 d-none" data-image-error role="alert"></small>
                    <div class="agreement-document-preview agreement-document-preview-grid mt-3 d-none" data-image-preview aria-live="polite"></div>

                    @if($isEdit && $owner->images->isNotEmpty())
                        <div class="row g-3 mt-1">
                            @foreach($owner->images as $image)
                                <div class="col-6 col-md-4 col-xl-3">
                                    <img src="{{ asset('storage/'.$image->path) }}" alt="{{ $image->original_name }}" class="crm-full-image crm-full-image--compact">
                                    <label class="form-check mt-2">
                                        <input type="checkbox" name="delete_images[]" value="{{ $image->id }}" class="form-check-input" {{ in_array($image->id, old('delete_images', [])) ? 'checked' : '' }}>
                                        <span class="form-check-label">Remove on save <span class="crm-hindi-translation">(सेव करने पर हटाएँ)</span></span>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="crm-form-section">
                    <div class="crm-form-section-header">
                        <div class="crm-form-section-icon">
                            <i class="bi bi-geo-alt"></i>
                        </div>
                        <div>
                            <h5>Address & Location <span class="crm-hindi-translation">(पता और जगह)</span></h5>
                            <p>Primary location and place of contact <span class="crm-hindi-translation">(मुख्य पता और संपर्क स्थान)</span>.</p>
                        </div>
                    </div>

                    <div class="row g-4">
                        <div class="col-12">
                            <label for="address" class="form-label crm-form-label">Address <span class="crm-hindi-translation">(पूरा पता)</span></label>
                            <textarea id="address" name="address" class="form-control crm-form-control @error('address') is-invalid @enderror" rows="3" placeholder="e.g. 12 MG Road, Andheri West">{{ old('address', $owner?->address) }}</textarea>
                            <div class="invalid-feedback d-block" id="error-address">@error('address') {{ $message }} @enderror</div>
                        </div>

                        <div class="col-md-4">
                            <label for="city" class="form-label crm-form-label">City <span class="crm-hindi-translation">(शहर)</span></label>
                            <input type="text" id="city" name="city" class="form-control crm-form-control @error('city') is-invalid @enderror" value="{{ old('city', $owner?->city) }}" placeholder="e.g. Mumbai" maxlength="120">
                            <div class="invalid-feedback d-block" id="error-city">@error('city') {{ $message }} @enderror</div>
                        </div>

                        <div class="col-md-4">
                            <label for="state" class="form-label crm-form-label">State <span class="crm-hindi-translation">(राज्य)</span></label>
                            <input type="text" id="state" name="state" class="form-control crm-form-control @error('state') is-invalid @enderror" value="{{ old('state', $owner?->state) }}" placeholder="e.g. Maharashtra" maxlength="120">
                            <div class="invalid-feedback d-block" id="error-state">@error('state') {{ $message }} @enderror</div>
                        </div>

                        <div class="col-md-4">
                            <label for="country" class="form-label crm-form-label">Country <span class="crm-hindi-translation">(देश)</span></label>
                            <input type="text" id="country" name="country" class="form-control crm-form-control @error('country') is-invalid @enderror" value="{{ old('country', $owner?->country) }}" placeholder="e.g. India" maxlength="120">
                            <div class="invalid-feedback d-block" id="error-country">@error('country') {{ $message }} @enderror</div>
                        </div>

                        <div class="col-md-4">
                            <label for="pin_code" class="form-label crm-form-label">PIN Code <span class="crm-hindi-translation">(पिन कोड)</span></label>
                            <input type="text" id="pin_code" name="pin_code" class="form-control crm-form-control @error('pin_code') is-invalid @enderror" value="{{ old('pin_code', $owner?->pin_code) }}" placeholder="e.g. 400001" maxlength="20" autocomplete="postal-code">
                            <div class="invalid-feedback d-block" id="error-pin_code">@error('pin_code') {{ $message }} @enderror</div>
                        </div>
                    </div>
                </div>

                <div class="crm-form-section">
                    <div class="crm-form-section-header">
                        <div class="crm-form-section-icon">
                            <i class="bi bi-bank"></i>
                        </div>
                        <div>
                            <h5>Finance & Compliance <span class="crm-hindi-translation">(भुगतान और सत्यापन)</span></h5>
                            <p>Payout, banking and compliance information <span class="crm-hindi-translation">(भुगतान, बैंक और पहचान की जानकारी)</span>.</p>
                        </div>
                    </div>

                    <div class="row g-4">
                        <div class="col-md-4">
                            <label for="monthly_payout" class="form-label crm-form-label">Monthly Payout ({{ $crmCurrencySymbol }}) <span class="crm-hindi-translation">(मासिक भुगतान, भारतीय रुपये)</span></label>
                            <input type="number" id="monthly_payout" name="monthly_payout" step="0.01" min="0" inputmode="decimal" class="form-control crm-form-control @error('monthly_payout') is-invalid @enderror" value="{{ old('monthly_payout', $owner?->monthly_payout) }}" placeholder="e.g. 25000.00">
                            <div class="invalid-feedback d-block" id="error-monthly_payout">@error('monthly_payout') {{ $message }} @enderror</div>
                        </div>

                        <div class="col-md-4">
                            <label for="agreement_state" class="form-label crm-form-label">Agreement State <span class="crm-hindi-translation">(समझौते की स्थिति)</span></label>
                            <select id="agreement_state" name="agreement_state" class="form-select crm-form-control @error('agreement_state') is-invalid @enderror">
                                <option value="">Select</option>
                                <option value="active" {{ old('agreement_state', $owner?->agreement_state) === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="expired" {{ old('agreement_state', $owner?->agreement_state) === 'expired' ? 'selected' : '' }}>Expired</option>
                                <option value="pending" {{ old('agreement_state', $owner?->agreement_state) === 'pending' ? 'selected' : '' }}>Pending</option>
                            </select>
                            <div class="invalid-feedback d-block" id="error-agreement_state">@error('agreement_state') {{ $message }} @enderror</div>
                            <div class="form-text crm-hindi-translation">Active = सक्रिय; Expired = समाप्त; Pending = लंबित।</div>
                        </div>

                        <div class="col-md-4">
                            <label for="status" class="form-label crm-form-label">Status <span class="crm-hindi-translation">(खाता स्थिति)</span></label>
                            <select id="status" name="status" class="form-select crm-form-control @error('status') is-invalid @enderror">
                                <option value="active" {{ old('status', $owner?->status) === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status', $owner?->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            <div class="invalid-feedback d-block" id="error-status">@error('status') {{ $message }} @enderror</div>
                            <div class="form-text crm-hindi-translation">Active = चालू; Inactive = बंद।</div>
                        </div>

                        <div class="col-md-6">
                            <label for="bank_name" class="form-label crm-form-label">Bank Name <span class="crm-hindi-translation">(बैंक का नाम)</span></label>
                            <input type="text" id="bank_name" name="bank_name" class="form-control crm-form-control @error('bank_name') is-invalid @enderror" value="{{ old('bank_name', $owner?->bank_name) }}" placeholder="e.g. State Bank of India">
                            <div class="invalid-feedback d-block" id="error-bank_name">@error('bank_name') {{ $message }} @enderror</div>
                        </div>

                        <div class="col-md-6">
                            <label for="account_holder_name" class="form-label crm-form-label">Account Holder <span class="crm-hindi-translation">(खाताधारक)</span></label>
                            <input type="text" id="account_holder_name" name="account_holder_name" class="form-control crm-form-control @error('account_holder_name') is-invalid @enderror" value="{{ old('account_holder_name', $owner?->account_holder_name) }}" placeholder="e.g. Aisha Khan">
                            <div class="invalid-feedback d-block" id="error-account_holder_name">@error('account_holder_name') {{ $message }} @enderror</div>
                        </div>

                        <div class="col-md-4">
                            <label for="bank_account_number" class="form-label crm-form-label">Account Number <span class="crm-hindi-translation">(खाता संख्या)</span></label>
                            <input type="text" id="bank_account_number" name="bank_account_number" class="form-control crm-form-control @error('bank_account_number') is-invalid @enderror" value="{{ old('bank_account_number', $owner?->bank_account_number) }}" placeholder="e.g. 123456789012">
                            <div class="invalid-feedback d-block" id="error-bank_account_number">@error('bank_account_number') {{ $message }} @enderror</div>
                        </div>

                        <div class="col-md-4">
                            <label for="ifsc_code" class="form-label crm-form-label">IFSC Code <span class="crm-hindi-translation">(बैंक शाखा कोड)</span></label>
                            <input type="text" id="ifsc_code" name="ifsc_code" class="form-control crm-form-control @error('ifsc_code') is-invalid @enderror" value="{{ old('ifsc_code', $owner?->ifsc_code) }}" placeholder="e.g. SBIN0001234" maxlength="50" autocapitalize="characters">
                            <div class="invalid-feedback d-block" id="error-ifsc_code">@error('ifsc_code') {{ $message }} @enderror</div>
                        </div>

                        <div class="col-md-6">
                            <label for="kyc_status" class="form-label crm-form-label">KYC Status <span class="crm-hindi-translation">(पहचान सत्यापन)</span></label>
                            <select id="kyc_status" name="kyc_status" class="form-select crm-form-control @error('kyc_status') is-invalid @enderror">
                                <option value="">Select</option>
                                <option value="verified" {{ old('kyc_status', $owner?->kyc_status) === 'verified' ? 'selected' : '' }}>Verified</option>
                                <option value="pending" {{ old('kyc_status', $owner?->kyc_status) === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="rejected" {{ old('kyc_status', $owner?->kyc_status) === 'rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                            <div class="invalid-feedback d-block" id="error-kyc_status">@error('kyc_status') {{ $message }} @enderror</div>
                            <div class="form-text crm-hindi-translation">Verified = सत्यापित; Pending = बाकी; Rejected = अस्वीकृत।</div>
                        </div>
                    </div>
                </div>

                <div class="crm-form-section">
                    <div class="crm-form-section-header">
                        <div class="crm-form-section-icon">
                            <i class="bi bi-journal-text"></i>
                        </div>
                        <div>
                            <h5>Notes <span class="crm-hindi-translation">(टिप्पणियाँ)</span></h5>
                            <p>Internal notes or owner-specific remarks <span class="crm-hindi-translation">(आंतरिक जानकारी या मालिक से जुड़ी बातें)</span>.</p>
                        </div>
                    </div>

                    <div class="row g-4">
                        <div class="col-12">
                            <label for="notes" class="form-label crm-form-label">Notes <span class="crm-hindi-translation">(टिप्पणियाँ)</span></label>
                            <textarea id="notes" name="notes" class="form-control crm-form-control @error('notes') is-invalid @enderror" rows="4" placeholder="e.g. Preferred payout date or contact instructions">{{ old('notes', $owner?->notes) }}</textarea>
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
