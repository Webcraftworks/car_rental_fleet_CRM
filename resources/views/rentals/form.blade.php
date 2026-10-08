@extends('layouts.app')

@section('title', $isEdit ? 'Edit Rental' : 'New Rental')

@section('content')
@php
    $rental = $rental ?? null;
    $rentalTypes = [
        'daily' => 'Daily',
        'weekly' => 'Weekly',
        'monthly' => 'Monthly',
        'custom' => 'Custom date range',
        'long_term' => 'Long-term / Corporate',
    ];
    $rentalTypeHindi = [
        'daily' => 'दैनिक',
        'weekly' => 'साप्ताहिक',
        'monthly' => 'मासिक',
        'custom' => 'तारीख़ के अनुसार',
        'long_term' => 'दीर्घकालीन / कॉर्पोरेट',
    ];
    $rentalStatuses = [
        'draft' => 'Draft',
        'confirmed' => 'Confirmed',
        'ongoing' => 'Ongoing',
        'extended' => 'Extended',
        'cancelled' => 'Cancelled',
        'overdue' => 'Overdue',
    ];
    if ($isEdit && $rental?->status === 'completed') {
        $rentalStatuses['completed'] = 'Completed';
    }
    $rentalStatusHindi = [
        'draft' => 'मसौदा', 'confirmed' => 'पुष्ट', 'ongoing' => 'जारी',
        'extended' => 'बढ़ाया गया', 'completed' => 'पूरा', 'cancelled' => 'रद्द', 'overdue' => 'अतिदेय',
    ];
