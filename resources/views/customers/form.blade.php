@extends('layouts.app')

@section('title', $isEdit ? 'Edit Customer' : 'Add Customer')

@section('content')
@php
    $customer = $customer ?? null;
    $returnToBooking = $returnToBooking ?? false;
    $documentTypes = [
        'driving_license' => 'Driving Licence',
        'identity_kyc' => 'Identity / KYC',
        'other' => 'Other',
    ];
@endphp
<div class="crm-form-page">
    <div class="crm-module-header mb-4">
        <div>
            <h1 class="crm-page-title">{{ $isEdit ? 'Edit Customer' : 'Add Customer' }} <span class="crm-hindi-translation">({{ $isEdit ? 'ग्राहक संपादित करें' : 'ग्राहक जोड़ें' }})</span></h1>
            <p class="crm-page-subtitle">Customer profile, driving licence and KYC details <span class="crm-hindi-translation">(ग्राहक प्रोफ़ाइल, ड्राइविंग लाइसेंस और KYC जानकारी)</span>.</p>
        </div>
        <a href="{{ $returnToBooking ? route('rentals.create') : route('customers.index') }}" class="btn crm-secondary-btn"><i class="bi bi-arrow-left me-1"></i>{{ $returnToBooking ? 'Back to Booking' : 'Back to Customers' }} <span class="crm-hindi-translation">({{ $returnToBooking ? 'बुकिंग पर वापस' : 'ग्राहकों पर वापस' }})</span></a>
    </div>

    <div class="card crm-form-card">
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger crm-alert mb-4" role="alert">Please correct the highlighted fields. <span class="crm-hindi-translation">(कृपया चिह्नित जानकारी ठीक करें।)</span></div>
            @endif
            <form id="customerForm" method="POST" enctype="multipart/form-data" action="{{ $isEdit ? route('customers.update', $customer) : route('customers.store') }}" novalidate>
                @csrf
                @if($isEdit) @method('PUT') @endif
                @if($returnToBooking)<input type="hidden" name="return_to_booking" value="1">@endif

                <div class="crm-form-section">
                    <div class="crm-form-section-header">
                        <div class="crm-form-section-icon"><i class="bi bi-person-circle"></i></div>
                        <div><h5>Profile Photo <span class="crm-hindi-translation">(प्रोफ़ाइल फ़ोटो)</span></h5><p>Upload a JPG, PNG, or WebP image, up to 1 MB. <span class="crm-hindi-translation">(JPG, PNG, या WebP तस्वीर अपलोड करें; अधिकतम 1 MB।)</span></p></div>
                    </div>
                    <div class="agreement-document-picker" data-image-picker tabindex="0" role="button" aria-describedby="customerProfilePhotoHelp">
                        <input type="file" id="profile_photo" name="profile_photo" class="visually-hidden" data-image-input accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                        <div class="agreement-document-picker-icon"><i class="bi bi-cloud-arrow-up"></i></div>
                        <div class="agreement-document-picker-copy">
                            <strong data-image-name>Drop photo here or browse <span class="crm-hindi-translation">(फ़ोटो यहाँ डालें या चुनें)</span></strong>
                            <small id="customerProfilePhotoHelp">JPG, PNG or WebP; 1 MB max <span class="crm-hindi-translation">(JPG, PNG या WebP; अधिकतम 1 MB)</span></small>
                        </div>
                        <button type="button" class="btn crm-secondary-btn btn-sm" data-image-browse>
                            <i class="bi bi-folder2-open me-1"></i>Browse <span class="crm-hindi-translation">(फ़ोटो चुनें)</span>
                        </button>
                    </div>
                    @if($errors->has('profile_photo'))
                        <small class="invalid-feedback d-block mt-2" id="error-profile_photo">{{ $errors->first('profile_photo') }}</small>
                    @endif
                    <small class="small text-danger mt-2 d-none" data-image-error role="alert"></small>
                    <div class="agreement-document-preview agreement-document-preview-grid mt-3 d-none" data-image-preview aria-live="polite"></div>
                    @if($isEdit && $customer?->profile_photo_path)
                        <div class="row g-3 mt-1">
                            <div class="col-6 col-md-4 col-xl-3">
                                <img src="{{ asset('storage/'.$customer->profile_photo_path) }}" alt="{{ $customer->name }} profile photo" class="crm-full-image crm-full-image--compact">
                                <label class="form-check mt-2">
                                    <input type="checkbox" name="delete_profile_photo" value="1" class="form-check-input" {{ old('delete_profile_photo') ? 'checked' : '' }}>
                                    <span class="form-check-label">Remove on save <span class="crm-hindi-translation">(सेव करने पर हटाएँ)</span></span>
                                </label>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="crm-form-section">
                    <div class="crm-form-section-header">
                        <div class="crm-form-section-icon"><i class="bi bi-person-vcard"></i></div>
                        <div><h5>Customer Details <span class="crm-hindi-translation">(ग्राहक की जानकारी)</span></h5><p>Contact details and account status <span class="crm-hindi-translation">(संपर्क जानकारी और खाते की स्थिति)</span>.</p></div>
                    </div>
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label for="name" class="form-label crm-form-label">Full Name <span class="crm-hindi-translation">(पूरा नाम)</span> *</label>
                            <input type="text" id="name" name="name" class="form-control crm-form-control @error('name') is-invalid @enderror" value="{{ old('name', $customer?->name) }}" maxlength="255" autocomplete="name" required>
                            <div class="invalid-feedback d-block">@error('name') {{ $message }} @enderror</div>
                        </div>
                        <div class="col-md-6">
                            <label for="phone" class="form-label crm-form-label">Phone <span class="crm-hindi-translation">(फ़ोन)</span> *</label>
                            <input type="tel" id="phone" name="phone" class="form-control crm-form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $customer?->phone) }}" maxlength="50" autocomplete="tel" required>
                            <div class="invalid-feedback d-block">@error('phone') {{ $message }} @enderror</div>
                        </div>
                        <div class="col-md-4">
                            <label for="email" class="form-label crm-form-label">Email <span class="crm-hindi-translation">(ईमेल)</span></label>
                            <input type="email" id="email" name="email" class="form-control crm-form-control @error('email') is-invalid @enderror" value="{{ old('email', $customer?->email) }}" maxlength="255" autocomplete="email">
                            <div class="invalid-feedback d-block">@error('email') {{ $message }} @enderror</div>
                        </div>
                        <div class="col-md-4">
                            <label for="date_of_birth" class="form-label crm-form-label">Date of Birth <span class="crm-hindi-translation">(जन्म तिथि)</span></label>
                            <input type="text" id="date_of_birth" name="date_of_birth" data-flatpickr data-date-format="Y-m-d" class="form-control crm-form-control @error('date_of_birth') is-invalid @enderror" value="{{ old('date_of_birth', $customer?->date_of_birth?->format('Y-m-d')) }}" placeholder="Select date" autocomplete="off">
                            <div class="invalid-feedback d-block">@error('date_of_birth') {{ $message }} @enderror</div>
                        </div>
                        <div class="col-md-4">
                            <label for="status" class="form-label crm-form-label">Customer Status <span class="crm-hindi-translation">(ग्राहक की स्थिति)</span></label>
                            <select id="status" name="status" class="form-select crm-form-control @error('status') is-invalid @enderror">
                                @foreach(['active' => 'Active', 'blocked' => 'Blocked', 'inactive' => 'Inactive'] as $value => $label)
                                    <option value="{{ $value }}" {{ old('status', $customer?->status ?? 'active') === $value ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            <div class="form-text">Active, Blocked, or Inactive <span class="crm-hindi-translation">(सक्रिय, प्रतिबंधित, या निष्क्रिय)</span></div>
                            <div class="invalid-feedback d-block">@error('status') {{ $message }} @enderror</div>
                        </div>
                    </div>
                </div>

                <div class="crm-form-section">
                    <div class="crm-form-section-header">
                        <div class="crm-form-section-icon"><i class="bi bi-geo-alt"></i></div>
                        <div><h5>Address & Emergency Contact <span class="crm-hindi-translation">(पता और आपातकालीन संपर्क)</span></h5><p>Customer address and a person to contact in an emergency <span class="crm-hindi-translation">(ग्राहक का पता और आपातकाल में संपर्क करने वाला व्यक्ति)</span>.</p></div>
                    </div>
                    <div class="row g-4">
                        <div class="col-12">
                            <label for="address" class="form-label crm-form-label">Address <span class="crm-hindi-translation">(पता)</span></label>
                            <textarea id="address" name="address" class="form-control crm-form-control @error('address') is-invalid @enderror" rows="3" maxlength="1000">{{ old('address', $customer?->address) }}</textarea>
                            <div class="invalid-feedback d-block">@error('address') {{ $message }} @enderror</div>
                        </div>
                        @foreach(['city' => 'City|शहर', 'state' => 'State|राज्य', 'country' => 'Country|देश', 'pin_code' => 'PIN Code|पिन कोड'] as $field => $labelPair)
                            @php [$label, $hindi] = explode('|', $labelPair); @endphp
                            <div class="col-md-3">
                                <label for="{{ $field }}" class="form-label crm-form-label">{{ $label }} <span class="crm-hindi-translation">({{ $hindi }})</span></label>
                                <input type="text" id="{{ $field }}" name="{{ $field }}" class="form-control crm-form-control @error($field) is-invalid @enderror" value="{{ old($field, $customer?->{$field}) }}" maxlength="120">
                                <div class="invalid-feedback d-block">@error($field) {{ $message }} @enderror</div>
                            </div>
                        @endforeach
                        <div class="col-md-6">
                            <label for="emergency_contact_name" class="form-label crm-form-label">Emergency Contact Name <span class="crm-hindi-translation">(आपातकालीन संपर्क का नाम)</span></label>
                            <input type="text" id="emergency_contact_name" name="emergency_contact_name" class="form-control crm-form-control @error('emergency_contact_name') is-invalid @enderror" value="{{ old('emergency_contact_name', $customer?->emergency_contact_name) }}" maxlength="255">
                            <div class="invalid-feedback d-block">@error('emergency_contact_name') {{ $message }} @enderror</div>
                        </div>
                        <div class="col-md-6">
                            <label for="emergency_contact_phone" class="form-label crm-form-label">Emergency Contact Phone <span class="crm-hindi-translation">(आपातकालीन संपर्क का फ़ोन)</span></label>
                            <input type="tel" id="emergency_contact_phone" name="emergency_contact_phone" class="form-control crm-form-control @error('emergency_contact_phone') is-invalid @enderror" value="{{ old('emergency_contact_phone', $customer?->emergency_contact_phone) }}" maxlength="50">
                            <div class="invalid-feedback d-block">@error('emergency_contact_phone') {{ $message }} @enderror</div>
                        </div>
                    </div>
                </div>

                <div class="crm-form-section">
                    <div class="crm-form-section-header">
                        <div class="crm-form-section-icon"><i class="bi bi-card-checklist"></i></div>
                        <div><h5>Driving Licence & KYC <span class="crm-hindi-translation">(ड्राइविंग लाइसेंस और KYC)</span></h5><p>Licence validity and identity documents <span class="crm-hindi-translation">(लाइसेंस की वैधता और पहचान के दस्तावेज़)</span>.</p></div>
                    </div>
                    <div class="row g-4">
                        <div class="col-md-4">
                            <label for="license_number" class="form-label crm-form-label">Driving Licence Number <span class="crm-hindi-translation">(ड्राइविंग लाइसेंस नंबर)</span></label>
                            <input type="text" id="license_number" name="license_number" class="form-control crm-form-control @error('license_number') is-invalid @enderror" value="{{ old('license_number', $customer?->license_number) }}" maxlength="100" autocomplete="off">
                            <div class="invalid-feedback d-block">@error('license_number') {{ $message }} @enderror</div>
                        </div>
                        <div class="col-md-4">
                            <label for="license_issued_at" class="form-label crm-form-label">Issue Date <span class="crm-hindi-translation">(जारी करने की तिथि)</span></label>
                            <input type="text" id="license_issued_at" name="license_issued_at" data-flatpickr data-date-format="Y-m-d" class="form-control crm-form-control @error('license_issued_at') is-invalid @enderror" value="{{ old('license_issued_at', $customer?->license_issued_at?->format('Y-m-d')) }}" placeholder="Select date" autocomplete="off">
                            <div class="invalid-feedback d-block">@error('license_issued_at') {{ $message }} @enderror</div>
                        </div>
                        <div class="col-md-4">
                            <label for="license_expires_at" class="form-label crm-form-label">Expiry Date <span class="crm-hindi-translation">(समाप्ति तिथि)</span></label>
                            <input type="text" id="license_expires_at" name="license_expires_at" data-flatpickr data-date-format="Y-m-d" class="form-control crm-form-control @error('license_expires_at') is-invalid @enderror" value="{{ old('license_expires_at', $customer?->license_expires_at?->format('Y-m-d')) }}" placeholder="Select date" autocomplete="off">
                            <div class="invalid-feedback d-block">@error('license_expires_at') {{ $message }} @enderror</div>
                        </div>

                        <div class="col-12">
                            <label for="document_type" class="form-label crm-form-label">Document Type <span class="crm-hindi-translation">(दस्तावेज़ का प्रकार)</span></label>
                            <select id="document_type" name="document_type" class="form-select crm-form-control @error('document_type') is-invalid @enderror">
                                @foreach($documentTypes as $type => $label)
                                    <option value="{{ $type }}" {{ old('document_type', 'identity_kyc') === $type ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            <div class="form-text">Driving Licence, Identity / KYC, or Other <span class="crm-hindi-translation">(ड्राइविंग लाइसेंस, पहचान / KYC, या अन्य)</span></div>
                            <div class="invalid-feedback d-block">@error('document_type') {{ $message }} @enderror</div>
                        </div>
                        <div class="col-12">
                            <label class="form-label crm-form-label">Upload KYC Documents <span class="crm-hindi-translation">(KYC दस्तावेज़ अपलोड करें)</span></label>
                            <div class="agreement-document-picker" data-agreement-document-picker tabindex="0" role="button" aria-describedby="customerDocumentsHelp">
                                <input type="file" id="documents" name="documents[]" class="visually-hidden" data-agreement-document-input accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png" multiple>
                                <div class="agreement-document-picker-icon"><i class="bi bi-cloud-arrow-up"></i></div>
                                <div class="agreement-document-picker-copy">
                                    <strong data-agreement-document-name>Drop files here or browse <span class="crm-hindi-translation">(फ़ाइलें यहाँ छोड़ें या चुनें)</span></strong>
                                    <small id="customerDocumentsHelp">Up to 10 files; images up to 1 MB, other files up to 5 MB <span class="crm-hindi-translation">(अधिकतम 10 फ़ाइलें; तस्वीर 1 MB, अन्य फ़ाइल 5 MB तक)</span></small>
                                </div>
                                <button type="button" class="btn crm-secondary-btn btn-sm" data-agreement-document-browse><i class="bi bi-folder2-open me-1"></i>Browse <span class="crm-hindi-translation">(फ़ाइल चुनें)</span></button>
                            </div>
                            @if($errors->has('documents') || $errors->has('documents.*'))
                                <small class="invalid-feedback d-block mt-2">{{ $errors->first('documents') ?: $errors->first('documents.*') }}</small>
                            @endif
                            <small class="small text-danger mt-2 d-none" data-agreement-document-error role="alert"></small>
                            <div class="agreement-document-preview mt-3 d-none" data-agreement-document-preview aria-live="polite"></div>
                        </div>

                        @if($isEdit && $customer->documents->isNotEmpty())
                            <div class="col-12">
                                <div class="table-responsive">
                                    <table class="table align-middle mb-0">
                                        <thead><tr><th>Type</th><th>Document</th><th>Remove</th><th></th></tr></thead>
                                        <tbody>
                                            @foreach($customer->documents as $document)
                                                <tr>
                                                    <td>{{ $documentTypes[$document->document_type] ?? ucfirst(str_replace('_', ' ', $document->document_type)) }}</td>
                                                    <td>{{ $document->original_name }}</td>
                                                    <td><label class="form-check mb-0"><input type="checkbox" name="delete_documents[]" value="{{ $document->id }}" class="form-check-input" {{ in_array($document->id, old('delete_documents', [])) ? 'checked' : '' }}><span class="form-check-label">Remove on save <span class="crm-hindi-translation">(सेव करने पर हटाएँ)</span></span></label></td>
                                                    <td class="text-end"><a href="{{ route('customers.documents.show', [$customer, $document]) }}" target="_blank" rel="noopener" class="btn crm-secondary-btn btn-sm"><i class="bi bi-box-arrow-up-right me-1"></i>Open</a></td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="crm-form-section">
                    <div class="crm-form-section-header">
                        <div class="crm-form-section-icon"><i class="bi bi-shield-exclamation"></i></div>
                        <div><h5>Restrictions & Notes <span class="crm-hindi-translation">(प्रतिबंध और टिप्पणियाँ)</span></h5><p>Record a reason if this customer is blocked <span class="crm-hindi-translation">(ग्राहक प्रतिबंधित हो तो कारण लिखें)</span>.</p></div>
                    </div>
                    <div class="row g-4">
                        <div class="col-12">
                            <label for="restriction_reason" class="form-label crm-form-label">Restriction / Blacklist Reason <span class="crm-hindi-translation">(प्रतिबंध / ब्लैकलिस्ट का कारण)</span></label>
                            <textarea id="restriction_reason" name="restriction_reason" class="form-control crm-form-control @error('restriction_reason') is-invalid @enderror" rows="3" maxlength="2000">{{ old('restriction_reason', $customer?->restriction_reason) }}</textarea>
                            <div class="invalid-feedback d-block">@error('restriction_reason') {{ $message }} @enderror</div>
                        </div>
                        <div class="col-12">
                            <label for="notes" class="form-label crm-form-label">Internal Notes <span class="crm-hindi-translation">(आंतरिक टिप्पणियाँ)</span></label>
                            <textarea id="notes" name="notes" class="form-control crm-form-control @error('notes') is-invalid @enderror" rows="3" maxlength="4000">{{ old('notes', $customer?->notes) }}</textarea>
                            <div class="invalid-feedback d-block">@error('notes') {{ $message }} @enderror</div>
                        </div>
                    </div>
                </div>

                <div class="crm-form-actions">
                    <button type="submit" class="btn crm-primary-btn"><i class="bi {{ $isEdit ? 'bi-check-lg' : 'bi-plus-lg' }} me-1"></i>{{ $isEdit ? 'Update Customer' : 'Save Customer' }} <span class="crm-hindi-translation">({{ $isEdit ? 'ग्राहक अपडेट करें' : 'ग्राहक सेव करें' }})</span></button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
