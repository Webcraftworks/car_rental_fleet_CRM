@extends('layouts.app')

@section('title', 'Rental Details | Car Rental & Fleet CRM')

@section('content')
@php
    $statusClasses = ['draft' => 'crm-status-inactive', 'confirmed' => 'crm-status-pending', 'ongoing' => 'crm-status-active', 'extended' => 'crm-status-active', 'completed' => 'crm-status-active', 'cancelled' => 'crm-status-danger', 'overdue' => 'crm-status-danger'];
    $statusHindi = ['draft' => 'मसौदा', 'confirmed' => 'पुष्ट', 'ongoing' => 'जारी', 'extended' => 'बढ़ाया गया', 'completed' => 'पूरा', 'cancelled' => 'रद्द', 'overdue' => 'अतिदेय'];
    $pickupInspection = $rental->inspections->firstWhere('phase', 'pickup');
    $returnInspection = $rental->inspections->firstWhere('phase', 'return');
    $inspectionAccessories = [
        'keys' => 'Keys',
        'spare_tire' => 'Spare tire',
        'jack' => 'Jack',
        'tool_kit' => 'Tool kit',
        'first_aid' => 'First-aid kit',
        'bonnet_interior_check' => 'Bonnet Interior Check',
        'run_test_500m' => '500 m Run Test',
        'windshield' => 'Car Windshield',
    ];
    $inspectionAccessoriesHindi = [
        'keys' => 'चाबियाँ',
        'spare_tire' => 'अतिरिक्त टायर',
        'jack' => 'जैक',
        'tool_kit' => 'टूल किट',
        'first_aid' => 'प्राथमिक उपचार किट',
        'bonnet_interior_check' => 'बोनट अंदर की जाँच',
        'run_test_500m' => '500 मीटर रन टेस्ट',
        'windshield' => 'कार विंडशील्ड',
    ];
    $vehicleImages = $rental->vehicle?->images ?? collect();
    $customerPhoto = $rental->customer?->profile_photo_path ? asset('storage/'.$rental->customer->profile_photo_path) : null;
    $editingPickup = request('edit') === 'pickup' && $pickupInspection;
    $editingReturn = request('edit') === 'return' && $returnInspection;
    $rentalPaid = $rental->payments->whereIn('category', ['rental', 'additional_charge'])->sum(fn ($payment) => $payment->transaction_type === 'refund' ? -(float) $payment->amount : (float) $payment->amount);
    $depositPaid = $rental->payments->where('category', 'security_deposit')->sum(fn ($payment) => $payment->transaction_type === 'refund' ? -(float) $payment->amount : (float) $payment->amount);
    $travelledDistance = $pickupInspection?->odometer !== null && $returnInspection?->odometer !== null ? max(0, (float) $returnInspection->odometer - (float) $pickupInspection->odometer) : null;
    $paymentStatus = (float) $rental->balance_amount <= 0 ? 'Paid' : ($rentalPaid > 0 ? 'Partially Paid' : 'Unpaid');
    $inspectionEditingLocked = (float) $rental->total_amount > 0 && (float) $rental->balance_amount <= 0;