@endphp
<div class="crm-form-page">
    <div class="crm-module-header mb-4">
        <div>
            <h1 class="crm-page-title">{{ $isEdit ? 'Edit Rental' : 'New Rental Booking' }} <span class="crm-hindi-translation">({{ $isEdit ? 'किराया संपादित करें' : 'नई किराया बुकिंग' }})</span></h1>
            <p class="crm-page-subtitle">Select an active customer and vehicle, then set the rental period and charges <span class="crm-hindi-translation">(सक्रिय ग्राहक और गाड़ी चुनें, फिर किराये की अवधि और शुल्क तय करें)</span>.</p>
        </div>
        <a href="{{ route('rentals.index') }}" class="btn crm-secondary-btn"><i class="bi bi-arrow-left me-1"></i>Back to Rentals <span class="crm-hindi-translation">(बुकिंग पर वापस)</span></a>
    </div>

    <div class="card crm-form-card">
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger crm-alert mb-4" role="alert">Please correct the highlighted fields. <span class="crm-hindi-translation">(चिह्नित जानकारी ठीक करें।)</span></div>
            @endif
            <form method="POST" enctype="multipart/form-data" action="{{ $isEdit ? route('rentals.update', $rental) : route('rentals.store') }}" novalidate>
                @csrf
                @if($isEdit) @method('PUT') @endif

                <div class="crm-form-section">
                    <div class="crm-form-section-header"><div class="crm-form-section-icon"><i class="bi bi-calendar2-check"></i></div><div><h5>Booking Details <span class="crm-hindi-translation">(बुकिंग की जानकारी)</span></h5><p>Choose the customer, vehicle, type and current booking status <span class="crm-hindi-translation">(ग्राहक, गाड़ी, प्रकार और बुकिंग की स्थिति चुनें)</span>.</p></div></div>
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label for="customer_id" class="form-label crm-form-label">Customer <span class="crm-hindi-translation">(ग्राहक)</span> *</label>
                            <div class="d-flex align-items-stretch gap-2">
                            <select id="customer_id" name="customer_id" class="form-select crm-form-control @error('customer_id') is-invalid @enderror" required>
                                <option value="">Select active customer</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}" {{ (string) old('customer_id', request('customer_id', $rental?->customer_id)) === (string) $customer->id ? 'selected' : '' }}>{{ $customer->name }} · {{ $customer->phone }}</option>
                                @endforeach
                            </select>
                                @can('permission', 'customers.create')
                                    <a href="{{ route('customers.create', ['return_to_booking' => 1]) }}" class="btn crm-secondary-btn d-flex align-items-center justify-content-center flex-shrink-0" data-bs-toggle="tooltip" title="Add new customer" aria-label="Add new customer"><i class="bi bi-plus-lg"></i></a>
                                @endcan
                            </div>
                            <div class="invalid-feedback d-block">@error('customer_id') {{ $message }} @enderror</div>
                            @if($customers->isEmpty())<div class="form-text">No active customers. <a href="{{ route('customers.create') }}">Add customer</a> <span class="crm-hindi-translation">(सक्रिय ग्राहक नहीं हैं। ग्राहक जोड़ें।)</span></div>@endif
                            <div class="card mt-3 crm-form-card d-none" data-customer-details>
                                <div class="card-body p-3">
                                    <div class="crm-user-table-profile">
                                        <img data-customer-photo src="" alt="" class="crm-table-avatar" style="width:48px;height:48px;object-fit:cover;display:none">
                                        <div data-customer-no-photo class="crm-table-avatar" style="width:48px;height:48px;background:#e9ecef;color:#6c757d;display:none">
                                            <i class="bi bi-person-fill" style="font-size:22px"></i>
                                        </div>
                                        <div>
                                            <div class="crm-table-user-name" data-customer-name>—</div>
                                            <div class="crm-table-user-id">
                                                <span data-customer-phone>—</span>
                                                <span data-customer-email class="d-block small text-muted"></span>
                                                <span data-customer-license class="d-block small text-muted"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="vehicle_id" class="form-label crm-form-label">Vehicle <span class="crm-hindi-translation">(गाड़ी)</span> *</label>
                            <select id="vehicle_id" name="vehicle_id" class="form-select crm-form-control @error('vehicle_id') is-invalid @enderror" required>
                                <option value="">Select vehicle</option>
                                @foreach($vehicles as $vehicle)
                                    <option value="{{ $vehicle->id }}" data-daily-rate="{{ $vehicle->daily_rate }}" {{ (string) old('vehicle_id', request('vehicle_id', $rental?->vehicle_id)) === (string) $vehicle->id ? 'selected' : '' }}>{{ $vehicle->name }} · {{ $vehicle->registration_number }} · {{ ucfirst($vehicle->status) }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback d-block">@error('vehicle_id') {{ $message }} @enderror</div>
                            <div class="form-text" data-vehicle-availability aria-live="polite">Select pickup and return dates to check which vehicles are free.</div>
                        </div>
                        <div class="col-md-6">
                            <label for="rental_type" class="form-label crm-form-label">Rental Type <span class="crm-hindi-translation">(किराये का प्रकार)</span> *</label>
                            <select id="rental_type" name="rental_type" class="form-select crm-form-control @error('rental_type') is-invalid @enderror" data-rental-type required>
                                @foreach($rentalTypes as $type => $label)
                                    <option value="{{ $type }}" {{ old('rental_type', $rental?->rental_type ?? 'daily') === $type ? 'selected' : '' }}>{{ $label }} ({{ $rentalTypeHindi[$type] }})</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback d-block">@error('rental_type') {{ $message }} @enderror</div>
                        </div>
                        <div class="col-md-6">
                            <label for="status" class="form-label crm-form-label">Booking Status <span class="crm-hindi-translation">(बुकिंग की स्थिति)</span></label>
                            <select id="status" name="status" class="form-select crm-form-control @error('status') is-invalid @enderror">
                                @foreach($rentalStatuses as $status => $label)
                                    @if(($isEdit && $rental->status === $status) || in_array($status, ['draft', 'confirmed'], true))
                                        <option value="{{ $status }}" {{ old('status', $rental?->status ?? 'draft') === $status ? 'selected' : '' }}>{{ $label }} ({{ $rentalStatusHindi[$status] }})</option>
                                    @endif
                                @endforeach
                            </select>
                            <div class="invalid-feedback d-block">@error('status') {{ $message }} @enderror</div>
                        </div>
                    </div>
                </div>

                <div class="crm-form-section">
                    <div class="crm-form-section-header"><div class="crm-form-section-icon"><i class="bi bi-clock-history"></i></div><div><h5>Rental Schedule & Locations <span class="crm-hindi-translation">(किराये का समय और स्थान)</span></h5><p>Set pickup/return time and handover locations <span class="crm-hindi-translation">(पिकअप/वापसी का समय और वाहन देने-लेने का स्थान भरें)</span>.</p></div></div>
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label for="starts_at" class="form-label crm-form-label">Pickup Date & Time <span class="crm-hindi-translation">(पिकअप की तारीख़ और समय)</span> *</label>
                            <input type="text" id="starts_at" name="starts_at" data-flatpickr data-enable-time="true" data-date-format="Y-m-d H:i" class="form-control crm-form-control @error('starts_at') is-invalid @enderror" value="{{ old('starts_at', $rental?->starts_at?->format('Y-m-d H:i')) }}" placeholder="Select pickup date and time" autocomplete="off" required>
                            <div class="invalid-feedback d-block">@error('starts_at') {{ $message }} @enderror</div>
                        </div>
                        <div class="col-md-6">
                            <label for="expected_return_at" class="form-label crm-form-label">Expected Return Date & Time <span class="crm-hindi-translation">(वापसी की तारीख़ और समय)</span> *</label>
                            <input type="text" id="expected_return_at" name="expected_return_at" data-flatpickr data-enable-time="true" data-date-format="Y-m-d H:i" class="form-control crm-form-control @error('expected_return_at') is-invalid @enderror" value="{{ old('expected_return_at', $rental?->expected_return_at?->format('Y-m-d H:i')) }}" placeholder="Select return date and time" autocomplete="off" required>
                            <div class="invalid-feedback d-block">@error('expected_return_at') {{ $message }} @enderror</div>
                        </div>
                        <div class="col-md-6">
                            <label for="pickup_location" class="form-label crm-form-label">Pickup Location <span class="crm-hindi-translation">(पिकअप स्थान)</span></label>
                            <input type="text" id="pickup_location" name="pickup_location" class="form-control crm-form-control @error('pickup_location') is-invalid @enderror" value="{{ old('pickup_location', $rental?->pickup_location) }}" maxlength="255">
                            <div class="invalid-feedback d-block">@error('pickup_location') {{ $message }} @enderror</div>
                        </div>
                        <div class="col-md-6">
                            <label for="dropoff_location" class="form-label crm-form-label">Return / Drop-off Location <span class="crm-hindi-translation">(वापसी / ड्रॉप स्थान)</span></label>
                            <input type="text" id="dropoff_location" name="dropoff_location" class="form-control crm-form-control @error('dropoff_location') is-invalid @enderror" value="{{ old('dropoff_location', $rental?->dropoff_location) }}" maxlength="255">
                            <div class="invalid-feedback d-block">@error('dropoff_location') {{ $message }} @enderror</div>
                        </div>
                    </div>
                </div>

                <div class="crm-form-section">
                    <div class="crm-form-section-header"><div class="crm-form-section-icon"><i class="bi bi-currency-rupee"></i></div><div><h5>Rental Pricing ({{ $crmCurrencySymbol }}) <span class="crm-hindi-translation">(किराये की कीमत, भारतीय रुपये)</span></h5><p>Enter rate and adjustments; totals are recalculated on save <span class="crm-hindi-translation">(दर और छूट भरें; सेव करते समय कुल राशि दोबारा जाँची जाएगी)</span>.</p></div></div>
                    <div class="row g-4">
                        <div class="col-md-4">
                            <label for="rate" class="form-label crm-form-label"><span data-rental-rate-label>Rate per day</span> ({{ $crmCurrencySymbol }}) <span class="crm-hindi-translation">(दर)</span> *</label>
                            <input type="number" id="rate" name="rate" class="form-control crm-form-control @error('rate') is-invalid @enderror" value="{{ old('rate', $rental?->rate ?? 0) }}" min="0" step="0.01" inputmode="decimal" required>
                            <div class="invalid-feedback d-block">@error('rate') {{ $message }} @enderror</div>
                        </div>
                        <div class="col-md-4">
                            <label for="discount" class="form-label crm-form-label">Discount ({{ $crmCurrencySymbol }}) <span class="crm-hindi-translation">(छूट)</span></label>
                            <input type="number" id="discount" name="discount" class="form-control crm-form-control @error('discount') is-invalid @enderror" value="{{ old('discount', $rental?->discount ?? 0) }}" min="0" step="0.01" inputmode="decimal">
                            <div class="invalid-feedback d-block">@error('discount') {{ $message }} @enderror</div>
                        </div>
                        <div class="col-md-4">
                            <label for="additional_charges" class="form-label crm-form-label">Additional Charges ({{ $crmCurrencySymbol }}) <span class="crm-hindi-translation">(अतिरिक्त शुल्क)</span></label>
                            <input type="number" id="additional_charges" name="additional_charges" class="form-control crm-form-control @error('additional_charges') is-invalid @enderror" value="{{ old('additional_charges', $rental?->additional_charges ?? 0) }}" min="0" step="0.01" inputmode="decimal">
                            <div class="invalid-feedback d-block">@error('additional_charges') {{ $message }} @enderror</div>
                        </div>
                        <div class="col-md-4">
                            <label for="tax_amount" class="form-label crm-form-label">Tax ({{ $crmCurrencySymbol }}) <span class="crm-hindi-translation">(कर)</span></label>
                            <input type="number" id="tax_amount" name="tax_amount" class="form-control crm-form-control @error('tax_amount') is-invalid @enderror" value="{{ old('tax_amount', $rental?->tax_amount ?? 0) }}" min="0" step="0.01" inputmode="decimal">
                            <div class="invalid-feedback d-block">@error('tax_amount') {{ $message }} @enderror</div>
                        </div>
                        <div class="col-md-4">
                            <label for="security_deposit" class="form-label crm-form-label">Refundable Security Deposit ({{ $crmCurrencySymbol }}) <span class="crm-hindi-translation">(वापसी योग्य जमानत)</span></label>
                            <input type="number" id="security_deposit" name="security_deposit" class="form-control crm-form-control @error('security_deposit') is-invalid @enderror" value="{{ old('security_deposit', $rental?->security_deposit ?? $crmSettings['default_security_deposit']) }}" min="0" step="0.01" inputmode="decimal">
                            <div class="invalid-feedback d-block">@error('security_deposit') {{ $message }} @enderror</div>
                        </div>
                        <div class="col-md-4">
                            <label for="late_fee_per_day" class="form-label crm-form-label">Late Return Fee per Day ({{ $crmCurrencySymbol }}) <span class="crm-hindi-translation">(देरी से वापसी का दैनिक शुल्क)</span></label>
                            <input type="number" id="late_fee_per_day" name="late_fee_per_day" class="form-control crm-form-control @error('late_fee_per_day') is-invalid @enderror" value="{{ old('late_fee_per_day', $rental?->late_fee_per_day ?? $crmSettings['default_late_fee_per_day']) }}" min="0" step="0.01" inputmode="decimal">
                            <div class="invalid-feedback d-block">@error('late_fee_per_day') {{ $message }} @enderror</div>
                        </div>
                        <div class="col-md-4">
                            <label for="km_limit_per_day" class="form-label crm-form-label">Included KM per Day <span class="crm-hindi-translation">(प्रति दिन शामिल किलोमीटर)</span></label>
                            <input type="number" id="km_limit_per_day" name="km_limit_per_day" class="form-control crm-form-control @error('km_limit_per_day') is-invalid @enderror" value="{{ old('km_limit_per_day', $rental?->km_limit_per_day) }}" min="0.01" max="99999999.99" step="0.01" inputmode="decimal" placeholder="Optional">
                            <div class="form-text">Leave blank if there is no daily kilometre limit.</div>
                            <div class="form-text">Total included for this booking: <strong data-rental-preview="km-total">—</strong></div>
                            <div class="invalid-feedback d-block">@error('km_limit_per_day') {{ $message }} @enderror</div>
                        </div>
                        <div class="col-md-4">
                            <label for="advance_paid" class="form-label crm-form-label">Advance Received ({{ $crmCurrencySymbol }}) <span class="crm-hindi-translation">(प्राप्त अग्रिम)</span></label>
                            <input type="number" id="advance_paid" name="advance_paid" class="form-control crm-form-control @error('advance_paid') is-invalid @enderror" value="{{ old('advance_paid', $rental?->advance_paid ?? 0) }}" min="0" step="0.01" inputmode="decimal" @disabled($isEdit)>
                            <div class="invalid-feedback d-block">@error('advance_paid') {{ $message }} @enderror</div>
                            @if($isEdit)<div class="form-text">Recorded advance is kept in the payment ledger. Use Customer Payments to record further payments.</div>@endif
                        </div>
                    </div>
                    <div class="row g-3 mt-3" aria-live="polite">
                        <div class="col-6 col-lg-3"><div class="crm-dashboard-label">Billable Units <span class="crm-hindi-translation">(किराये की इकाइयाँ)</span></div><div class="crm-dashboard-value" data-rental-preview="units">—</div></div>
                        <div class="col-6 col-lg-3"><div class="crm-dashboard-label">Base Amount <span class="crm-hindi-translation">(मूल राशि)</span></div><div class="crm-dashboard-value" data-rental-preview="base">—</div></div>
                        <div class="col-6 col-lg-3"><div class="crm-dashboard-label">Rental Total <span class="crm-hindi-translation">(कुल किराया)</span></div><div class="crm-dashboard-value" data-rental-preview="total">—</div></div>
                        <div class="col-6 col-lg-3"><div class="crm-dashboard-label">Balance Due <span class="crm-hindi-translation">(बाकी राशि)</span></div><div class="crm-dashboard-value" data-rental-preview="balance">—</div></div>
                    </div>
                </div>

                <div class="crm-form-section">
                    <div class="crm-form-section-header"><div class="crm-form-section-icon"><i class="bi bi-journal-text"></i></div><div><h5>Terms & Notes <span class="crm-hindi-translation">(शर्तें और टिप्पणियाँ)</span></h5><p>Record rental terms and internal notes <span class="crm-hindi-translation">(किराये की शर्तें और आंतरिक टिप्पणियाँ लिखें)</span>.</p></div></div>
                    <div class="row g-4">
                        <div class="col-12">
                            <label class="form-label crm-form-label" for="terms_document">Terms & Conditions Document <span class="crm-hindi-translation">(नियम और शर्तें दस्तावेज़)</span></label>
                            <div class="agreement-document-picker" data-rental-terms-picker tabindex="0" role="button" aria-describedby="rentalTermsDocumentHelp">
                                <input type="file" id="terms_document" name="terms_document" class="visually-hidden" data-rental-terms-input accept=".pdf,.txt,.doc,.docx,.rtf,application/pdf,text/plain,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document">
                                <div class="agreement-document-picker-icon"><i class="bi bi-cloud-arrow-up"></i></div>
                                <div class="agreement-document-picker-copy">
                                    <strong data-rental-terms-name>Drop a file here or browse <span class="crm-hindi-translation">(फ़ाइल यहाँ डालें या चुनें)</span></strong>
                                    <small id="rentalTermsDocumentHelp">PDF, TXT, DOC, DOCX, or RTF; 5 MB max <span class="crm-hindi-translation">(अधिकतम 5 MB)</span></small>
                                </div>
                                <button type="button" class="btn crm-secondary-btn btn-sm" data-rental-terms-browse><i class="bi bi-folder2-open me-1"></i>Browse</button>
                            </div>
                            <small class="invalid-feedback d-block">@error('terms_document') {{ $message }} @enderror</small>
                            <small class="small text-danger mt-2 d-none" data-rental-terms-error role="alert"></small>
                            <div class="agreement-document-preview mt-3 d-none" data-rental-terms-preview aria-live="polite"></div>
                            @if($isEdit && $rental?->terms_document_path)
                                <div class="d-flex align-items-center justify-content-between gap-2 border rounded p-3 mt-3" data-rental-existing-terms>
                                    <span><i class="bi bi-file-earmark-text me-2"></i>{{ $rental->terms_document_name }}</span>
                                    <div class="d-flex align-items-center gap-3">
                                        <a href="{{ route('rentals.terms-document', $rental) }}" target="_blank" rel="noopener" class="btn crm-secondary-btn btn-sm">Open</a>
                                        <label class="form-check mb-0">
                                            <input type="checkbox" name="delete_terms_document" value="1" class="form-check-input" @checked(old('delete_terms_document'))>
                                            <span class="form-check-label">Remove on save</span>
                                        </label>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="col-12"><label for="terms" class="form-label crm-form-label">Terms <span class="crm-hindi-translation">(शर्तें)</span></label><textarea id="terms" name="terms" class="form-control crm-form-control @error('terms') is-invalid @enderror" rows="3" maxlength="5000">{{ old('terms', $rental?->terms) }}</textarea><div class="invalid-feedback d-block">@error('terms') {{ $message }} @enderror</div></div>
                        <div class="col-12"><label for="notes" class="form-label crm-form-label">Internal Notes <span class="crm-hindi-translation">(आंतरिक टिप्पणियाँ)</span></label><textarea id="notes" name="notes" class="form-control crm-form-control @error('notes') is-invalid @enderror" rows="3" maxlength="5000">{{ old('notes', $rental?->notes) }}</textarea><div class="invalid-feedback d-block">@error('notes') {{ $message }} @enderror</div></div>
                    </div>
                </div>

                <div class="crm-form-actions"><button type="submit" class="btn crm-primary-btn"><i class="bi {{ $isEdit ? 'bi-check-lg' : 'bi-plus-lg' }} me-1"></i>{{ $isEdit ? 'Update Rental' : 'Save Booking' }} <span class="crm-hindi-translation">({{ $isEdit ? 'किराया अपडेट करें' : 'बुकिंग सेव करें' }})</span></button></div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@php
    $customerData = $customers->mapWithKeys(fn ($customer) => [$customer->id => [
        'name' => $customer->name,
        'phone' => $customer->phone,
        'email' => $customer->email,
        'license_number' => $customer->license_number,
        'photo_url' => $customer->profile_photo_path ? asset('storage/'.$customer->profile_photo_path) : null,
    ]])->all();
@endphp
<script>
document.addEventListener('DOMContentLoaded', function () {
    const termsPicker = document.querySelector('[data-rental-terms-picker]');
    if (termsPicker) {
        const termsInput = termsPicker.querySelector('[data-rental-terms-input]');
        const termsBrowse = termsPicker.querySelector('[data-rental-terms-browse]');
        const termsName = termsPicker.querySelector('[data-rental-terms-name]');
        const termsError = document.querySelector('[data-rental-terms-error]');
        const termsPreview = document.querySelector('[data-rental-terms-preview]');
        const existingTerms = document.querySelector('[data-rental-existing-terms]');

        function setTermsFile(file) {
            termsError.textContent = '';
            termsError.classList.add('d-none');
            termsPreview.replaceChildren();
            termsPreview.classList.add('d-none');
            if (!file) return;

            const extension = file.name.split('.').pop().toLowerCase();
            if (!['pdf', 'txt', 'doc', 'docx', 'rtf'].includes(extension) || file.size > 5 * 1024 * 1024) {
                termsError.textContent = !['pdf', 'txt', 'doc', 'docx', 'rtf'].includes(extension)
                    ? 'Choose a PDF, TXT, DOC, DOCX, or RTF file.'
                    : 'Files must be 5 MB or smaller.';
                termsError.classList.remove('d-none');
                termsInput.value = '';
                return;
            }

            termsName.textContent = file.name;
            termsPreview.classList.remove('d-none');
            const item = document.createElement('div');
            item.className = 'agreement-document-preview-item';
            const fileLabel = document.createElement('div');
            fileLabel.className = 'agreement-document-file-preview';
            const icon = document.createElement('i');
            icon.className = extension === 'pdf' ? 'bi bi-file-earmark-pdf' : 'bi bi-file-earmark-text';
            icon.setAttribute('aria-hidden', 'true');
            const note = document.createElement('span');
            note.textContent = 'Selected terms document';
            fileLabel.append(icon, note);
            const name = document.createElement('span');
            name.className = 'agreement-document-preview-name';
            name.textContent = file.name;
            item.append(fileLabel, name);
            termsPreview.append(item);
            if (existingTerms) existingTerms.classList.add('d-none');
        }

        termsInput.addEventListener('change', function () {
            setTermsFile(termsInput.files[0]);
        });
        termsBrowse.addEventListener('click', function (event) {
            event.stopPropagation();
            termsInput.click();
        });
        termsPicker.addEventListener('click', function (event) {
            if (event.target !== termsInput && !event.target.closest('[data-rental-terms-browse]')) termsInput.click();
        });
        termsPicker.addEventListener('keydown', function (event) {
            if (event.target === termsPicker && ['Enter', ' '].includes(event.key)) {
                event.preventDefault();
                termsInput.click();
            }
        });
        ['dragenter', 'dragover'].forEach(function (eventName) {
            termsPicker.addEventListener(eventName, function (event) {
                event.preventDefault();
                termsPicker.classList.add('is-dragging');
            });
        });
        ['dragleave', 'drop'].forEach(function (eventName) {
            termsPicker.addEventListener(eventName, function (event) {
                event.preventDefault();
                termsPicker.classList.remove('is-dragging');
            });
        });
        termsPicker.addEventListener('drop', function (event) {
            const file = event.dataTransfer.files[0];
            if (!file) return;
            const transfer = new DataTransfer();
            transfer.items.add(file);
            termsInput.files = transfer.files;
            setTermsFile(file);
        });
    }

    const rentalType = document.querySelector('[data-rental-type]');
    const rateLabel = document.querySelector('[data-rental-rate-label]');
    const startsAt = document.getElementById('starts_at');
    const returnAt = document.getElementById('expected_return_at');
    const kmLimit = document.getElementById('km_limit_per_day');
    const vehicleSelect = document.getElementById('vehicle_id');
    const customerSelect = document.getElementById('customer_id');
    const customerDetails = document.querySelector('[data-customer-details]');
    const customerPhoto = customerDetails ? customerDetails.querySelector('[data-customer-photo]') : null;
    const customerNoPhoto = customerDetails ? customerDetails.querySelector('[data-customer-no-photo]') : null;
    const customerName = customerDetails ? customerDetails.querySelector('[data-customer-name]') : null;
    const customerPhone = customerDetails ? customerDetails.querySelector('[data-customer-phone]') : null;
    const customerEmail = customerDetails ? customerDetails.querySelector('[data-customer-email]') : null;
    const customerLicense = customerDetails ? customerDetails.querySelector('[data-customer-license]') : null;
    const availabilityMessage = document.querySelector('[data-vehicle-availability]');
    const availabilityUrl = @json(route('rentals.available-vehicles'));
    const bookedDatesUrl = @json(route('rentals.vehicle-booked-dates'));
    const isEdit = @json($isEdit);
    const ignoreRentalId = @json($isEdit ? $rental->id : null);
    const isCompletedBooking = @json($isEdit && $rental?->status === 'completed');
    const rate = document.getElementById('rate');
    const fields = ['discount', 'additional_charges', 'tax_amount', 'advance_paid'].map(function (id) { return document.getElementById(id); });
    const currency = new Intl.NumberFormat('en-IN', { style: 'currency', currency: @json($crmSettings['currency'] ?: 'INR'), maximumFractionDigits: 2 });
    let availabilityRequest = 0;
    let bookedDatesRequest = 0;
    let bookedDateRanges = [];

    const customerData = @json($customerData);

    function updateCustomerDetails() {
        if (!customerDetails) return;
        const id = customerSelect.value;
        if (!id || !customerData[id]) {
            customerDetails.classList.add('d-none');
            return;
        }
        const c = customerData[id];
        customerDetails.classList.remove('d-none');
        customerName.textContent = c.name;
        customerPhone.textContent = c.phone;
        customerEmail.textContent = c.email ? '· ' + c.email : '';
        customerLicense.textContent = c.license_number ? 'DL: ' + c.license_number : '';
        if (c.photo_url) {
            customerPhoto.src = c.photo_url;
            customerPhoto.alt = c.name;
            customerPhoto.style.display = 'block';
            customerNoPhoto.style.display = 'none';
        } else {
            customerPhoto.style.display = 'none';
            customerNoPhoto.style.display = 'flex';
        }
    }

    function updateRateLabel() {
        const labels = { daily: 'Rate per day', weekly: 'Rate per week', monthly: 'Rate per month', custom: 'Rate per day', long_term: 'Rate per month' };
        rateLabel.textContent = labels[rentalType.value] || 'Rate per day';
    }

    function updateSelectedVehicleRate() {
        const selectedVehicle = vehicleSelect.options[vehicleSelect.selectedIndex];
        if (!selectedVehicle || !selectedVehicle.value) return;

        rate.value = selectedVehicle.getAttribute('data-daily-rate') || '0';
        updatePreview();
    }

    function applyBookedDateRestrictions() {
        if (!startsAt._flatpickr || !returnAt._flatpickr) return;

        const pickupCalendar = startsAt._flatpickr;
        const returnCalendar = returnAt._flatpickr;
        const pickupDate = pickupCalendar.selectedDates[0] || null;
        const toLocalDate = function (dateString) {
            const parts = dateString.split('-').map(Number);
            return new Date(parts[0], parts[1] - 1, parts[2]);
        };

        pickupCalendar.set('disable', [
            function (date) {
                return bookedDateRanges.some(function (range) {
                    return date >= toLocalDate(range.from) && date <= toLocalDate(range.to);
                });
            },
        ]);
        returnCalendar.set('disable', [
            function (date) {
                return bookedDateRanges.some(function (range) {
                    const bookedFrom = toLocalDate(range.from);
                    const bookedTo = toLocalDate(range.to);
                    return pickupDate
                        ? date >= bookedFrom && pickupDate <= bookedTo
                        : date >= bookedFrom && date <= bookedTo;
                });
            },
        ]);
    }

    function updateVehicleBookedDates() {
        const selectedVehicleId = vehicleSelect.value;
        const requestId = ++bookedDatesRequest;
        bookedDateRanges = [];
        applyBookedDateRestrictions();
        if (!selectedVehicleId || isCompletedBooking) return;

        const params = new URLSearchParams({ vehicle_id: selectedVehicleId });
        if (ignoreRentalId) params.set('ignore_rental_id', ignoreRentalId);

        fetch(bookedDatesUrl + '?' + params.toString(), { headers: { Accept: 'application/json' } })
            .then(function (response) {
                if (!response.ok) throw new Error('Booked date request failed');
                return response.json();
            })
            .then(function (data) {
                if (requestId !== bookedDatesRequest || selectedVehicleId !== vehicleSelect.value) return;
                bookedDateRanges = data.booked_dates;
                applyBookedDateRestrictions();
            })
            .catch(function () {
                if (requestId !== bookedDatesRequest || selectedVehicleId !== vehicleSelect.value) return;
                availabilityMessage.textContent = 'Could not load this vehicle’s booked dates. Please try again.';
                availabilityMessage.className = 'form-text text-danger';
            });
    }

    function updatePreview() {
        const start = startsAt.value ? new Date(startsAt.value.replace(' ', 'T')) : null;
        const end = returnAt.value ? new Date(returnAt.value.replace(' ', 'T')) : null;
        if (!start || !end || Number.isNaN(start.getTime()) || Number.isNaN(end.getTime()) || end <= start) {
            document.querySelectorAll('[data-rental-preview]').forEach(function (item) { item.textContent = '—'; });
            return;
        }

        const days = Math.max(1, Math.ceil((end - start) / 86400000));
        const dailyKm = Math.max(0, Number(kmLimit.value) || 0);
        document.querySelector('[data-rental-preview="km-total"]').textContent = dailyKm > 0
            ? new Intl.NumberFormat('en-IN', { maximumFractionDigits: 2 }).format(dailyKm * days) + ' km (' + days + ' days)'
            : '—';
        const units = rentalType.value === 'weekly' ? Math.ceil(days / 7) : (['monthly', 'long_term'].includes(rentalType.value) ? Math.ceil(days / 30) : days);
        const base = Math.max(0, Number(rate.value) || 0) * units;
        const discount = Math.max(0, Number(document.getElementById('discount').value) || 0);
        const additions = Math.max(0, Number(document.getElementById('additional_charges').value) || 0);
        const tax = Math.max(0, Number(document.getElementById('tax_amount').value) || 0);
        const advance = Math.max(0, Number(document.getElementById('advance_paid').value) || 0);
        const total = Math.max(0, base + additions + tax - discount);

        document.querySelector('[data-rental-preview="units"]').textContent = String(units);
        document.querySelector('[data-rental-preview="base"]').textContent = currency.format(base);
        document.querySelector('[data-rental-preview="total"]').textContent = currency.format(total);
        document.querySelector('[data-rental-preview="balance"]').textContent = currency.format(Math.max(0, total - advance));
    }

    function updateVehicleAvailability() {
        if (isCompletedBooking) {
            availabilityMessage.textContent = 'Completed booking: vehicle availability is not recalculated for past dates.';
            availabilityMessage.className = 'form-text';
            return;
        }

        const requestId = ++availabilityRequest;
        const starts = startsAt.value.trim();
        const ends = returnAt.value.trim();
        if (!starts || !ends) {
            availabilityMessage.textContent = 'Select pickup and return dates to check which vehicles are free.';
            availabilityMessage.className = 'form-text';
            return;
        }

        const startDate = new Date(starts.replace(' ', 'T'));
        const endDate = new Date(ends.replace(' ', 'T'));
        if (Number.isNaN(startDate.getTime()) || Number.isNaN(endDate.getTime()) || endDate <= startDate) {
            availabilityMessage.textContent = 'Return date and time must be after pickup date and time.';
            availabilityMessage.className = 'form-text text-danger';
            return;
        }

        const params = new URLSearchParams({ starts_at: starts, expected_return_at: ends });
        if (ignoreRentalId) params.set('ignore_rental_id', ignoreRentalId);
        availabilityMessage.textContent = 'Checking vehicle availability...';
        availabilityMessage.className = 'form-text';

        fetch(availabilityUrl + '?' + params.toString(), { headers: { Accept: 'application/json' } })
            .then(function (response) {
                if (!response.ok) throw new Error('Availability request failed');
                return response.json();
            })
            .then(function (data) {
                if (requestId !== availabilityRequest) return;
                const selectedId = vehicleSelect.value;
                const selectedOption = vehicleSelect.options[vehicleSelect.selectedIndex];
                let selectedVehicleAvailable = !selectedId;
                vehicleSelect.innerHTML = '<option value="">Select available vehicle</option>';
                data.vehicles.forEach(function (vehicle) {
                    const option = document.createElement('option');
                    option.value = vehicle.id;
                    option.textContent = vehicle.name + ' · ' + vehicle.registration_number + ' · ' + vehicle.status.charAt(0).toUpperCase() + vehicle.status.slice(1);
                    option.setAttribute('data-daily-rate', vehicle.daily_rate ?? '0');
                    option.selected = String(vehicle.id) === String(selectedId);
                    if (option.selected) selectedVehicleAvailable = true;
                    vehicleSelect.appendChild(option);
                });
                if (selectedId && !selectedVehicleAvailable && selectedOption) {
                    const preservedOption = selectedOption.cloneNode(true);
                    preservedOption.selected = true;
                    preservedOption.textContent = selectedOption.textContent.replace(' · Not available for selected dates', '')
                        + ' · Not available for selected dates';
                    vehicleSelect.appendChild(preservedOption);
                    availabilityMessage.textContent = 'Selected vehicle is not available for these dates. Choose another vehicle or change the dates.';
                    availabilityMessage.className = 'form-text text-danger';
                } else {
                    availabilityMessage.textContent = data.vehicles.length
                        ? data.vehicles.length + ' vehicle(s) available for the selected dates.'
                        : 'No vehicle is available for the selected dates.';
                    availabilityMessage.className = data.vehicles.length ? 'form-text text-success' : 'form-text text-danger';
                }
            })
            .catch(function () {
                if (requestId !== availabilityRequest) return;
                availabilityMessage.textContent = 'Could not check availability. Please try again.';
                availabilityMessage.className = 'form-text text-danger';
            });
    }

    function updateDateLimits(clearInvalidReturn) {
        if (!startsAt._flatpickr || !returnAt._flatpickr) return;

        const today = new Date();
        today.setHours(0, 0, 0, 0);
        if (isCompletedBooking) {
            startsAt._flatpickr.set('minDate', null);
            const pickupDate = startsAt._flatpickr.selectedDates[0] || null;
            returnAt._flatpickr.set('minDate', pickupDate);
            return;
        }

        startsAt._flatpickr.set('minDate', today);

        const pickupDate = startsAt._flatpickr.selectedDates[0] || null;
        const returnMinimum = pickupDate
            ? new Date(pickupDate.getFullYear(), pickupDate.getMonth(), pickupDate.getDate() + 1)
            : today;
        returnAt._flatpickr.set('minDate', returnMinimum);

        const returnDate = returnAt._flatpickr.selectedDates[0] || null;
        if (clearInvalidReturn && returnDate && returnDate < returnMinimum) {
            returnAt._flatpickr.clear();
        }
    }

    rentalType.addEventListener('change', function () { updateRateLabel(); updatePreview(); });
    vehicleSelect.addEventListener('change', updateSelectedVehicleRate);
    vehicleSelect.addEventListener('change', function () {
        updateVehicleBookedDates();
        updateVehicleAvailability();
    });
    customerSelect.addEventListener('change', updateCustomerDetails);
    [startsAt, returnAt].forEach(function (field) {
        field.addEventListener('change', function () {
            updateDateLimits(true);
            applyBookedDateRestrictions();
            updateVehicleAvailability();
        });
        field.addEventListener('blur', function () {
            updateDateLimits(true);
            applyBookedDateRestrictions();
            updateVehicleAvailability();
        });
    });
    [startsAt, returnAt, rate, kmLimit].concat(fields).forEach(function (field) {
        field.addEventListener('input', updatePreview);
        field.addEventListener('change', updatePreview);
    });
    updateDateLimits(false);
    applyBookedDateRestrictions();
    updateRateLabel();
    updateCustomerDetails();
    if (!isEdit && vehicleSelect.value) updateSelectedVehicleRate();
    if (vehicleSelect.value) updateVehicleBookedDates();
    updatePreview();
    updateVehicleAvailability();
});
</script>
@endpush
