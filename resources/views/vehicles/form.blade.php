@extends('layouts.app')

@section('title', $isEdit ? 'Edit Vehicle' : 'Add Vehicle')

@section('content')
@php
    $vehicleDocumentTypes = [
        'registration_certificate' => 'Registration Certificate (RC)',
        'insurance' => 'Insurance',
        'pollution_certificate' => 'Pollution Certificate (PUC)',
        'permit' => 'Permit',
        'fitness_certificate' => 'Fitness Certificate',
        'other' => 'Other',
    ];
    $documentRows = old('documents', [0 => []]);
@endphp
<div class="crm-form-page">
    <div class="crm-module-header mb-4">
        <div>
            <h1 class="crm-page-title">{{ $isEdit ? 'Edit Vehicle' : 'Add Vehicle' }}</h1>
            <p class="crm-page-subtitle">{{ $isEdit ? 'Update vehicle details and fleet ' : 'Add an owner vehicle to the managed fleet ' }}<span class="crm-hindi-translation">(वाहन बेड़ा)</span>.</p>
        </div>
        <a href="{{ route('vehicles.index') }}" class="btn crm-secondary-btn">
            <i class="bi bi-arrow-left me-1"></i>Back to Vehicles
        </a>
    </div>

    <div class="card crm-form-card">
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger crm-alert mb-4" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>Please fix the highlighted fields and try again.
                </div>
            @endif

            <form id="vehicleForm" method="POST" enctype="multipart/form-data" action="{{ $isEdit ? route('vehicles.update', $vehicle) : route('vehicles.store') }}" novalidate>
                @csrf
                @if($isEdit)
                    @method('PUT')
                @endif

                <div class="crm-form-section">
                    <div class="crm-form-section-header">
                        <div class="crm-form-section-icon"><i class="bi bi-images"></i></div>
                        <div><h5>Vehicle Photos <span class="crm-hindi-translation">(गाड़ी की तस्वीरें)</span></h5><p>Upload up to 10 JPG, PNG, or WebP images, up to 1 MB each. <span class="crm-hindi-translation">(अधिकतम 10 तस्वीरें अपलोड करें; हर तस्वीर 1 MB तक हो सकती है।)</span></p></div>
                    </div>
                    <div class="agreement-document-picker" data-image-picker tabindex="0" role="button" aria-describedby="vehicleImageHelp">
                        <input type="file" id="images" name="images[]" class="visually-hidden" data-image-input accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" multiple>
                        <div class="agreement-document-picker-icon"><i class="bi bi-cloud-arrow-up"></i></div>
                        <div class="agreement-document-picker-copy">
                            <strong data-image-name>Drop images here or browse <span class="crm-hindi-translation">(तस्वीरें यहाँ डालें या चुनें)</span></strong>
                            <small id="vehicleImageHelp">Up to 10 images; JPG, PNG or WebP; 1 MB each <span class="crm-hindi-translation">(10 तस्वीरें तक, हर तस्वीर अधिकतम 1 MB)</span></small>
                        </div>
                        <button type="button" class="btn crm-secondary-btn btn-sm" data-image-browse>
                            <i class="bi bi-folder2-open me-1"></i>Browse <span class="crm-hindi-translation">(तस्वीरें चुनें)</span>
                        </button>
                    </div>
                    @if($errors->has('images') || $errors->has('images.*'))
                        <small class="invalid-feedback d-block mt-2" id="error-images">{{ $errors->first('images') ?: $errors->first('images.*') }}</small>
                    @endif
                    <small class="small text-danger mt-2 d-none" data-image-error role="alert"></small>
                    <div class="agreement-document-preview agreement-document-preview-grid mt-3 d-none" data-image-preview aria-live="polite"></div>
                    @if($isEdit && $vehicle->images->isNotEmpty())
                        <div class="row g-3 mt-1">
                            @foreach($vehicle->images as $image)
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
                        <div class="crm-form-section-icon"><i class="bi bi-file-earmark-lock"></i></div>
                        <div><h5>Vehicle Documents <span class="crm-hindi-translation">(गाड़ी के दस्तावेज़)</span></h5><p>Upload RC, insurance, PUC, permit or fitness documents. Files are stored privately. <span class="crm-hindi-translation">(RC, बीमा, PUC, परमिट या फिटनेस दस्तावेज़ अपलोड करें। फ़ाइलें सुरक्षित रखी जाती हैं।)</span></p></div>
                    </div>

                    <div data-vehicle-document-rows data-next-index="{{ count($documentRows) }}">
                        @foreach($documentRows as $documentIndex => $documentRow)
                            <div class="row g-3 align-items-end border-bottom pb-3 mb-3 vehicle-document-row">
                                <div class="col-12 col-md-3">
                                    <label class="form-label crm-form-label">Document Type</label>
                                    <select name="documents[{{ $documentIndex }}][document_type]" data-vehicle-document-type class="form-select crm-form-control">
                                        <option value="">Select document type</option>
                                        @foreach($vehicleDocumentTypes as $type => $label)
                                            <option value="{{ $type }}" {{ ($documentRow['document_type'] ?? '') === $type ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <div class="small text-danger d-none" data-vehicle-document-type-error></div>
                                    @error('documents.'.$documentIndex.'.document_type')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12 col-md-2">
                                    <label class="form-label crm-form-label">Expiry Date</label>
                                    <input type="text" name="documents[{{ $documentIndex }}][expiry_date]" data-flatpickr data-date-format="Y-m-d" class="form-control crm-form-control" value="{{ $documentRow['expiry_date'] ?? '' }}" placeholder="No expiry date" autocomplete="off">
                                    @error('documents.'.$documentIndex.'.expiry_date')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label crm-form-label">Choose File</label>
                                    <div class="agreement-document-picker vehicle-document-picker" data-vehicle-document-picker tabindex="0" role="button">
                                        <input type="file" name="documents[{{ $documentIndex }}][file]" class="visually-hidden" data-vehicle-document-input accept=".pdf,.jpg,.jpeg,.png,.webp,application/pdf,image/jpeg,image/png,image/webp">
                                        <div class="agreement-document-picker-icon"><i class="bi bi-cloud-arrow-up" aria-hidden="true"></i></div>
                                        <div class="agreement-document-picker-copy">
                                            <strong data-vehicle-document-name>Drop file here or browse</strong>
                                            <small>Images up to 1 MB; other files up to 5 MB <span class="crm-hindi-translation">(तस्वीर 1 MB, अन्य फ़ाइल 5 MB तक)</span></small>
                                        </div>
                                        <button type="button" class="btn crm-secondary-btn btn-sm" data-vehicle-document-browse><i class="bi bi-folder2-open me-1"></i>Browse</button>
                                    </div>
                                    <small class="small text-danger mt-1 d-none" data-vehicle-document-error role="alert"></small>
                                    <div class="vehicle-document-preview mt-2 d-none" data-vehicle-document-preview aria-live="polite"></div>
                                    @error('documents.'.$documentIndex.'.file')
                                        <small class="invalid-feedback d-block">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="col-12 col-md-1 d-flex justify-content-end">
                                    <button type="button" class="btn btn-outline-danger" data-remove-vehicle-document aria-label="Remove document row" title="Remove row">
                                        <i class="bi bi-trash" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <template data-vehicle-document-template>
                        <div class="row g-3 align-items-end border-bottom pb-3 mb-3 vehicle-document-row">
                            <div class="col-12 col-md-3">
                                <label class="form-label crm-form-label">Document Type</label>
                                <select name="documents[__INDEX__][document_type]" data-vehicle-document-type class="form-select crm-form-control">
                                    <option value="">Select document type</option>
                                    @foreach($vehicleDocumentTypes as $type => $label)
                                        <option value="{{ $type }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                                <div class="small text-danger d-none" data-vehicle-document-type-error></div>
                            </div>
                            <div class="col-12 col-md-2">
                                <label class="form-label crm-form-label">Expiry Date</label>
                                <input type="text" name="documents[__INDEX__][expiry_date]" data-flatpickr data-date-format="Y-m-d" class="form-control crm-form-control" placeholder="No expiry date" autocomplete="off">
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label crm-form-label">Choose File</label>
                                <div class="agreement-document-picker vehicle-document-picker" data-vehicle-document-picker tabindex="0" role="button">
                                    <input type="file" name="documents[__INDEX__][file]" class="visually-hidden" data-vehicle-document-input accept=".pdf,.jpg,.jpeg,.png,.webp,application/pdf,image/jpeg,image/png,image/webp">
                                    <div class="agreement-document-picker-icon"><i class="bi bi-cloud-arrow-up" aria-hidden="true"></i></div>
                                    <div class="agreement-document-picker-copy">
                                        <strong data-vehicle-document-name>Drop file here or browse</strong>
                                        <small>Images up to 1 MB; other files up to 5 MB <span class="crm-hindi-translation">(तस्वीर 1 MB, अन्य फ़ाइल 5 MB तक)</span></small>
                                    </div>
                                    <button type="button" class="btn crm-secondary-btn btn-sm" data-vehicle-document-browse><i class="bi bi-folder2-open me-1"></i>Browse</button>
                                </div>
                                <small class="small text-danger mt-1 d-none" data-vehicle-document-error role="alert"></small>
                                <div class="vehicle-document-preview mt-2 d-none" data-vehicle-document-preview aria-live="polite"></div>
                            </div>
                            <div class="col-12 col-md-1 d-flex justify-content-end">
                                <button type="button" class="btn btn-outline-danger" data-remove-vehicle-document aria-label="Remove document row" title="Remove row">
                                    <i class="bi bi-trash" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>
                    </template>

                    <div class="vehicle-document-action-row mt-2">
                        <button type="button" class="btn crm-secondary-btn vehicle-document-add-button" data-add-vehicle-document aria-label="Add document" title="Add document">
                            <i class="bi bi-plus-lg" aria-hidden="true"></i>
                        </button>
                        <span class="form-text">Add a document row. Up to 10 documents per save. <span class="crm-hindi-translation">(दस्तावेज़ की एक और पंक्ति जोड़ें। एक बार में अधिकतम 10 दस्तावेज़।)</span></span>
                    </div>

                    @if($isEdit && $vehicle->documents->isNotEmpty())
                        <div class="table-responsive mt-4">
                            <table class="table align-middle mb-0">
                                <thead><tr><th>Type</th><th>Document</th><th>Expiry</th><th>Remove</th><th></th></tr></thead>
                                <tbody>
                                    @foreach($vehicle->documents as $document)
                                        <tr>
                                            <td>{{ $vehicleDocumentTypes[$document->document_type] ?? ucfirst(str_replace('_', ' ', $document->document_type)) }}</td>
                                            <td>{{ $document->original_name }}</td>
                                            <td>{{ $crmFormatDate($document->expiry_date, false, 'M d, Y') ?? 'No expiry date' }}</td>
                                            <td><label class="form-check mb-0"><input type="checkbox" name="delete_documents[]" value="{{ $document->id }}" class="form-check-input" {{ in_array($document->id, old('delete_documents', [])) ? 'checked' : '' }}><span class="form-check-label">Remove on save <span class="crm-hindi-translation">(सेव करने पर हटाएँ)</span></span></label></td>
                                            <td class="text-end"><a href="{{ route('vehicles.documents.show', [$vehicle, $document]) }}" class="btn crm-secondary-btn btn-sm" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right me-1"></i>Open</a></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>

                <div class="crm-form-section">
                    <div class="crm-form-section-header">
                        <div class="crm-form-section-icon"><i class="bi bi-car-front"></i></div>
                        <div><h5>Vehicle Details <span class="crm-hindi-translation">(गाड़ी की जानकारी)</span></h5><p>Registration and vehicle identification <span class="crm-hindi-translation">(पंजीकरण और गाड़ी की पहचान)</span>.</p></div>
                    </div>
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label for="owner_id" class="form-label crm-form-label">Owner <span class="crm-hindi-translation">(मालिक)</span></label>
                            <select id="owner_id" name="owner_id" class="form-select crm-form-control @error('owner_id') is-invalid @enderror">
                                <option value="">Select owner</option>
                                @foreach($owners as $ownerOption)
                                    <option value="{{ $ownerOption->id }}" {{ (string) old('owner_id', $vehicle?->owner_id) === (string) $ownerOption->id ? 'selected' : '' }}>{{ $ownerOption->name ?: 'Unnamed Owner' }} ({{ $ownerOption->owner_series }})</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback d-block" id="error-owner_id">@error('owner_id') {{ $message }} @enderror</div>
                            @if($owners->isEmpty())
                                <div class="form-text">Add an owner before registering a vehicle. <a href="{{ route('owners.create') }}">Add owner</a></div>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <label for="registration_number" class="form-label crm-form-label">Registration Number <span class="crm-hindi-translation">(गाड़ी का पंजीकरण नंबर)</span></label>
                            <input type="text" id="registration_number" name="registration_number" class="form-control crm-form-control @error('registration_number') is-invalid @enderror" value="{{ old('registration_number', $vehicle?->registration_number) }}" placeholder="e.g. MH02AB1234" maxlength="100" autocomplete="off">
                            <div class="invalid-feedback d-block" id="error-registration_number">@error('registration_number') {{ $message }} @enderror</div>
                        </div>
                        <div class="col-md-4">
                            <label for="make" class="form-label crm-form-label">Make <span class="crm-hindi-translation">(निर्माता)</span></label>
                            <input type="text" id="make" name="make" class="form-control crm-form-control @error('make') is-invalid @enderror" value="{{ old('make', $vehicle?->make) }}" placeholder="e.g. Toyota" maxlength="100">
                            <div class="invalid-feedback d-block" id="error-make">@error('make') {{ $message }} @enderror</div>
                        </div>
                        <div class="col-md-4">
                            <label for="model" class="form-label crm-form-label">Model <span class="crm-hindi-translation">(मॉडल)</span></label>
                            <input type="text" id="model" name="model" class="form-control crm-form-control @error('model') is-invalid @enderror" value="{{ old('model', $vehicle?->model) }}" placeholder="e.g. Innova Crysta" maxlength="100">
                            <div class="invalid-feedback d-block" id="error-model">@error('model') {{ $message }} @enderror</div>
                        </div>
                        <div class="col-md-4">
                            <label for="variant" class="form-label crm-form-label">Variant <span class="crm-hindi-translation">(वेरिएंट)</span></label>
                            <input type="text" id="variant" name="variant" class="form-control crm-form-control @error('variant') is-invalid @enderror" value="{{ old('variant', $vehicle?->variant) }}" placeholder="e.g. ZX Diesel" maxlength="100">
                            <div class="invalid-feedback d-block" id="error-variant">@error('variant') {{ $message }} @enderror</div>
                        </div>
                        <div class="col-md-4">
                            <label for="year" class="form-label crm-form-label">Year <span class="crm-hindi-translation">(निर्माण वर्ष)</span></label>
                            <input type="number" id="year" name="year" class="form-control crm-form-control @error('year') is-invalid @enderror" value="{{ old('year', $vehicle?->year) }}" placeholder="e.g. 2022" inputmode="numeric" min="1900" max="{{ now()->year + 1 }}">
                            <div class="invalid-feedback d-block" id="error-year">@error('year') {{ $message }} @enderror</div>
                        </div>
                        <div class="col-md-4">
                            <label for="category" class="form-label crm-form-label">Vehicle Category <span class="crm-hindi-translation">(गाड़ी की श्रेणी)</span></label>
                            <input type="text" id="category" name="category" class="form-control crm-form-control @error('category') is-invalid @enderror" value="{{ old('category', $vehicle?->category) }}" maxlength="100" placeholder="e.g. SUV, Sedan, Hatchback">
                            <div class="invalid-feedback d-block" id="error-category">@error('category') {{ $message }} @enderror</div>
                        </div>
                        <div class="col-md-4">
                            <label for="color" class="form-label crm-form-label">Color <span class="crm-hindi-translation">(रंग)</span></label>
                            <input type="text" id="color" name="color" class="form-control crm-form-control @error('color') is-invalid @enderror" value="{{ old('color', $vehicle?->color) }}" placeholder="e.g. Pearl White" maxlength="60">
                            <div class="invalid-feedback d-block" id="error-color">@error('color') {{ $message }} @enderror</div>
                        </div>
                        <div class="col-md-4">
                            <label for="fuel_type" class="form-label crm-form-label">Fuel Type <span class="crm-hindi-translation">(ईंधन का प्रकार)</span></label>
                            <input type="text" id="fuel_type" name="fuel_type" class="form-control crm-form-control @error('fuel_type') is-invalid @enderror" value="{{ old('fuel_type', $vehicle?->fuel_type) }}" maxlength="50" placeholder="e.g. Petrol, Diesel, Hybrid">
                            <div class="invalid-feedback d-block" id="error-fuel_type">@error('fuel_type') {{ $message }} @enderror</div>
                        </div>
                        <div class="col-md-4">
                            <label for="seating_capacity" class="form-label crm-form-label">Seating Capacity <span class="crm-hindi-translation">(बैठने की जगह)</span></label>
                            <input type="number" id="seating_capacity" name="seating_capacity" class="form-control crm-form-control @error('seating_capacity') is-invalid @enderror" value="{{ old('seating_capacity', $vehicle?->seating_capacity) }}" placeholder="e.g. 7" inputmode="numeric" min="1" max="100">
                            <div class="invalid-feedback d-block" id="error-seating_capacity">@error('seating_capacity') {{ $message }} @enderror</div>
                        </div>
                    </div>
                </div>

                <div class="crm-form-section">
                    <div class="crm-form-section-header">
                        <div class="crm-form-section-icon"><i class="bi bi-speedometer2"></i></div>
                        <div>
                            <h5>Vehicle Use & Owner Terms <span class="crm-hindi-translation">(वाहन उपयोग और मालिक की शर्तें)</span></h5>
                            <p>Record when the vehicle joined, owner payment, availability and its current condition <span class="crm-hindi-translation">(गाड़ी कब जुड़ी, मालिक को कितना भुगतान देना है और गाड़ी की मौजूदा स्थिति)</span>.</p>
                        </div>
                    </div>
                    <div class="row g-4">
                        <div class="col-md-4">
                            <label for="attached_at" class="form-label crm-form-label">Added to Business On <span class="crm-hindi-translation">(व्यवसाय में जुड़ने की तारीख)</span></label>
                            <input type="text" id="attached_at" name="attached_at" data-flatpickr data-date-format="Y-m-d" class="form-control crm-form-control @error('attached_at') is-invalid @enderror" value="{{ old('attached_at', $vehicle?->attached_at?->format('Y-m-d')) }}" placeholder="Select date" aria-label="Attachment date" autocomplete="off">
                            <div class="invalid-feedback d-block" id="error-attached_at">@error('attached_at') {{ $message }} @enderror</div>
                            <div class="form-text">Choose a date; it will be saved as YYYY-MM-DD.</div>
                        </div>
                        <div class="col-md-4">
                            <label for="monthly_owner_rent" class="form-label crm-form-label">Monthly Owner Payment ({{ $crmCurrencySymbol }}) <span class="crm-hindi-translation">(मालिक को मासिक भुगतान, भारतीय रुपये)</span></label>
                            <input type="number" id="monthly_owner_rent" name="monthly_owner_rent" class="form-control crm-form-control @error('monthly_owner_rent') is-invalid @enderror" value="{{ old('monthly_owner_rent', $vehicle?->monthly_owner_rent ?? 0) }}" placeholder="e.g. 25000.00" inputmode="decimal" min="0" step="0.01">
                            <div class="invalid-feedback d-block" id="error-monthly_owner_rent">@error('monthly_owner_rent') {{ $message }} @enderror</div>
                        </div>
                        <div class="col-md-4">
                            <label for="daily_rate" class="form-label crm-form-label">Daily Rental Price ({{ $crmCurrencySymbol }}) <span class="crm-hindi-translation">(दैनिक किराया)</span></label>
                            <input type="number" id="daily_rate" name="daily_rate" class="form-control crm-form-control @error('daily_rate') is-invalid @enderror" value="{{ old('daily_rate', $vehicle?->daily_rate ?? 0) }}" placeholder="e.g. 2500.00" inputmode="decimal" min="0" step="0.01">
                            <div class="invalid-feedback d-block" id="error-daily_rate">@error('daily_rate') {{ $message }} @enderror</div>
                        </div>
                        <div class="col-md-4">
                            <label for="status" class="form-label crm-form-label">Vehicle Status <span class="crm-hindi-translation">(गाड़ी की स्थिति)</span></label>
                            <select id="status" name="status" class="form-select crm-form-control @error('status') is-invalid @enderror">
                                @foreach(['available' => 'Available', 'reserved' => 'Reserved', 'rented' => 'Rented', 'maintenance' => 'Maintenance', 'damaged' => 'Accident / Damaged', 'inactive' => 'Inactive'] as $value => $label)
                                    <option value="{{ $value }}" {{ old('status', $vehicle?->status ?? 'available') === $value ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback d-block" id="error-status">@error('status') {{ $message }} @enderror</div>
                            <div class="form-text crm-hindi-translation">उपलब्ध = किराये के लिए तैयार; Reserved = आगे की बुकिंग; Rented = किराये पर; Maintenance = मरम्मत में; Damaged = क्षतिग्रस्त; Inactive = उपयोग में नहीं।</div>
                        </div>
                        <div class="col-md-4">
                            <label for="odometer" class="form-label crm-form-label">Distance Driven <span class="crm-hindi-translation">(अब तक चली दूरी, km)</span></label>
                            <input type="number" id="odometer" name="odometer" class="form-control crm-form-control @error('odometer') is-invalid @enderror" value="{{ old('odometer', $vehicle?->odometer) }}" placeholder="e.g. 45000" inputmode="decimal" min="0" step="0.1">
                            <div class="invalid-feedback d-block" id="error-odometer">@error('odometer') {{ $message }} @enderror</div>
                        </div>
                        <div class="col-md-4">
                            <label for="fuel_level" class="form-label crm-form-label">Fuel in Tank (%) <span class="crm-hindi-translation">(टंकी में ईंधन)</span></label>
                            <input type="number" id="fuel_level" name="fuel_level" class="form-control crm-form-control @error('fuel_level') is-invalid @enderror" value="{{ old('fuel_level', $vehicle?->fuel_level) }}" placeholder="e.g. 75" inputmode="numeric" min="0" max="100">
                            <div class="invalid-feedback d-block" id="error-fuel_level">@error('fuel_level') {{ $message }} @enderror</div>
                        </div>
                        <div class="col-md-4">
                            <label for="location" class="form-label crm-form-label">Current Location <span class="crm-hindi-translation">(गाड़ी अभी कहाँ है)</span></label>
                            <input type="text" id="location" name="location" class="form-control crm-form-control @error('location') is-invalid @enderror" value="{{ old('location', $vehicle?->location) }}" placeholder="e.g. Mumbai Airport" maxlength="255">
                            <div class="invalid-feedback d-block" id="error-location">@error('location') {{ $message }} @enderror</div>
                        </div>
                    </div>
                </div>

                <div class="crm-form-actions">
                    <button type="submit" class="btn crm-primary-btn">
                        <i class="bi {{ $isEdit ? 'bi-check-lg' : 'bi-plus-lg' }} me-1"></i>{{ $isEdit ? 'Update Vehicle' : 'Save Vehicle' }} <span class="crm-hindi-translation">{{ $isEdit ? '(गाड़ी अपडेट करें)' : '(गाड़ी सेव करें)' }}</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