@endphp
<div class="container-fluid">
    <div class="crm-module-header crm-animate-fade-up">
        <div><h4 class="crm-page-title">Rental Details <span class="crm-hindi-translation">(किराये की जानकारी)</span></h4><p class="crm-page-subtitle">{{ $rental->rental_number }}</p></div>
        <div class="d-flex gap-2">
            @can('permission', 'rentals.edit')
                <a href="{{ route('rentals.edit', $rental) }}" class="btn crm-secondary-btn"><i class="bi bi-pencil me-1"></i>Edit Booking <span class="crm-hindi-translation">(बुकिंग संपादित करें)</span></a>
            @endcan
            @can('permission', 'rentals.view')
                <a href="{{ route('rentals.invoice', $rental) }}" class="btn crm-secondary-btn" target="_blank" rel="noopener"><i class="bi bi-receipt me-1"></i>Invoice</a>
            @endcan
            <a href="{{ route('rentals.index') }}" class="btn crm-primary-btn"><i class="bi bi-arrow-left me-1"></i>Back to Rentals <span class="crm-hindi-translation">(बुकिंग पर वापस)</span></a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12 col-xl-4">
            <div class="crm-card crm-animate-fade-up p-4 h-100">
                <div class="crm-user-table-profile mb-4"><div class="crm-table-avatar"><i class="bi bi-calendar2-check"></i></div><div><div class="crm-table-user-name">{{ $rental->rental_number }}</div><div class="crm-table-user-id">{{ ucfirst(str_replace('_', ' ', $rental->rental_type)) }}</div></div></div>
                <div class="mb-3"><div class="crm-dashboard-label">Booking Status <span class="crm-hindi-translation">(बुकिंग की स्थिति)</span></div><span class="crm-status-badge {{ $statusClasses[$rental->status] ?? 'crm-status-inactive' }}"><span class="crm-status-dot"></span>{{ ucfirst(str_replace('_', ' ', $rental->status)) }} <span class="crm-hindi-translation">({{ $statusHindi[$rental->status] ?? '' }})</span></span></div>
                <div class="mb-3"><div class="crm-dashboard-label">Rental Total <span class="crm-hindi-translation">(कुल किराया)</span></div><div class="crm-dashboard-value">{{ $crmCurrencySymbol }}{{ number_format((float) $rental->total_amount, 2) }}</div></div>
                <div class="mb-3"><div class="crm-dashboard-label">Advance Paid <span class="crm-hindi-translation">(अग्रिम जमा)</span></div><div>{{ $crmCurrencySymbol }}{{ number_format((float) $rental->advance_paid, 2) }}</div></div>
                <div class="mb-3"><div class="crm-dashboard-label">Balance Due <span class="crm-hindi-translation">(बाकी राशि)</span></div><div class="crm-dashboard-value">{{ $crmCurrencySymbol }}{{ number_format((float) $rental->balance_amount, 2) }}</div></div>
                <div><div class="crm-dashboard-label">Refundable Deposit <span class="crm-hindi-translation">(वापसी योग्य जमानत)</span></div><div>{{ $crmCurrencySymbol }}{{ number_format((float) $rental->security_deposit, 2) }}</div></div>
            </div>
        </div>
        <div class="col-12 col-xl-8">
            <div class="crm-card crm-animate-fade-up p-4 mb-4">
                <h5 class="fw-bold mb-3">Rental Schedule <span class="crm-hindi-translation">(किराये का समय)</span></h5>
                <div class="row g-3">
                    <div class="col-md-6"><strong>Pickup <span class="crm-hindi-translation">(पिकअप)</span>:</strong><div>{{ $crmFormatDate($rental->starts_at, true, 'M d, Y H:i') }}</div></div>
                    <div class="col-md-6"><strong>Expected Return <span class="crm-hindi-translation">(अपेक्षित वापसी)</span>:</strong><div>{{ $crmFormatDate($rental->expected_return_at, true, 'M d, Y H:i') }}</div></div>
                    <div class="col-md-6"><strong>Actual Return <span class="crm-hindi-translation">(वास्तविक वापसी)</span>:</strong><div>{{ $crmFormatDate($rental->actual_return_at, true, 'M d, Y H:i') ?? 'Not returned yet' }}</div></div>
                    <div class="col-md-6"><strong>Billable Units <span class="crm-hindi-translation">(किराये की इकाइयाँ)</span>:</strong><div>{{ $rental->billable_units }}</div></div>
                    @if($rental->km_limit_per_day !== null)
                        <div class="col-md-6"><strong>Included KM per Day:</strong><div>{{ number_format((float) $rental->km_limit_per_day, 2) }} km</div></div>
                        <div class="col-md-6"><strong>Total Included KM:</strong><div>{{ number_format((float) $rental->total_included_km, 2) }} km for {{ max(1, (int) ceil($rental->starts_at->diffInSeconds($rental->expected_return_at) / 86400)) }} days</div></div>
                    @endif
                    <div class="col-md-6"><strong>Pickup Location <span class="crm-hindi-translation">(पिकअप स्थान)</span>:</strong><div>{{ $rental->pickup_location ?: 'Not set' }}</div></div>
                    <div class="col-md-6"><strong>Return Location <span class="crm-hindi-translation">(वापसी स्थान)</span>:</strong><div>{{ $rental->dropoff_location ?: 'Not set' }}</div></div>
                </div>
            </div>
            <div class="crm-card crm-animate-fade-up p-4">
                <h5 class="fw-bold mb-3">Customer & Vehicle <span class="crm-hindi-translation">(ग्राहक और गाड़ी)</span></h5>
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="mb-2"><strong>Customer <span class="crm-hindi-translation">(ग्राहक)</span>:</strong></div>
                        <div class="d-flex align-items-start gap-3">
                            @if($customerPhoto)
                                <a href="{{ $customerPhoto }}" target="_blank" rel="noopener"><img src="{{ $customerPhoto }}" alt="{{ $rental->customer?->name }}" class="crm-table-avatar" style="width:80px;height:80px;object-fit:cover"></a>
                            @else
                                <div class="crm-table-avatar" style="width:80px;height:80px;background:#e9ecef;color:#6c757d;display:flex;align-items:center;justify-content:center"><i class="bi bi-person-fill" style="font-size:36px"></i></div>
                            @endif
                            <div class="flex-grow-1">
                                <div class="crm-table-user-name"><a href="{{ route('customers.show', $rental->customer) }}">{{ $rental->customer?->name }}</a></div>
                                <div class="crm-table-user-id">
                                    <div>{{ $rental->customer?->phone }}</div>
                                    @if($rental->customer?->email)<div class="small text-muted">{{ $rental->customer->email }}</div>@endif
                                    @if($rental->customer?->license_number)<div class="small text-muted">DL: {{ $rental->customer->license_number }}</div>@endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-2"><strong>Vehicle <span class="crm-hindi-translation">(गाड़ी)</span>:</strong></div>
                        <div class="mb-2"><a href="{{ route('vehicles.show', $rental->vehicle) }}">{{ $rental->vehicle?->name }}</a> · {{ $rental->vehicle?->registration_number }}</div>
                        @if($vehicleImages->count() > 1)
                            <div id="rentalVehicleImages{{ $rental->vehicle_id }}" class="carousel slide crm-rate-card-media" style="height:200px;border-radius:8px;overflow:hidden" data-bs-ride="carousel" data-bs-interval="3500" data-bs-pause="hover">
                                <div class="carousel-indicators">
                                    @foreach($vehicleImages as $imageIndex => $image)
                                        <button type="button" data-bs-target="#rentalVehicleImages{{ $rental->vehicle_id }}" data-bs-slide-to="{{ $imageIndex }}" class="{{ $imageIndex === 0 ? 'active' : '' }}" aria-current="{{ $imageIndex === 0 ? 'true' : 'false' }}" aria-label="Vehicle image {{ $imageIndex + 1 }}"></button>
                                    @endforeach
                                </div>
                                <div class="carousel-inner h-100">
                                    @foreach($vehicleImages as $imageIndex => $image)
                                        <div class="carousel-item h-100 {{ $imageIndex === 0 ? 'active' : '' }}">
                                            <a href="{{ asset('storage/'.$image->path) }}" target="_blank" rel="noopener"><img src="{{ asset('storage/'.$image->path) }}" alt="{{ $rental->vehicle?->name }} image {{ $imageIndex + 1 }}" style="width:100%;height:100%;object-fit:cover"></a>
                                        </div>
                                    @endforeach
                                </div>
                                <button class="carousel-control-prev" type="button" data-bs-target="#rentalVehicleImages{{ $rental->vehicle_id }}" data-bs-slide="prev" aria-label="Previous vehicle image"><span class="carousel-control-prev-icon"></span></button>
                                <button class="carousel-control-next" type="button" data-bs-target="#rentalVehicleImages{{ $rental->vehicle_id }}" data-bs-slide="next" aria-label="Next vehicle image"><span class="carousel-control-next-icon"></span></button>
                            </div>
                        @elseif($vehicleImages->count() === 1)
                            <a href="{{ asset('storage/'.$vehicleImages->first()->path) }}" target="_blank" rel="noopener"><img src="{{ asset('storage/'.$vehicleImages->first()->path) }}" alt="{{ $vehicleImages->first()->original_name }}" class="crm-full-image crm-full-image--compact"></a>
                        @else
                            <div class="crm-rate-card-no-image" style="height:200px;border-radius:8px"><i class="bi bi-car-front-fill"></i><span>No vehicle photo uploaded.</span></div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($rental->terms || $rental->terms_document_path)
        <div class="crm-card crm-animate-fade-up p-4 mt-4">
            <h5 class="fw-bold mb-3">Terms & Conditions</h5>
            @if($rental->terms)<p class="mb-3">{{ $rental->terms }}</p>@endif
            @if($rental->terms_document_path)
                <a href="{{ route('rentals.terms-document', $rental) }}" target="_blank" rel="noopener" class="btn crm-secondary-btn">
                    <i class="bi bi-file-earmark-text me-1"></i>{{ $rental->terms_document_name ?: 'Open terms document' }}
                </a>
            @endif
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger crm-alert mt-4" role="alert">
            <strong>Please fix the inspection details:</strong> <span class="crm-hindi-translation">(कृपया जाँच की जानकारी ठीक करें:)</span>
            <ul class="mb-0 mt-2">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    @if((($rental->status === 'confirmed' && !$pickupInspection) || $editingPickup) && !($editingPickup && $inspectionEditingLocked))
        <div class="crm-card crm-animate-fade-up p-4 mt-4">
            <div class="crm-form-section-header mb-3"><div class="crm-form-section-icon"><i class="bi bi-box-arrow-up-right"></i></div><div><h5>{{ $editingPickup ? 'Edit Pickup Inspection' : 'Vehicle Pickup Checklist' }} <span class="crm-hindi-translation">({{ $editingPickup ? 'पिकअप जाँच बदलें' : 'गाड़ी पिकअप जाँच सूची' }})</span></h5><p>{{ $editingPickup ? 'Update the saved pickup condition and handover details.' : 'Record the vehicle condition and handover details before starting the rental' }} <span class="crm-hindi-translation">(गाड़ी की स्थिति और सौंपने की जानकारी दर्ज करें)</span>.</p></div></div>
            <form method="POST" enctype="multipart/form-data" action="{{ route('rentals.inspections.store', [$rental, 'pickup']) }}" data-inspection-form>
                @csrf
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label crm-form-label" for="pickup_happened_at">Pickup Date & Time <span class="crm-hindi-translation">(पिकअप की तारीख़ और समय)</span></label><input id="pickup_happened_at" type="text" name="happened_at" data-flatpickr data-enable-time="true" data-date-format="Y-m-d H:i" class="form-control crm-form-control" value="{{ $pickupInspection?->happened_at?->format('Y-m-d H:i') ?? now()->format('Y-m-d H:i') }}" autocomplete="off" required></div>
                    <div class="col-md-6"><label class="form-label crm-form-label" for="pickup_location_check">Pickup Location <span class="crm-hindi-translation">(पिकअप स्थान)</span></label><input id="pickup_location_check" type="text" name="location" class="form-control crm-form-control" value="{{ $pickupInspection?->location ?? $rental->pickup_location }}" maxlength="255"></div>
                    <div class="col-md-4"><label class="form-label crm-form-label" for="pickup_odometer">Odometer (km) <span class="crm-hindi-translation">(ओडोमीटर)</span></label><input id="pickup_odometer" type="number" name="odometer" class="form-control crm-form-control" min="0" step="0.1" inputmode="decimal" value="{{ $pickupInspection?->odometer }}"></div>
                    <div class="col-md-4"><label class="form-label crm-form-label" for="pickup_fuel">Fuel Level (%) <span class="crm-hindi-translation">(ईंधन स्तर)</span></label><input id="pickup_fuel" type="number" name="fuel_level" class="form-control crm-form-control" min="0" max="100" value="{{ $pickupInspection?->fuel_level }}"></div>
                    <div class="col-md-4"><label class="form-label crm-form-label" for="pickup_exterior">Exterior Condition <span class="crm-hindi-translation">(बाहरी स्थिति)</span></label><select id="pickup_exterior" name="exterior_condition" class="form-select crm-form-control"><option value="good" @selected(($pickupInspection?->exterior_condition ?? 'good') === 'good')>Good (अच्छी)</option><option value="fair" @selected($pickupInspection?->exterior_condition === 'fair')>Fair (ठीक)</option><option value="poor" @selected($pickupInspection?->exterior_condition === 'poor')>Needs attention (ध्यान दें)</option></select></div>
                    <div class="col-md-6"><label class="form-label crm-form-label" for="pickup_interior">Interior Condition <span class="crm-hindi-translation">(अंदरूनी स्थिति)</span></label><select id="pickup_interior" name="interior_condition" class="form-select crm-form-control"><option value="good" @selected(($pickupInspection?->interior_condition ?? 'good') === 'good')>Good (अच्छी)</option><option value="fair" @selected($pickupInspection?->interior_condition === 'fair')>Fair (ठीक)</option><option value="poor" @selected($pickupInspection?->interior_condition === 'poor')>Needs attention (ध्यान दें)</option></select></div>
                    <div class="col-md-6"><label class="form-label crm-form-label" for="pickup_damage">Existing Scratches / Damage <span class="crm-hindi-translation">(पहले से मौजूद खरोंच / नुकसान)</span></label><input id="pickup_damage" type="text" name="damage_notes" class="form-control crm-form-control" value="{{ $pickupInspection?->damage_notes }}" maxlength="4000"></div>
                    <div class="col-12"><div class="form-label crm-form-label">Accessories <span class="crm-hindi-translation">(सामान)</span></div><div class="d-flex flex-wrap gap-3">@foreach($inspectionAccessories as $key => $label)<label class="form-check"><input class="form-check-input" type="checkbox" name="accessories[]" value="{{ $key }}" @checked($editingPickup && is_array($pickupInspection?->accessories) && in_array($key, $pickupInspection?->accessories))><span class="form-check-label">{{ $label }} <span class="crm-hindi-translation">({{ $inspectionAccessoriesHindi[$key] }})</span></span></label>@endforeach</div></div>
                    <div class="col-12">
                        <label class="form-label crm-form-label">Pickup Photos <span class="crm-hindi-translation">(पिकअप की तस्वीरें)</span></label>
                        @if($editingPickup && $pickupInspection->photos->isNotEmpty())
                            <div class="mb-3"><div class="small text-muted mb-2">Saved photos (click 🗑 to remove)</div><div class="row g-3" data-existing-inspection-photos>@foreach($pickupInspection->photos as $photo)<div class="col-6 col-md-3 position-relative" data-inspection-photo data-photo-id="{{ $photo->id }}"><a href="{{ route('rentals.inspection-photos.show', [$rental, $photo]) }}" target="_blank" rel="noopener"><img src="{{ route('rentals.inspection-photos.show', [$rental, $photo]) }}" alt="{{ $photo->original_name }}" class="crm-full-image crm-full-image--compact"></a><button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 mt-1 me-1" data-delete-inspection-photo data-url="{{ route('rentals.inspection-photos.destroy', [$rental, $photo]) }}" aria-label="Delete photo"><i class="bi bi-trash"></i></button></div>@endforeach</div></div>
                        @endif
                        <div class="agreement-document-picker" data-image-picker tabindex="0" role="button" aria-describedby="pickupPhotosHelp">
                            <input type="file" name="photos[]" class="visually-hidden" data-image-input accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" multiple>
                            <div class="agreement-document-picker-icon"><i class="bi bi-camera"></i></div><div class="agreement-document-picker-copy"><strong data-image-name>Drop photos here or browse <span class="crm-hindi-translation">(तस्वीरें यहाँ छोड़ें या चुनें)</span></strong><small id="pickupPhotosHelp">Up to 10 photos; 1 MB each <span class="crm-hindi-translation">(अधिकतम 10 तस्वीरें; हर एक 1 MB तक)</span></small></div>
                            <button type="button" class="btn crm-secondary-btn btn-sm" data-image-browse><i class="bi bi-folder2-open me-1"></i>Browse <span class="crm-hindi-translation">(चुनें)</span></button>
                        </div>
                        @if($errors->has('photos.*'))<small class="invalid-feedback d-block mt-2">{{ $errors->first('photos.*') }}</small>@endif
                        <small class="small text-danger mt-2 d-none" data-image-error role="alert"></small><div class="agreement-document-preview agreement-document-preview-grid mt-3 d-none" data-image-preview aria-live="polite"></div>
                    </div>
                    <div class="col-md-6"><label class="form-check"><input class="form-check-input" type="checkbox" name="customer_acknowledged" value="1" @checked((bool) $pickupInspection?->customer_acknowledged)><span class="form-check-label">Customer confirmed vehicle condition <span class="crm-hindi-translation">(ग्राहक ने गाड़ी की स्थिति की पुष्टि की)</span></span></label></div>
                    <div class="col-md-6"><label class="form-label crm-form-label" for="pickup_signature">Acknowledgement Name <span class="crm-hindi-translation">(पुष्टि करने वाले का नाम)</span></label><input id="pickup_signature" type="text" name="customer_signature_name" class="form-control crm-form-control" maxlength="255" value="{{ $pickupInspection?->customer_signature_name }}"></div>
                </div>
                <div class="crm-form-actions mt-4"><button type="submit" class="btn crm-primary-btn"><i class="bi bi-check2-circle me-1"></i>{{ $editingPickup ? 'Update Pickup Inspection' : 'Confirm Pickup & Start Rental' }} <span class="crm-hindi-translation">({{ $editingPickup ? 'पिकअप जाँच अपडेट करें' : 'पिकअप पुष्टि करें और किराया शुरू करें' }})</span></button></div>
            </form>
        </div>
    @endif

    @if(((in_array($rental->status, ['ongoing', 'extended', 'overdue'], true) && !$returnInspection) || $editingReturn) && !($editingReturn && $inspectionEditingLocked))
        <div class="crm-card crm-animate-fade-up p-4 mt-4">
            <div class="crm-form-section-header mb-3"><div class="crm-form-section-icon"><i class="bi bi-box-arrow-in-left"></i></div><div><h5>{{ $editingReturn ? 'Edit Return Inspection' : 'Vehicle Return & Settlement' }} <span class="crm-hindi-translation">({{ $editingReturn ? 'वापसी जाँच बदलें' : 'गाड़ी वापसी और हिसाब' }})</span></h5><p>{{ $editingReturn ? 'Update the saved return condition and settlement details.' : 'Inspect the return, record damage and charges, then complete the rental' }} <span class="crm-hindi-translation">(वापसी की जाँच, नुकसान और शुल्क दर्ज करें)</span>.</p></div></div>
            <form method="POST" enctype="multipart/form-data" action="{{ route('rentals.inspections.store', [$rental, 'return']) }}" data-inspection-form>
                @csrf
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label crm-form-label" for="return_happened_at">Actual Return Date & Time <span class="crm-hindi-translation">(वास्तविक वापसी की तारीख़ और समय)</span></label><input id="return_happened_at" type="text" name="happened_at" data-flatpickr data-enable-time="true" data-date-format="Y-m-d H:i" class="form-control crm-form-control" value="{{ $returnInspection?->happened_at?->format('Y-m-d H:i') ?? now()->format('Y-m-d H:i') }}" autocomplete="off" required></div>
                    <div class="col-md-6"><label class="form-label crm-form-label" for="return_location_check">Return Location <span class="crm-hindi-translation">(वापसी स्थान)</span></label><input id="return_location_check" type="text" name="location" class="form-control crm-form-control" value="{{ $returnInspection?->location ?? $rental->dropoff_location }}" maxlength="255"></div>
                    <div class="col-md-4"><label class="form-label crm-form-label" for="return_odometer">Return Odometer (km) <span class="crm-hindi-translation">(वापसी ओडोमीटर)</span></label><input id="return_odometer" type="number" name="odometer" class="form-control crm-form-control" min="0" step="0.1" inputmode="decimal" value="{{ $returnInspection?->odometer }}"></div>
                    <div class="col-md-4"><label class="form-label crm-form-label" for="return_fuel">Fuel Level (%) <span class="crm-hindi-translation">(ईंधन स्तर)</span></label><input id="return_fuel" type="number" name="fuel_level" class="form-control crm-form-control" min="0" max="100" value="{{ $returnInspection?->fuel_level }}"></div>
                    <div class="col-md-4"><label class="form-label crm-form-label" for="return_exterior">Exterior Condition <span class="crm-hindi-translation">(बाहरी स्थिति)</span></label><select id="return_exterior" name="exterior_condition" class="form-select crm-form-control"><option value="good" @selected(($returnInspection?->exterior_condition ?? 'good') === 'good')>Good (अच्छी)</option><option value="fair" @selected($returnInspection?->exterior_condition === 'fair')>Fair (ठीक)</option><option value="poor" @selected($returnInspection?->exterior_condition === 'poor')>Needs attention (ध्यान दें)</option></select></div>
                    <div class="col-md-6"><label class="form-label crm-form-label" for="return_interior">Interior Condition <span class="crm-hindi-translation">(अंदरूनी स्थिति)</span></label><select id="return_interior" name="interior_condition" class="form-select crm-form-control"><option value="good" @selected(($returnInspection?->interior_condition ?? 'good') === 'good')>Good (अच्छी)</option><option value="fair" @selected($returnInspection?->interior_condition === 'fair')>Fair (ठीक)</option><option value="poor" @selected($returnInspection?->interior_condition === 'poor')>Needs attention (ध्यान दें)</option></select></div>
                    <div class="col-md-6"><label class="form-label crm-form-label" for="return_damage">New Damage / Fuel / Cleaning Notes <span class="crm-hindi-translation">(नया नुकसान / ईंधन / सफ़ाई विवरण)</span></label><input id="return_damage" type="text" name="damage_notes" class="form-control crm-form-control" value="{{ $returnInspection?->damage_notes }}" maxlength="4000"></div>
                    <div class="col-12"><div class="form-label crm-form-label">Returned Accessories <span class="crm-hindi-translation">(वापस मिला सामान)</span></div><div class="d-flex flex-wrap gap-3">@foreach($inspectionAccessories as $key => $label)<label class="form-check"><input class="form-check-input" type="checkbox" name="accessories[]" value="{{ $key }}" @checked(($editingReturn && is_array($returnInspection?->accessories) && in_array($key, $returnInspection?->accessories)) || (!$editingReturn && is_array($pickupInspection?->accessories) && in_array($key, $pickupInspection?->accessories)))><span class="form-check-label">{{ $label }} <span class="crm-hindi-translation">({{ $inspectionAccessoriesHindi[$key] }})</span></span></label>@endforeach</div></div>
                    <div class="col-md-6"><label class="form-check"><input class="form-check-input" type="checkbox" name="customer_acknowledged" value="1" @checked((bool) $returnInspection?->customer_acknowledged)><span class="form-check-label">Customer confirmed return condition <span class="crm-hindi-translation">(ग्राहक ने वापसी की स्थिति की पुष्टि की)</span></span></label></div>
                    <div class="col-md-6"><label class="form-check"><input class="form-check-input" type="checkbox" name="vehicle_damaged" value="1" @checked($returnInspection?->vehicle_damaged)><span class="form-check-label">Keep vehicle blocked for damage <span class="crm-hindi-translation">(नुकसान के कारण गाड़ी रोकें)</span></span></label></div>
                    <div class="col-12">
                        <label class="form-label crm-form-label">Return Photos <span class="crm-hindi-translation">(वापसी की तस्वीरें)</span></label>
                        @if($editingReturn && $returnInspection->photos->isNotEmpty())
                            <div class="mb-3"><div class="small text-muted mb-2">Saved photos (click 🗑 to remove)</div><div class="row g-3" data-existing-inspection-photos>@foreach($returnInspection->photos as $photo)<div class="col-6 col-md-3 position-relative" data-inspection-photo data-photo-id="{{ $photo->id }}"><a href="{{ route('rentals.inspection-photos.show', [$rental, $photo]) }}" target="_blank" rel="noopener"><img src="{{ route('rentals.inspection-photos.show', [$rental, $photo]) }}" alt="{{ $photo->original_name }}" class="crm-full-image crm-full-image--compact"></a><button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 mt-1 me-1" data-delete-inspection-photo data-url="{{ route('rentals.inspection-photos.destroy', [$rental, $photo]) }}" aria-label="Delete photo"><i class="bi bi-trash"></i></button></div>@endforeach</div></div>
                        @endif
                        <div class="agreement-document-picker" data-image-picker tabindex="0" role="button" aria-describedby="returnPhotosHelp">
                            <input type="file" name="photos[]" class="visually-hidden" data-image-input accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" multiple>
                            <div class="agreement-document-picker-icon"><i class="bi bi-camera"></i></div><div class="agreement-document-picker-copy"><strong data-image-name>Drop photos here or browse <span class="crm-hindi-translation">(तस्वीरें यहाँ छोड़ें या चुनें)</span></strong><small id="returnPhotosHelp">Up to 10 photos; 1 MB each <span class="crm-hindi-translation">(अधिकतम 10 तस्वीरें; हर एक 1 MB तक)</span></small></div>
                            <button type="button" class="btn crm-secondary-btn btn-sm" data-image-browse><i class="bi bi-folder2-open me-1"></i>Browse <span class="crm-hindi-translation">(चुनें)</span></button>
                        </div>
                        @if($errors->has('photos.*'))<small class="invalid-feedback d-block mt-2">{{ $errors->first('photos.*') }}</small>@endif
                        <small class="small text-danger mt-2 d-none" data-image-error role="alert"></small><div class="agreement-document-preview agreement-document-preview-grid mt-3 d-none" data-image-preview aria-live="polite"></div>
                    </div>
                    <div class="col-12">
                        <div class="d-flex align-items-center justify-content-between gap-2 mb-2"><div><strong>Additional Charges ({{ $crmCurrencySymbol }}) <span class="crm-hindi-translation">(अतिरिक्त शुल्क)</span></strong><div class="small text-muted">Late fee is added automatically from the saved daily rate. <span class="crm-hindi-translation">(देरी का शुल्क तय दैनिक दर से अपने-आप जुड़ेगा।)</span></div></div><button type="button" class="btn crm-secondary-btn vehicle-document-add-button" data-add-rental-charge aria-label="Add charge / शुल्क जोड़ें" title="Add charge"><i class="bi bi-plus-lg" aria-hidden="true"></i></button></div>
                        <div data-rental-charge-rows data-next-index="1">
                            <div class="row g-2 align-items-end mb-2 rental-charge-row">
                                <div class="col-12 col-md-3"><label class="form-label crm-form-label">Type <span class="crm-hindi-translation">(प्रकार)</span></label><select name="charges[0][charge_type]" class="form-select crm-form-control"><option value="" selected disabled>Select type (प्रकार चुनें)</option><option value="damage">Damage (नुकसान)</option><option value="fuel">Fuel (ईंधन)</option><option value="cleaning">Cleaning (सफ़ाई)</option><option value="traffic_fine">Traffic fine (जुर्माना)</option><option value="other">Other (अन्य)</option></select></div>
                                <div class="col-12 col-md-6"><label class="form-label crm-form-label">Description <span class="crm-hindi-translation">(विवरण)</span></label><input type="text" name="charges[0][description]" class="form-control crm-form-control" maxlength="255"></div>
                                <div class="col-8 col-md-2"><label class="form-label crm-form-label">Amount ({{ $crmCurrencySymbol }}) <span class="crm-hindi-translation">(राशि)</span></label><input type="number" name="charges[0][amount]" class="form-control crm-form-control" min="0.01" step="0.01"></div>
                                <div class="col-4 col-md-1"><label class="form-label crm-form-label">&nbsp;</label><button type="button" class="btn btn-outline-danger" data-remove-rental-charge aria-label="Remove charge / शुल्क हटाएँ" title="Remove charge"><i class="bi bi-trash" aria-hidden="true"></i></button></div>
                            </div>
                        </div>
                        <template data-rental-charge-template><div class="row g-2 align-items-end mb-2 rental-charge-row">
                            <div class="col-12 col-md-3"><label class="form-label crm-form-label">Type <span class="crm-hindi-translation">(प्रकार)</span></label><select name="charges[__INDEX__][charge_type]" class="form-select crm-form-control"><option value="" selected disabled>Select type (प्रकार चुनें)</option><option value="damage">Damage (नुकसान)</option><option value="fuel">Fuel (ईंधन)</option><option value="cleaning">Cleaning (सफ़ाई)</option><option value="traffic_fine">Traffic fine (जुर्माना)</option><option value="other">Other (अन्य)</option></select></div>
                            <div class="col-12 col-md-6"><label class="form-label crm-form-label">Description <span class="crm-hindi-translation">(विवरण)</span></label><input type="text" name="charges[__INDEX__][description]" class="form-control crm-form-control" maxlength="255"></div>
                            <div class="col-8 col-md-2"><label class="form-label crm-form-label">Amount ({{ $crmCurrencySymbol }}) <span class="crm-hindi-translation">(राशि)</span></label><input type="number" name="charges[__INDEX__][amount]" class="form-control crm-form-control" min="0.01" step="0.01"></div>
                            <div class="col-4 col-md-1"><label class="form-label crm-form-label">&nbsp;</label><button type="button" class="btn btn-outline-danger" data-remove-rental-charge aria-label="Remove charge / शुल्क हटाएँ" title="Remove charge"><i class="bi bi-trash" aria-hidden="true"></i></button></div>
                        </div></template>
                        <div class="small text-muted mt-2">Estimated late fee: <strong data-late-fee-preview>{{ $crmCurrencySymbol }}0.00</strong></div>
                    </div>
                </div>
                <div class="crm-form-actions mt-4"><button type="submit" class="btn crm-primary-btn"><i class="bi bi-check2-circle me-1"></i>{{ $editingReturn ? 'Update Return Inspection' : 'Complete Return & Settle' }} <span class="crm-hindi-translation">({{ $editingReturn ? 'वापसी जाँच अपडेट करें' : 'वापसी पूरी करें और हिसाब निपटाएँ' }})</span></button></div>
            </form>
        </div>
    @endif

    @foreach($rental->inspections as $inspection)
        <div class="crm-card crm-animate-fade-up p-4 mt-4">
            <div class="d-flex align-items-center justify-content-between gap-2 mb-3"><h5 class="fw-bold mb-0">{{ ucfirst($inspection->phase) }} Inspection <span class="crm-hindi-translation">({{ $inspection->phase === 'pickup' ? 'पिकअप जाँच' : 'वापसी जाँच' }})</span></h5>@if(!$inspectionEditingLocked)<a href="{{ route('rentals.show', [$rental, 'edit' => $inspection->phase]) }}" class="btn crm-secondary-btn btn-sm"><i class="bi bi-pencil me-1"></i>Edit Inspection <span class="crm-hindi-translation">(जाँच बदलें)</span></a>@else<span class="crm-status-badge crm-status-active"><span class="crm-status-dot"></span>Paid · Locked <span class="crm-hindi-translation">(भुगतान पूर्ण · लॉक)</span></span>@endif</div>
            <div class="row g-3 mb-3">
                <div class="col-md-3"><strong>Date & Time <span class="crm-hindi-translation">(तारीख़ और समय)</span>:</strong><div>{{ $crmFormatDate($inspection->happened_at, true, 'M d, Y H:i') }}</div></div>
                <div class="col-md-3"><strong>Odometer <span class="crm-hindi-translation">(ओडोमीटर)</span>:</strong><div>{{ $inspection->odometer ?? '—' }} km</div></div>
                <div class="col-md-3"><strong>Fuel <span class="crm-hindi-translation">(ईंधन)</span>:</strong><div>{{ $inspection->fuel_level ?? '—' }}%</div></div>
                <div class="col-md-3"><strong>Location <span class="crm-hindi-translation">(स्थान)</span>:</strong><div>{{ $inspection->location ?: '—' }}</div></div>
                @if($inspection->phase === 'return' && $travelledDistance !== null)<div class="col-md-3"><strong>Travelled Distance <span class="crm-hindi-translation">(चली दूरी)</span>:</strong><div>{{ number_format($travelledDistance, 1) }} km</div></div>@endif
                <div class="col-md-6"><strong>Exterior / Interior <span class="crm-hindi-translation">(बाहरी / अंदरूनी स्थिति)</span>:</strong><div>{{ $inspection->exterior_condition ?: '—' }} / {{ $inspection->interior_condition ?: '—' }}</div></div>
                <div class="col-md-6"><strong>Damage Notes <span class="crm-hindi-translation">(नुकसान का विवरण)</span>:</strong><div>{{ $inspection->damage_notes ?: '—' }}</div></div>
                <div class="col-12"><strong>Accessories <span class="crm-hindi-translation">(सामान)</span>:</strong><div>{{ $inspection->accessories ? implode(', ', array_map(fn ($key) => $inspectionAccessories[$key] ?? $key, $inspection->accessories)) : '—' }}</div></div>
            </div>
            @if($inspection->photos->isNotEmpty())
                <div class="row g-3">@foreach($inspection->photos as $photo)<div class="col-6 col-md-3"><a href="{{ route('rentals.inspection-photos.show', [$rental, $photo]) }}" target="_blank" rel="noopener"><img src="{{ route('rentals.inspection-photos.show', [$rental, $photo]) }}" alt="{{ $photo->original_name }}" class="crm-full-image crm-full-image--compact"></a></div>@endforeach</div>
            @endif
            @if($inspection->charges->isNotEmpty())
                <div class="mt-3"><div class="small fw-semibold mb-2">Additional Charges <span class="crm-hindi-translation">(अतिरिक्त शुल्क)</span></div><div class="table-responsive"><table class="table table-sm table-bordered align-middle mb-0"><thead class="table-light"><tr><th>Charge <span class="crm-hindi-translation">(शुल्क)</span></th><th>Description <span class="crm-hindi-translation">(विवरण)</span></th><th class="text-end">Amount ({{ $crmCurrencySymbol }})</th></tr></thead><tbody>@foreach($inspection->charges as $charge)<tr><td>{{ ucfirst(str_replace('_', ' ', $charge->charge_type)) }}</td><td>{{ $charge->description ?: '—' }}</td><td class="text-end">{{ $crmCurrencySymbol }}{{ number_format((float) $charge->amount, 2) }}</td></tr>@endforeach</tbody></table></div></div>
            @endif
        </div>
    @endforeach

    <div class="row g-4 mt-1">
        <div class="col-12">
            <div class="crm-card crm-animate-fade-up p-4">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
                    <div><h5 class="fw-bold mb-1">Customer Payments & Ledger <span class="crm-hindi-translation">(ग्राहक भुगतान और लेजर)</span></h5><p class="text-muted mb-0">Record rental payments, deposits and refunds without changing the financial history.</p></div>
                    <div class="text-end"><div class="crm-dashboard-label">Balance Due <span class="crm-hindi-translation">(बाकी राशि)</span></div><strong class="fs-4" data-rental-balance>{{ $crmCurrencySymbol }}{{ number_format((float) $rental->balance_amount, 2) }}</strong></div>
                </div>
                <div class="row g-3 mb-2">
                    <div class="col-6 col-md-3"><div class="crm-dashboard-label">Rental Total</div><strong>{{ $crmCurrencySymbol }}{{ number_format((float) $rental->total_amount, 2) }}</strong></div>
                    <div class="col-6 col-md-3"><div class="crm-dashboard-label">Rental Paid</div><strong>{{ $crmCurrencySymbol }}{{ number_format($rentalPaid, 2) }}</strong></div>
                    <div class="col-6 col-md-3"><div class="crm-dashboard-label">Balance</div><strong>{{ $crmCurrencySymbol }}{{ number_format((float) $rental->balance_amount, 2) }}</strong></div>
                    <div class="col-6 col-md-3"><div class="crm-dashboard-label">Deposit Held</div><strong>{{ $crmCurrencySymbol }}{{ number_format($depositPaid, 2) }}</strong><span class="small text-muted d-block">of {{ $crmCurrencySymbol }}{{ number_format((float) $rental->security_deposit, 2) }}</span></div>
                    <div class="col-12"><span class="crm-status-badge {{ $paymentStatus === 'Paid' ? 'crm-status-active' : ($paymentStatus === 'Partially Paid' ? 'crm-status-pending' : 'crm-status-danger') }}"><span class="crm-status-dot"></span>{{ $paymentStatus }} <span class="crm-hindi-translation">({{ $paymentStatus === 'Paid' ? 'पूरा भुगतान' : ($paymentStatus === 'Partially Paid' ? 'आंशिक भुगतान' : 'भुगतान बाकी') }})</span></span></div>
                </div>
                @can('permission', 'rentals.payments')
                    <div class="border-top pt-4 mt-4">
                        <h6 class="fw-bold mb-3">Add Transaction <span class="crm-hindi-translation">(नया लेन-देन)</span></h6>
                    <form method="POST" action="{{ route('rentals.payments.store', $rental) }}" data-rental-payment-form class="border rounded p-3 mb-4">
                        @csrf
                        <div class="row g-3 align-items-end">
                            <div class="col-12 col-md-2"><label class="form-label crm-form-label" for="payment_transaction_type">Transaction <span class="crm-hindi-translation">(लेन-देन)</span></label><select id="payment_transaction_type" name="transaction_type" class="form-select crm-form-control" required><option value="payment">Payment (भुगतान)</option><option value="refund">Refund (वापसी)</option></select></div>
                            <div class="col-12 col-md-2"><label class="form-label crm-form-label" for="payment_category">Category <span class="crm-hindi-translation">(श्रेणी)</span></label><select id="payment_category" name="category" class="form-select crm-form-control" required><option value="rental">Rental (किराया)</option><option value="security_deposit">Security deposit (जमानत)</option><option value="additional_charge">Extra charge (अतिरिक्त शुल्क)</option></select></div>
                            <div class="col-12 col-md-2"><label class="form-label crm-form-label" for="payment_amount">Amount ({{ $crmCurrencySymbol }}) <span class="crm-hindi-translation">(राशि)</span></label><input id="payment_amount" type="number" name="amount" class="form-control crm-form-control" min="0.01" step="0.01" required></div>
                            <div class="col-12 col-md-2"><label class="form-label crm-form-label" for="payment_method">Method <span class="crm-hindi-translation">(माध्यम)</span></label><select id="payment_method" name="payment_method" class="form-select crm-form-control" required><option value="cash">Cash (नकद)</option><option value="bank_transfer">Bank transfer (बैंक)</option><option value="card">Card (कार्ड)</option><option value="upi">UPI</option><option value="cheque">Cheque (चेक)</option><option value="other">Other (अन्य)</option></select></div>
                            <div class="col-12 col-md-2"><label class="form-label crm-form-label" for="payment_date">Date <span class="crm-hindi-translation">(तारीख़)</span></label><input id="payment_date" type="text" name="payment_date" data-flatpickr data-date-format="Y-m-d H:i" class="form-control crm-form-control" value="{{ now()->format('Y-m-d H:i') }}" required></div>
                            <div class="col-12 col-md-2"><button type="submit" class="btn crm-primary-btn w-100"><i class="bi bi-wallet2 me-1"></i>Record</button></div>
                            <div class="col-12 col-md-6"><label class="form-label crm-form-label" for="payment_reference">Reference <span class="crm-hindi-translation">(संदर्भ)</span></label><input id="payment_reference" type="text" name="reference" class="form-control crm-form-control" maxlength="120"></div>
                            <div class="col-12 col-md-6"><label class="form-label crm-form-label" for="payment_notes">Notes <span class="crm-hindi-translation">(टिप्पणी)</span></label><input id="payment_notes" type="text" name="notes" class="form-control crm-form-control" maxlength="1000"></div>
                        </div>
                        <div class="small text-danger mt-2 d-none" data-payment-error role="alert"></div>
                    </form>
                    </div>
                @endcan
                <div class="border-top pt-4 mt-4">
                    <h6 class="fw-bold mb-3">Transaction History <span class="crm-hindi-translation">(लेन-देन इतिहास)</span></h6>
                @if($rental->payments->isNotEmpty())
                    <div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Number</th><th>Date</th><th>Type</th><th>Category</th><th>Method</th><th>Reference</th><th class="text-end">Amount ({{ $crmCurrencySymbol }})</th><th>Recorded by</th></tr></thead><tbody>
                        @foreach($rental->payments as $payment)
                            <tr><td>{{ $payment->payment_number }}</td><td>{{ $crmFormatDate($payment->payment_date, true, 'M d, Y H:i') }}</td><td><span class="badge text-bg-{{ $payment->transaction_type === 'refund' ? 'warning' : 'success' }}">{{ ucfirst($payment->transaction_type) }}</span></td><td>{{ ucfirst(str_replace('_', ' ', $payment->category)) }}</td><td>{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</td><td>{{ $payment->reference ?: '—' }}</td><td class="text-end">{{ $payment->transaction_type === 'refund' ? '−' : '' }}{{ $crmCurrencySymbol }}{{ number_format((float) $payment->amount, 2) }}</td><td>{{ $payment->user?->name ?? 'System' }}</td></tr>
                        @endforeach
                    </tbody></table></div>
                @else
                    <p class="text-muted mb-0">No customer payment transactions recorded yet <span class="crm-hindi-translation">(अभी कोई ग्राहक भुगतान दर्ज नहीं है)</span>.</p>
                @endif
                </div>
            </div>
        </div>
        <div class="col-12 col-xl-6"><div class="crm-card crm-animate-fade-up p-4"><h5 class="fw-bold mb-3">Price Breakdown ({{ $crmCurrencySymbol }}) <span class="crm-hindi-translation">(कीमत का विवरण)</span></h5><div class="table-responsive"><table class="table align-middle mb-0"><tbody>
            <tr><th>Rate × Units <span class="crm-hindi-translation">(दर × इकाइयाँ)</span></th><td class="text-end">{{ $crmCurrencySymbol }}{{ number_format((float) $rental->rate, 2) }} × {{ $rental->billable_units }} = {{ $crmCurrencySymbol }}{{ number_format((float) $rental->base_amount, 2) }}</td></tr>
            <tr><th>Discount <span class="crm-hindi-translation">(छूट)</span></th><td class="text-end">− {{ $crmCurrencySymbol }}{{ number_format((float) $rental->discount, 2) }}</td></tr>
            <tr><th>Additional Charges <span class="crm-hindi-translation">(अतिरिक्त शुल्क)</span></th><td class="text-end">{{ $crmCurrencySymbol }}{{ number_format((float) $rental->additional_charges, 2) }}</td></tr>
            <tr><th>Tax <span class="crm-hindi-translation">(कर)</span></th><td class="text-end">{{ $crmCurrencySymbol }}{{ number_format((float) $rental->tax_amount, 2) }}</td></tr>
            <tr class="fw-bold"><th>Total <span class="crm-hindi-translation">(कुल)</span></th><td class="text-end">{{ $crmCurrencySymbol }}{{ number_format((float) $rental->total_amount, 2) }}</td></tr>
        </tbody></table></div></div></div>
        <div class="col-12 col-xl-6"><div class="crm-card crm-animate-fade-up p-4"><h5 class="fw-bold mb-3">Terms & Notes <span class="crm-hindi-translation">(शर्तें और टिप्पणियाँ)</span></h5><div class="mb-3"><strong>Terms <span class="crm-hindi-translation">(शर्तें)</span></strong><p>{{ $rental->terms ?: 'No terms added.' }}</p></div><div><strong>Internal Notes <span class="crm-hindi-translation">(आंतरिक टिप्पणियाँ)</span></strong><p class="mb-0">{{ $rental->notes ?: 'No notes added.' }}</p></div></div></div>
    </div>

    <div class="crm-card crm-animate-fade-up p-4 mt-4">
        <h5 class="fw-bold mb-3">Booking Timeline <span class="crm-hindi-translation">(बुकिंग गतिविधियाँ)</span></h5>
        @if($rental->histories->isNotEmpty())
            <div class="timeline">@foreach($rental->histories as $history)<div class="d-flex mb-3"><div class="me-3 text-primary"><i class="bi bi-circle-fill"></i></div><div><div class="fw-semibold">{{ ucfirst(str_replace('_', ' ', $history->event_type)) }}</div><div class="small text-muted">{{ $crmFormatDate($history->created_at, true, 'M d, Y H:i') }} · {{ $history->user?->name ?? 'System' }}</div><div>{{ $history->message }}</div></div></div>@endforeach</div>
        @else
            <p class="text-muted mb-0">No booking history yet <span class="crm-hindi-translation">(अभी बुकिंग का कोई इतिहास नहीं है)</span>.</p>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || @json(csrf_token());

    function cleanupEditParams(url) {
        try {
            const u = new URL(url, window.location.origin);
            ['edit'].forEach(function (p) { u.searchParams.delete(p); });
            return u.toString();
        } catch (_) {
            return url;
        }
    }

    const inspectionForms = document.querySelectorAll('[data-inspection-form]');

    inspectionForms.forEach(function (form) {
        form.addEventListener('submit', async function (event) {
            event.preventDefault();
            const submitButton = form.querySelector('button[type="submit"]');
            const originalLabel = submitButton?.innerHTML;
            if (submitButton) { submitButton.disabled = true; submitButton.innerHTML = '<i class="bi bi-hourglass-split me-1"></i>Saving...'; }
            try {
                const response = await fetch(form.action, { method: 'POST', headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, body: new FormData(form) });
                const data = await response.json();
                if (!response.ok) throw new Error(Object.values(data.errors || {}).flat()[0] || data.message || 'Unable to save inspection.');
                const cleanHref = cleanupEditParams(window.location.href);
                const refreshed = await fetch(cleanHref, { headers: { 'Accept': 'text/html', 'X-Requested-With': 'XMLHttpRequest' } });
                const html = await refreshed.text();
                const parsed = new DOMParser().parseFromString(html, 'text/html');
                const updatedMain = parsed.querySelector('.crm-main');
                const currentMain = document.querySelector('.crm-main');
                if (updatedMain && currentMain) currentMain.replaceWith(updatedMain);
                if (history.replaceState && cleanHref !== window.location.href) {
                    history.replaceState(null, '', cleanHref);
                }
                window.scrollTo({ top: 0, behavior: 'smooth' });
            } catch (error) {
                let notice = form.querySelector('[data-inspection-error]');
                if (!notice) { notice = document.createElement('div'); notice.dataset.inspectionError = 'true'; notice.className = 'alert alert-danger crm-alert mt-3'; form.prepend(notice); }
                notice.textContent = error.message;
            } finally {
                if (submitButton) { submitButton.disabled = false; submitButton.innerHTML = originalLabel; }
            }
        });
    });

    document.addEventListener('click', async function (event) {
        const deleteBtn = event.target.closest('[data-delete-inspection-photo]');
        if (!deleteBtn) return;
        event.preventDefault();
        const url = deleteBtn.dataset.url;
        if (!url) return;
        if (!confirm('Delete this inspection photo? This cannot be undone.')) return;
        const wrapper = deleteBtn.closest('[data-inspection-photo]');
        const originalHTML = deleteBtn.innerHTML;
        deleteBtn.disabled = true;
        deleteBtn.innerHTML = '<i class="bi bi-hourglass-split"></i>';
        try {
            const response = await fetch(url, {
                method: 'DELETE',
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': csrfToken, 'Content-Type': 'application/json' },
                body: JSON.stringify({ _token: csrfToken })
            });
            if (!response.ok) throw new Error('Failed to delete photo.');
            if (wrapper) wrapper.remove();
        } catch (error) {
            alert(error.message);
            deleteBtn.disabled = false;
            deleteBtn.innerHTML = originalHTML;
        }
    });

    const paymentForm = document.querySelector('[data-rental-payment-form]');
    const paymentError = document.querySelector('[data-payment-error]');
    const rentalBalance = document.querySelector('[data-rental-balance]');

    paymentForm?.addEventListener('submit', async function (event) {
        event.preventDefault();
        paymentError?.classList.add('d-none');
        const submitButton = paymentForm.querySelector('button[type="submit"]');
        submitButton.disabled = true;
        try {
            const response = await fetch(paymentForm.action, { method: 'POST', headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, body: new FormData(paymentForm) });
            const data = await response.json();
            if (!response.ok) throw new Error(Object.values(data.errors || {}).flat()[0] || data.message || 'Unable to record payment.');
            window.location.reload();
        } catch (error) {
            if (paymentError) { paymentError.textContent = error.message; paymentError.classList.remove('d-none'); }
        } finally {
            submitButton.disabled = false;
        }
    });

    const rows = document.querySelector('[data-rental-charge-rows]');
    const template = document.querySelector('[data-rental-charge-template]');
    const addButton = document.querySelector('[data-add-rental-charge]');
    const returnTime = document.getElementById('return_happened_at');
    const lateFeePreview = document.querySelector('[data-late-fee-preview]');
    const expectedReturn = new Date(@json($rental->expected_return_at?->toIso8601String()));
    const lateFeePerDay = Number(@json((float) $rental->late_fee_per_day));
    const currency = new Intl.NumberFormat('en-IN', { style: 'currency', currency: @json($crmSettings['currency'] ?: 'INR'), maximumFractionDigits: 2 });

    if (rows && template && addButton) {
        function syncChargeTypes() {
            const selects = Array.from(rows.querySelectorAll('select[name*="[charge_type]"]'));
            const selectedTypes = selects.map(function (select) { return select.value; }).filter(Boolean);
            selects.forEach(function (select) {
                Array.from(select.options).forEach(function (option) {
                    option.disabled = Boolean(option.value) && option.value !== select.value && selectedTypes.includes(option.value);
                });
            });
        }

        function updateAddState() {
            addButton.disabled = rows.querySelectorAll('.rental-charge-row').length >= 10;
            syncChargeTypes();
        }

        addButton.addEventListener('click', function () {
            if (rows.querySelectorAll('.rental-charge-row').length >= 10) return;
            const index = Number(rows.dataset.nextIndex || 1);
            const row = template.content.firstElementChild.cloneNode(true);
            row.querySelectorAll('[name]').forEach(function (field) {
                field.name = field.name.replace('__INDEX__', String(index));
            });
            rows.dataset.nextIndex = String(index + 1);
            rows.append(row);
            updateAddState();
        });

        rows.addEventListener('change', function (event) {
            if (event.target.matches('select[name*="[charge_type]"]')) syncChargeTypes();
        });

        rows.addEventListener('click', function (event) {
            const removeButton = event.target.closest('[data-remove-rental-charge]');
            if (!removeButton) return;
            const allRows = rows.querySelectorAll('.rental-charge-row');
            if (allRows.length === 1) {
                allRows[0].querySelectorAll('input').forEach(function (input) { input.value = ''; });
            } else {
                removeButton.closest('.rental-charge-row')?.remove();
            }
            updateAddState();
        });
        updateAddState();
    }

    function updateLateFeePreview() {
        if (!returnTime || !lateFeePreview) return;
        const actual = returnTime.value ? new Date(returnTime.value.replace(' ', 'T')) : null;
        if (!actual || Number.isNaN(actual.getTime()) || actual <= expectedReturn) {
            lateFeePreview.textContent = currency.format(0);
            return;
        }
        const lateDays = Math.ceil((actual - expectedReturn) / 86400000);
        lateFeePreview.textContent = currency.format(lateDays * lateFeePerDay) + ' (' + lateDays + ' days)';
    }

    returnTime?.addEventListener('input', updateLateFeePreview);
    returnTime?.addEventListener('change', updateLateFeePreview);
    updateLateFeePreview();
});
</script>
@endpush