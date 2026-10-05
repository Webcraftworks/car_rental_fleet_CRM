@extends('layouts.app')

@section('title', 'Car Inspection | Car Rental & Fleet CRM')

@section('content')
@php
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
    $vehicleImages = $vehicle->images ?? collect();
    $editing = (bool) $inspection;
    $phaseLabel = $phase === 'onboarding' ? 'Onboarding' : 'Offboarding';
    $phaseHindi = $phase === 'onboarding' ? 'गाड़ी लेने की जाँच' : 'गाड़ी वापस करने की जाँच';
    $phaseIcon = $phase === 'onboarding' ? 'bi-box-arrow-in-down-right' : 'bi-box-arrow-up-right';
@endphp
<div class="container-fluid">
    <div class="crm-module-header crm-animate-fade-up">
        <div>
            <h4 class="crm-page-title">
                Car Inspection · {{ $phaseLabel }}
                <span class="crm-hindi-translation">({{ $phaseHindi }})</span>
            </h4>
            <p class="crm-page-subtitle">
                {{ $vehicle->name }} · {{ $vehicle->registration_number }}
                @if($vehicle->owner) · Owner: {{ $vehicle->owner->name }} @endif
            </p>
        </div>
        <div class="d-flex gap-2">
            <div class="btn-group" role="group">
                <a href="{{ route('vehicle-inspections.show', [$vehicle, 'onboarding']) }}"
                   class="btn {{ $phase === 'onboarding' ? 'crm-primary-btn' : 'crm-secondary-btn' }}">
                    <i class="bi bi-box-arrow-in-down-right me-1"></i>
                    Onboarding
                </a>
                <a href="{{ route('vehicle-inspections.show', [$vehicle, 'offboarding']) }}"
                   class="btn {{ $phase === 'offboarding' ? 'crm-primary-btn' : 'crm-secondary-btn' }}">
                    <i class="bi bi-box-arrow-up-right me-1"></i>
                    Offboarding
                </a>
            </div>
            <a href="{{ route('vehicle-inspections.index') }}" class="btn crm-secondary-btn">
                <i class="bi bi-arrow-left me-1"></i>
                Back <span class="crm-hindi-translation">(वापस)</span>
            </a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12 col-xl-4">
            <div class="crm-card crm-animate-fade-up p-4 h-100">
                <div class="crm-user-table-profile mb-4">
                    <div class="crm-table-avatar" style="width:56px;height:56px;font-size:20px;">
                        <i class="bi bi-car-front-fill"></i>
                    </div>
                    <div>
                        <div class="crm-table-user-name">
                            <a href="{{ route('vehicles.show', $vehicle) }}">{{ $vehicle->name }}</a>
                        </div>
                        <div class="crm-table-user-id">{{ $vehicle->registration_number }}</div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="crm-dashboard-label">Owner <span class="crm-hindi-translation">(मालिक)</span></div>
                    <div>{{ $vehicle->owner?->name ?? 'No owner assigned' }}</div>
                    @if($vehicle->owner)
                        <div class="small text-muted">{{ $vehicle->owner->phone ?? '' }}</div>
                    @endif
                </div>

                <div class="mb-3">
                    <div class="crm-dashboard-label">Vehicle Status <span class="crm-hindi-translation">(गाड़ी की स्थिति)</span></div>
                    <span class="crm-status-badge {{ in_array($vehicle->status, ['available', 'active']) ? 'crm-status-active' : ($vehicle->status === 'maintenance' || $vehicle->status === 'damaged' ? 'crm-status-danger' : 'crm-status-inactive') }}">
                        <span class="crm-status-dot"></span>
                        {{ ucfirst(str_replace('_', ' ', (string) $vehicle->status)) }}
                    </span>
                </div>

                <div class="mb-3">
                    <div class="crm-dashboard-label">Current Odometer <span class="crm-hindi-translation">(वर्तमान ओडोमीटर)</span></div>
                    <div>{{ $vehicle->odometer ? number_format((float) $vehicle->odometer, 1).' km' : 'Not recorded' }}</div>
                </div>

                <div>
                    <div class="crm-dashboard-label">Fuel Level <span class="crm-hindi-translation">(ईंधन स्तर)</span></div>
                    <div>{{ $vehicle->fuel_level ? $vehicle->fuel_level.'%' : 'Not recorded' }}</div>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-8">
            <div class="crm-card crm-animate-fade-up p-4">
                <h5 class="fw-bold mb-3">Vehicle Photos <span class="crm-hindi-translation">(गाड़ी की तस्वीरें)</span></h5>
                @if($vehicleImages->count() > 1)
                    <div id="viVehicleImages{{ $vehicle->id }}" class="carousel slide crm-rate-card-media" style="height:240px;border-radius:8px;overflow:hidden" data-bs-ride="carousel" data-bs-interval="3500" data-bs-pause="hover">
                        <div class="carousel-indicators">
                            @foreach($vehicleImages as $imgIdx => $img)
                                <button type="button" data-bs-target="#viVehicleImages{{ $vehicle->id }}" data-bs-slide-to="{{ $imgIdx }}" class="{{ $imgIdx === 0 ? 'active' : '' }}" aria-current="{{ $imgIdx === 0 ? 'true' : 'false' }}" aria-label="Vehicle image {{ $imgIdx + 1 }}"></button>
                            @endforeach
                        </div>
                        <div class="carousel-inner h-100">
                            @foreach($vehicleImages as $imgIdx => $img)
                                <div class="carousel-item h-100 {{ $imgIdx === 0 ? 'active' : '' }}">
                                    <a href="{{ asset('storage/'.$img->path) }}" target="_blank" rel="noopener">
                                        <img src="{{ asset('storage/'.$img->path) }}" alt="{{ $vehicle->name }} image {{ $imgIdx + 1 }}" style="width:100%;height:100%;object-fit:cover">
                                    </a>
                                </div>
                            @endforeach
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#viVehicleImages{{ $vehicle->id }}" data-bs-slide="prev" aria-label="Previous"><span class="carousel-control-prev-icon"></span></button>
                        <button class="carousel-control-next" type="button" data-bs-target="#viVehicleImages{{ $vehicle->id }}" data-bs-slide="next" aria-label="Next"><span class="carousel-control-next-icon"></span></button>
                    </div>
                @elseif($vehicleImages->count() === 1)
                    <a href="{{ asset('storage/'.$vehicleImages->first()->path) }}" target="_blank" rel="noopener">
                        <img src="{{ asset('storage/'.$vehicleImages->first()->path) }}" alt="{{ $vehicleImages->first()->original_name }}" class="crm-full-image crm-full-image--compact" style="height:240px">
                    </a>
                @else
                    <div class="crm-rate-card-no-image" style="height:240px;border-radius:8px">
                        <i class="bi bi-car-front-fill"></i>
                        <span>No vehicle photo uploaded.</span>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger crm-alert mt-4" role="alert">
            <strong>Please fix the inspection details:</strong>
            <span class="crm-hindi-translation">(कृपया जाँच की जानकारी ठीक करें:)</span>
            <ul class="mb-0 mt-2">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="crm-card crm-animate-fade-up p-4 mt-4">
        <div class="crm-form-section-header mb-3">
            <div class="crm-form-section-icon"><i class="bi {{ $phaseIcon }}"></i></div>
            <div>
                <h5>
                    {{ $editing ? 'Edit '.ucfirst($phase).' Inspection' : 'Vehicle '.ucfirst($phase).' Checklist' }}
                    <span class="crm-hindi-translation">({{ $phaseHindi }} जाँच सूची)</span>
                </h5>
                <p>
                    {{ $editing ? 'Update the saved inspection details.' : ($phase === 'onboarding' ? 'Record the vehicle condition and accessories when receiving from owner (मालिक से गाड़ी लेते समय स्थिति और सामान दर्ज करें)' : 'Record the vehicle condition when returning to owner (मालिक को गाड़ी वापस करते समय स्थिति दर्ज करें)') }}.
                </p>
            </div>
        </div>

        <form method="POST" enctype="multipart/form-data" action="{{ route('vehicle-inspections.store', [$vehicle, $phase]) }}" data-vi-form>
            @csrf
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label crm-form-label" for="vi_happened_at">
                        Inspection Date & Time
                        <span class="crm-hindi-translation">(जाँच की तारीख़ और समय)</span>
                    </label>
                    <input id="vi_happened_at" type="text" name="happened_at" data-flatpickr data-enable-time="true" data-date-format="Y-m-d H:i" class="form-control crm-form-control"
                           value="{{ old('happened_at', $inspection?->happened_at?->format('Y-m-d H:i') ?? now()->format('Y-m-d H:i')) }}"
                           autocomplete="off" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label crm-form-label" for="vi_agreement">
                        Linked Agreement
                        <span class="crm-hindi-translation">(जुड़ा समझौता)</span>
                    </label>
                    <select id="vi_agreement" name="agreement_id" class="form-select crm-form-control">
                        <option value="">No agreement</option>
                        @foreach($agreements as $agr)
                            <option value="{{ $agr->id }}" @selected(old('agreement_id', $inspection?->agreement_id) == $agr->id)>
                                {{ $agr->agreement_series ?: 'Agreement #'.$agr->id }}
                                @if($agr->owner) · {{ $agr->owner->name }} @endif
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label crm-form-label" for="vi_location">
                        Inspection Location
                        <span class="crm-hindi-translation">(जाँच स्थान)</span>
                    </label>
                    <input id="vi_location" type="text" name="location" class="form-control crm-form-control"
                           value="{{ old('location', $inspection?->location) }}"
                           maxlength="255">
                </div>

                <div class="col-md-4">
                    <label class="form-label crm-form-label" for="vi_odometer">
                        Odometer (km)
                        <span class="crm-hindi-translation">(ओडोमीटर)</span>
                    </label>
                    <input id="vi_odometer" type="number" name="odometer" class="form-control crm-form-control" min="0" step="0.1" inputmode="decimal"
                           value="{{ old('odometer', $inspection?->odometer) }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label crm-form-label" for="vi_fuel">
                        Fuel Level (%)
                        <span class="crm-hindi-translation">(ईंधन स्तर)</span>
                    </label>
                    <input id="vi_fuel" type="number" name="fuel_level" class="form-control crm-form-control" min="0" max="100"
                           value="{{ old('fuel_level', $inspection?->fuel_level) }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label crm-form-label" for="vi_engine">
                        Engine Condition
                        <span class="crm-hindi-translation">(इंजन की स्थिति)</span>
                    </label>
                    <select id="vi_engine" name="engine_condition" class="form-select crm-form-control">
                        <option value="good" @selected(old('engine_condition', $inspection?->engine_condition ?? 'good') === 'good')>Good (अच्छा)</option>
                        <option value="fair" @selected(old('engine_condition', $inspection?->engine_condition) === 'fair')>Fair (ठीक)</option>
                        <option value="poor" @selected(old('engine_condition', $inspection?->engine_condition) === 'poor')>Needs attention (ध्यान दें)</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label crm-form-label" for="vi_exterior">
                        Exterior Condition
                        <span class="crm-hindi-translation">(बाहरी स्थिति)</span>
                    </label>
                    <select id="vi_exterior" name="exterior_condition" class="form-select crm-form-control">
                        <option value="good" @selected(old('exterior_condition', $inspection?->exterior_condition ?? 'good') === 'good')>Good (अच्छी)</option>
                        <option value="fair" @selected(old('exterior_condition', $inspection?->exterior_condition) === 'fair')>Fair (ठीक)</option>
                        <option value="poor" @selected(old('exterior_condition', $inspection?->exterior_condition) === 'poor')>Needs attention (ध्यान दें)</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label crm-form-label" for="vi_interior">
                        Interior Condition
                        <span class="crm-hindi-translation">(अंदरूनी स्थिति)</span>
                    </label>
                    <select id="vi_interior" name="interior_condition" class="form-select crm-form-control">
                        <option value="good" @selected(old('interior_condition', $inspection?->interior_condition ?? 'good') === 'good')>Good (अच्छी)</option>
                        <option value="fair" @selected(old('interior_condition', $inspection?->interior_condition) === 'fair')>Fair (ठीक)</option>
                        <option value="poor" @selected(old('interior_condition', $inspection?->interior_condition) === 'poor')>Needs attention (ध्यान दें)</option>
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label crm-form-label" for="vi_damage">
                        Existing Scratches / Damage / Notes
                        <span class="crm-hindi-translation">(मौजूदा खरोंच / नुकसान / टिप्पणी)</span>
                    </label>
                    <textarea id="vi_damage" name="damage_notes" class="form-control crm-form-control" rows="3" maxlength="4000">{{ old('damage_notes', $inspection?->damage_notes) }}</textarea>
                </div>

                <div class="col-12">
                    <div class="form-label crm-form-label">
                        Accessories
                        <span class="crm-hindi-translation">(सामान)</span>
                    </div>
                    <div class="d-flex flex-wrap gap-3">
                        @foreach($inspectionAccessories as $key => $label)
                            <label class="form-check">
                                <input class="form-check-input" type="checkbox" name="accessories[]" value="{{ $key }}"
                                       @checked(is_array(old('accessories', $inspection?->accessories)) && in_array($key, (array) old('accessories', $inspection?->accessories)))>
                                <span class="form-check-label">
                                    {{ $label }}
                                    <span class="crm-hindi-translation">({{ $inspectionAccessoriesHindi[$key] }})</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="col-12">
                    <label class="form-label crm-form-label">
                        Inspection Photos
                        <span class="crm-hindi-translation">(जाँच की तस्वीरें)</span>
                    </label>
                    @if($editing && $inspection && $inspection->photos->isNotEmpty())
                        <div class="mb-3">
                            <div class="small text-muted mb-2">Saved photos (click 🗑 to remove)</div>
                            <div class="row g-3" data-existing-vi-photos>
                                @foreach($inspection->photos as $photo)
                                    <div class="col-6 col-md-3 position-relative" data-vi-photo data-photo-id="{{ $photo->id }}">
                                        <a href="{{ route('vehicle-inspections.photos.show', [$vehicle, $photo]) }}" target="_blank" rel="noopener">
                                            <img src="{{ route('vehicle-inspections.photos.show', [$vehicle, $photo]) }}" alt="{{ $photo->original_name }}" class="crm-full-image crm-full-image--compact">
                                        </a>
                                        <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 mt-1 me-1"
                                                data-delete-vi-photo
                                                data-url="{{ route('vehicle-inspections.photos.destroy', [$vehicle, $photo]) }}"
                                                aria-label="Delete photo">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    <div class="agreement-document-picker" data-image-picker tabindex="0" role="button" aria-describedby="viPhotosHelp">
                        <input type="file" name="photos[]" class="visually-hidden" data-image-input accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" multiple>
                        <div class="agreement-document-picker-icon"><i class="bi bi-camera"></i></div>
                        <div class="agreement-document-picker-copy">
                            <strong data-image-name>Drop photos here or browse <span class="crm-hindi-translation">(तस्वीरें यहाँ छोड़ें या चुनें)</span></strong>
                            <small id="viPhotosHelp">Up to 10 photos; 1 MB each <span class="crm-hindi-translation">(अधिकतम 10 तस्वीरें; हर एक 1 MB तक)</span></small>
                        </div>
                        <button type="button" class="btn crm-secondary-btn btn-sm" data-image-browse>
                            <i class="bi bi-folder2-open me-1"></i>Browse <span class="crm-hindi-translation">(चुनें)</span>
                        </button>
                    </div>
                    @if($errors->has('photos.*'))
                        <small class="invalid-feedback d-block mt-2">{{ $errors->first('photos.*') }}</small>
                    @endif
                    <small class="small text-danger mt-2 d-none" data-image-error role="alert"></small>
                    <div class="agreement-document-preview agreement-document-preview-grid mt-3 d-none" data-image-preview aria-live="polite"></div>
                </div>

                <div class="col-md-6">
                    <label class="form-check">
                        <input class="form-check-input" type="checkbox" name="owner_acknowledged" value="1"
                               @checked((bool) old('owner_acknowledged', $inspection?->owner_acknowledged))>
                        <span class="form-check-label">
                            Owner acknowledged vehicle condition
                            <span class="crm-hindi-translation">(मालिक ने गाड़ी की स्थिति की पुष्टि की)</span>
                        </span>
                    </label>
                </div>

                <div class="col-md-6">
                    <label class="form-label crm-form-label" for="vi_signature">
                        Acknowledgement Name
                        <span class="crm-hindi-translation">(पुष्टि करने वाले का नाम)</span>
                    </label>
                    <input id="vi_signature" type="text" name="owner_signature_name" class="form-control crm-form-control" maxlength="255"
                           value="{{ old('owner_signature_name', $inspection?->owner_signature_name) }}">
                </div>
            </div>

            <div class="crm-form-actions mt-4">
                <button type="submit" class="btn crm-primary-btn">
                    <i class="bi bi-check2-circle me-1"></i>
                    {{ $editing ? 'Update '.ucfirst($phase).' Inspection' : 'Save '.ucfirst($phase).' Inspection' }}
                    <span class="crm-hindi-translation">(जाँच सहेजें)</span>
                </button>
            </div>
        </form>
    </div>

    @if($editing && $inspection)
        <div class="crm-card crm-animate-fade-up p-4 mt-4">
            <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                <h5 class="fw-bold mb-0">
                    Saved {{ ucfirst($phase) }} Inspection
                    <span class="crm-hindi-translation">(सहेजी हुई जाँच)</span>
                </h5>
                <span class="text-muted small">
                    Recorded: {{ $crmFormatDate($inspection->created_at, true, 'M d, Y H:i') }}
                </span>
            </div>
            <div class="row g-3 mb-3">
                <div class="col-md-3">
                    <strong>Date & Time:</strong>
                    <div>{{ $crmFormatDate($inspection->happened_at, true, 'M d, Y H:i') }}</div>
                </div>
                <div class="col-md-3">
                    <strong>Odometer:</strong>
                    <div>{{ $inspection->odometer ? number_format((float) $inspection->odometer, 1).' km' : '—' }}</div>
                </div>
                <div class="col-md-3">
                    <strong>Fuel:</strong>
                    <div>{{ $inspection->fuel_level ? $inspection->fuel_level.'%' : '—' }}</div>
                </div>
                <div class="col-md-3">
                    <strong>Location:</strong>
                    <div>{{ $inspection->location ?: '—' }}</div>
                </div>
                <div class="col-md-4">
                    <strong>Exterior / Interior / Engine:</strong>
                    <div>{{ $inspection->exterior_condition ?: '—' }} / {{ $inspection->interior_condition ?: '—' }} / {{ $inspection->engine_condition ?: '—' }}</div>
                </div>
                <div class="col-md-8">
                    <strong>Damage Notes:</strong>
                    <div>{{ $inspection->damage_notes ?: '—' }}</div>
                </div>
                <div class="col-12">
                    <strong>Accessories:</strong>
                    <div>
                        {{ $inspection->accessories ? implode(', ', array_map(fn ($k) => $inspectionAccessories[$k] ?? $k, $inspection->accessories)) : '—' }}
                    </div>
                </div>
                <div class="col-md-6">
                    <strong>Owner Acknowledgement:</strong>
                    <div>{{ $inspection->owner_acknowledged ? '✓ Yes · '.$inspection->owner_signature_name : '—' }}</div>
                </div>
                <div class="col-md-6">
                    <strong>Agreement:</strong>
                    <div>
                        @if($inspection->agreement)
                            <a href="{{ route('agreements.show', $inspection->agreement) }}">{{ $inspection->agreement->agreement_series }}</a>
                        @else
                            —
                        @endif
                    </div>
                </div>
            </div>

            @if($inspection->photos->isNotEmpty())
                <div class="row g-3">
                    @foreach($inspection->photos as $photo)
                        <div class="col-6 col-md-3">
                            <a href="{{ route('vehicle-inspections.photos.show', [$vehicle, $photo]) }}" target="_blank" rel="noopener">
                                <img src="{{ route('vehicle-inspections.photos.show', [$vehicle, $photo]) }}" alt="{{ $photo->original_name }}" class="crm-full-image crm-full-image--compact">
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || @json(csrf_token());
    const viForm = document.querySelector('[data-vi-form]');

    viForm?.addEventListener('submit', async function (event) {
        event.preventDefault();
        const submitButton = viForm.querySelector('button[type="submit"]');
        const originalLabel = submitButton?.innerHTML;
        if (submitButton) { submitButton.disabled = true; submitButton.innerHTML = '<i class="bi bi-hourglass-split me-1"></i>Saving...'; }
        try {
            const response = await fetch(viForm.action, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: new FormData(viForm)
            });
            const data = await response.json();
            if (!response.ok) throw new Error(Object.values(data.errors || {}).flat()[0] || data.message || 'Unable to save inspection.');

            const refreshed = await fetch(window.location.href, {
                headers: { 'Accept': 'text/html', 'X-Requested-With': 'XMLHttpRequest' }
            });
            const html = await refreshed.text();
            const parsed = new DOMParser().parseFromString(html, 'text/html');
            const updatedMain = parsed.querySelector('.crm-main');
            const currentMain = document.querySelector('.crm-main');
            if (updatedMain && currentMain) currentMain.replaceWith(updatedMain);
            window.scrollTo({ top: 0, behavior: 'smooth' });
        } catch (error) {
            let notice = viForm.querySelector('[data-vi-error]');
            if (!notice) {
                notice = document.createElement('div');
                notice.dataset.viError = 'true';
                notice.className = 'alert alert-danger crm-alert mt-3';
                viForm.prepend(notice);
            }
            notice.textContent = error.message;
        } finally {
            if (submitButton) { submitButton.disabled = false; submitButton.innerHTML = originalLabel; }
        }
    });

    document.addEventListener('click', async function (event) {
        const deleteBtn = event.target.closest('[data-delete-vi-photo]');
        if (!deleteBtn) return;
        event.preventDefault();
        const url = deleteBtn.dataset.url;
        if (!url) return;
        if (!confirm('Delete this inspection photo? This cannot be undone.')) return;
        const wrapper = deleteBtn.closest('[data-vi-photo]');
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
});
</script>
@endpush
