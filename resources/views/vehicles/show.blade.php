@extends('layouts.app')

@section('title', 'Vehicle Details | Car Rental & Fleet CRM')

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
    $maintenanceEditing = $vehicle->maintenances->firstWhere('id', (int) request('maintenance_edit'));
@endphp
<div class="container-fluid">
    <div class="crm-module-header crm-animate-fade-up">
        <div>
            <h4 class="crm-page-title">Vehicle Details <span class="crm-hindi-translation">(गाड़ी की जानकारी)</span></h4>
            <p class="crm-page-subtitle">{{ $vehicle->registration_number }}</p>
        </div>
        <div class="d-flex gap-2">
            @can('permission', 'vehicles.edit')
                <a href="{{ route('vehicles.edit', $vehicle) }}" class="btn crm-secondary-btn"><i class="bi bi-pencil me-1"></i>Edit <span class="crm-hindi-translation">(बदलें)</span></a>
            @endcan
            <a href="{{ route('vehicles.index') }}" class="btn crm-primary-btn"><i class="bi bi-arrow-left me-1"></i>Back to Vehicles <span class="crm-hindi-translation">(गाड़ियों पर वापस)</span></a>
        </div>
    </div>

    <div class="crm-card crm-animate-fade-up p-4 mb-4">
        <h5 class="fw-bold mb-3">Vehicle Photos <span class="crm-hindi-translation">(गाड़ी की तस्वीरें)</span></h5>
        @if($vehicle->images->isNotEmpty())
            <div class="row g-3" data-vehicle-image-gallery>
                @foreach($vehicle->images as $image)
                    <div class="col-6 col-md-4 col-xl-3">
                        <a href="{{ asset('storage/'.$image->path) }}" target="_blank" rel="noopener" aria-label="Open {{ $image->original_name }}">
                            <img src="{{ asset('storage/'.$image->path) }}" alt="{{ $image->original_name }}" class="crm-full-image">
                        </a>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-muted mb-0">No vehicle photos have been uploaded yet.</p>
        @endif
    </div>

    <div class="crm-card crm-animate-fade-up p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3"><div><h5 class="fw-bold mb-1">Maintenance & Vehicle Expenses <span class="crm-hindi-translation">(रखरखाव और वाहन खर्च)</span></h5><p class="text-muted mb-0">Track service, downtime, next due dates and maintenance costs.</p></div><span class="crm-status-badge {{ $vehicle->status === 'maintenance' ? 'crm-status-pending' : 'crm-status-active' }}"><span class="crm-status-dot"></span>{{ $vehicle->status === 'maintenance' ? 'Maintenance blocked' : 'Rental status active' }}</span></div>
        @can('permission', 'vehicles.maintenance')
            <form method="POST" enctype="multipart/form-data" action="{{ $maintenanceEditing ? route('vehicles.maintenance.update', [$vehicle, $maintenanceEditing]) : route('vehicles.maintenance.store', $vehicle) }}" class="border rounded p-3 mb-4">
                @csrf
                @if($maintenanceEditing) @method('PUT') @endif
                <h6 class="fw-bold mb-3">{{ $maintenanceEditing ? 'Edit Maintenance Record' : 'Add Maintenance Record' }} <span class="crm-hindi-translation">({{ $maintenanceEditing ? 'रखरखाव रिकॉर्ड बदलें' : 'रखरखाव रिकॉर्ड जोड़ें' }})</span></h6>
                <div class="row g-3 align-items-end">
                    <div class="col-12 col-md-4"><label class="form-label crm-form-label" for="service_type">Service Type <span class="crm-hindi-translation">(सेवा प्रकार)</span></label><input id="service_type" type="text" name="service_type" class="form-control crm-form-control" value="{{ old('service_type', $maintenanceEditing?->service_type) }}" placeholder="Service / repair" required></div>
                    <div class="col-12 col-md-4"><label class="form-label crm-form-label" for="service_date">Service Date <span class="crm-hindi-translation">(सेवा तारीख़)</span></label><input id="service_date" type="date" name="service_date" class="form-control crm-form-control" value="{{ old('service_date', $maintenanceEditing?->service_date?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" required></div>
                    <div class="col-12 col-md-4"><label class="form-label crm-form-label" for="next_due_date">Next Due Date <span class="crm-hindi-translation">(अगली तारीख़)</span></label><input id="next_due_date" type="date" name="next_due_date" class="form-control crm-form-control" value="{{ old('next_due_date', $maintenanceEditing?->next_due_date?->format('Y-m-d')) }}"></div>
                    <div class="col-12 col-md-3"><label class="form-label crm-form-label" for="maintenance_vendor">Garage / Vendor <span class="crm-hindi-translation">(गैरेज)</span></label><input id="maintenance_vendor" type="text" name="vendor" class="form-control crm-form-control" value="{{ old('vendor', $maintenanceEditing?->vendor) }}"></div>
                    <div class="col-12 col-md-3"><label class="form-label crm-form-label" for="maintenance_cost">Cost ({{ $crmCurrencySymbol }}) <span class="crm-hindi-translation">(खर्च)</span></label><input id="maintenance_cost" type="number" name="cost" class="form-control crm-form-control" min="0" step="0.01" value="{{ old('cost', $maintenanceEditing?->cost ?? 0) }}" required></div>
                    <div class="col-12 col-md-3"><label class="form-label crm-form-label" for="downtime_days">Downtime Days <span class="crm-hindi-translation">(बंद दिन)</span></label><input id="downtime_days" type="number" name="downtime_days" class="form-control crm-form-control" min="0" value="{{ old('downtime_days', $maintenanceEditing?->downtime_days ?? 0) }}" required></div>
                    <div class="col-12 col-md-3"><label class="form-label crm-form-label" for="maintenance_status">Status <span class="crm-hindi-translation">(स्थिति)</span></label><select id="maintenance_status" name="status" class="form-select crm-form-control" required>@foreach(['scheduled' => 'Scheduled', 'ongoing' => 'Ongoing', 'completed' => 'Completed', 'overdue' => 'Overdue'] as $status => $label)<option value="{{ $status }}" @selected(old('status', $maintenanceEditing?->status ?? 'scheduled') === $status)>{{ $label }}</option>@endforeach</select></div>
                    <div class="col-12"><label class="form-label crm-form-label" for="maintenance_description">Description <span class="crm-hindi-translation">(विवरण)</span></label><textarea id="maintenance_description" name="description" class="form-control crm-form-control" rows="2">{{ old('description', $maintenanceEditing?->description) }}</textarea></div>
                    <div class="col-12 col-md-8"><label class="form-label crm-form-label" for="maintenance_document">Invoice / Document <span class="crm-hindi-translation">(बिल / दस्तावेज़)</span></label><input id="maintenance_document" type="file" name="document" class="form-control crm-form-control" accept=".pdf,.jpg,.jpeg,.png,.webp"><small class="form-text d-block">Images up to 1 MB; other files up to 5 MB.</small><small class="invalid-feedback d-block">@error('document') {{ $message }} @enderror</small></div>
                    <div class="col-12 col-md-4"><button type="submit" class="btn crm-primary-btn w-100"><i class="bi bi-check-lg me-1"></i>{{ $maintenanceEditing ? 'Update Record' : 'Save Record' }}</button></div>
                </div>
            </form>
        @endcan
        <div data-maintenance-table>
        @if($vehicle->maintenances->isNotEmpty())
            <div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Service</th><th>Date / Next Due</th><th>Vendor</th><th>Cost</th><th>Downtime</th><th>Status</th><th></th></tr></thead><tbody>
                @foreach($vehicle->maintenances as $maintenance)
                    <tr><td><strong>{{ $maintenance->service_type }}</strong><div class="small text-muted">{{ $maintenance->description ?: 'No description' }}</div>@if($maintenance->document_path)<div class="small mt-1"><i class="bi bi-paperclip me-1"></i>{{ $maintenance->document_name }}</div>@endif</td><td>{{ $crmFormatDate($maintenance->service_date, false, 'M d, Y') }}<div class="small text-muted">Due: {{ $crmFormatDate($maintenance->next_due_date, false, 'M d, Y') ?? 'Not set' }}</div></td><td>{{ $maintenance->vendor ?: '—' }}</td><td>{{ $crmCurrencySymbol }}{{ number_format((float) $maintenance->cost, 2) }}</td><td>{{ $maintenance->downtime_days }} day(s)</td><td>{{ ucfirst($maintenance->status) }}</td><td class="text-end text-nowrap">@if($maintenance->document_path)<a href="{{ route('vehicles.maintenance.document', [$vehicle, $maintenance]) }}" class="btn crm-secondary-btn btn-sm" target="_blank" title="Open document"><i class="bi bi-file-earmark-text"></i></a>@endif @can('permission', 'vehicles.maintenance')<a href="{{ route('vehicles.show', [$vehicle, 'maintenance_edit' => $maintenance->id]) }}" class="btn crm-secondary-btn btn-sm" title="Edit maintenance"><i class="bi bi-pencil"></i></a><form method="POST" action="{{ route('vehicles.maintenance.destroy', [$vehicle, $maintenance]) }}" class="d-inline" onsubmit="return confirm('Remove this maintenance record?')">@csrf @method('DELETE')<button type="submit" class="btn btn-outline-danger btn-sm" title="Delete maintenance"><i class="bi bi-trash"></i></button></form>@endcan</td></tr>
                @endforeach
            </tbody></table></div>
        @else
            <p class="text-muted mb-0">No maintenance records yet.</p>
        @endif
        </div>
    </div>

    <div class="crm-card crm-animate-fade-up p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <h5 class="fw-bold mb-0">Vehicle Documents <span class="crm-hindi-translation">(गाड़ी के दस्तावेज़)</span></h5>
            @can('permission', 'vehicles.edit')
                <a href="{{ route('vehicles.edit', $vehicle) }}" class="btn crm-secondary-btn btn-sm"><i class="bi bi-plus-lg me-1"></i>Add document</a>
            @endcan
        </div>
        @if($vehicle->documents->isNotEmpty())
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Type</th><th>Preview</th><th>Document</th><th>Expiry</th><th></th></tr></thead>
                    <tbody>
                        @foreach($vehicle->documents as $document)
                            <tr>
                                <td>{{ $vehicleDocumentTypes[$document->document_type] ?? ucfirst(str_replace('_', ' ', $document->document_type)) }}</td>
                                <td>
                                    @if(str_starts_with((string) $document->mime_type, 'image/'))
                                        <a href="{{ route('vehicles.documents.show', [$vehicle, $document]) }}" target="_blank" rel="noopener" aria-label="View {{ $document->original_name }}">
                                            <img src="{{ route('vehicles.documents.show', [$vehicle, $document]) }}" alt="{{ $document->original_name }}" class="vehicle-document-thumbnail">
                                        </a>
                                    @else
                                        <i class="bi bi-file-earmark-pdf fs-4 text-muted" aria-label="Document file"></i>
                                    @endif
                                </td>
                                <td>{{ $document->original_name }}</td>
                                <td>
                                    @if(!$document->expiry_date)
                                        No expiry date
                                    @elseif($document->expiry_date->lt(now()->startOfDay()))
                                        <span class="crm-status-badge crm-status-danger"><span class="crm-status-dot"></span>Expired · {{ $crmFormatDate($document->expiry_date, false, 'M d, Y') }}</span>
                                    @else
                                        {{ $crmFormatDate($document->expiry_date, false, 'M d, Y') }}
                                    @endif
                                </td>
                                <td class="text-end"><a href="{{ route('vehicles.documents.show', [$vehicle, $document]) }}" class="btn crm-secondary-btn btn-sm" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right me-1"></i>Open</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-muted mb-0">No vehicle documents have been uploaded yet.</p>
        @endif
    </div>

    <div class="row g-4">
        <div class="col-12 col-xl-4">
            <div class="crm-card crm-animate-fade-up p-4">
                <div class="crm-user-table-profile mb-3">
                    <div class="crm-table-avatar" style="width: 56px; height: 56px; font-size: 20px;"><i class="bi bi-car-front"></i></div>
                    <div>
                        <div class="crm-table-user-name">{{ $vehicle->name }}</div>
                        <div class="crm-table-user-id">{{ $vehicle->registration_number }}</div>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="crm-dashboard-label">Availability <span class="crm-hindi-translation">(उपलब्धता)</span></div>
                    <span class="crm-status-badge crm-status-{{ in_array($vehicle->status, ['available', 'rented'], true) ? 'active' : (in_array($vehicle->status, ['reserved', 'maintenance'], true) ? 'pending' : ($vehicle->status === 'damaged' ? 'danger' : 'inactive')) }}">
                        <span class="crm-status-dot"></span>{{ ucfirst(str_replace('_', ' ', $vehicle->status)) }}
                    </span>
                </div>
                <div class="mb-3"><div class="crm-dashboard-label">Monthly Owner Rent ({{ $crmCurrencySymbol }}) <span class="crm-hindi-translation">(मालिक को मासिक भुगतान)</span></div><div class="crm-dashboard-value">{{ $crmCurrencySymbol }}{{ number_format((float) $vehicle->monthly_owner_rent, 2) }}</div></div>
                <div><div class="crm-dashboard-label">Agreements <span class="crm-hindi-translation">(समझौते)</span></div><div class="crm-dashboard-value">{{ $vehicle->agreements_count }}</div></div>
            </div>
        </div>

        <div class="col-12 col-xl-8">
            <div class="crm-card crm-animate-fade-up p-4">
                <h5 class="fw-bold mb-3">Vehicle Information <span class="crm-hindi-translation">(गाड़ी की जानकारी)</span></h5>
                <div class="row g-3">
                    <div class="col-md-6"><strong>Make / Model <span class="crm-hindi-translation">(निर्माता / मॉडल)</span>:</strong> {{ $vehicle->make }} {{ $vehicle->model }}</div>
                    <div class="col-md-6"><strong>Variant <span class="crm-hindi-translation">(वेरिएंट)</span>:</strong> {{ $vehicle->variant ?: 'Not set' }}</div>
                    <div class="col-md-6"><strong>Year <span class="crm-hindi-translation">(निर्माण वर्ष)</span>:</strong> {{ $vehicle->year ?: 'Not set' }}</div>
                    <div class="col-md-6"><strong>Category <span class="crm-hindi-translation">(श्रेणी)</span>:</strong> {{ $vehicle->category ?: 'Not set' }}</div>
                    <div class="col-md-6"><strong>Color <span class="crm-hindi-translation">(रंग)</span>:</strong> {{ $vehicle->color ?: 'Not set' }}</div>
                    <div class="col-md-6"><strong>Fuel <span class="crm-hindi-translation">(ईंधन)</span>:</strong> {{ $vehicle->fuel_type ?: 'Not set' }}</div>
                    <div class="col-md-6"><strong>Seating <span class="crm-hindi-translation">(सीटें)</span>:</strong> {{ $vehicle->seating_capacity ?: 'Not set' }}</div>
                    <div class="col-md-6"><strong>Added to Business <span class="crm-hindi-translation">(व्यवसाय में जुड़ने की तारीख)</span>:</strong> {{ $crmFormatDate($vehicle->attached_at, false, 'M d, Y') ?? 'Not set' }}</div>
                    <div class="col-md-6"><strong>Distance Driven <span class="crm-hindi-translation">(अब तक चली दूरी)</span>:</strong> {{ $vehicle->odometer !== null ? number_format((float) $vehicle->odometer, 1) : 'Not set' }}</div>
                    <div class="col-md-6"><strong>Fuel Level <span class="crm-hindi-translation">(टंकी में ईंधन)</span>:</strong> {{ $vehicle->fuel_level !== null ? $vehicle->fuel_level . '%' : 'Not set' }}</div>
                    <div class="col-md-6"><strong>Current Location <span class="crm-hindi-translation">(गाड़ी अभी कहाँ है)</span>:</strong> {{ $vehicle->location ?: 'Not set' }}</div>
                </div>
            </div>

            <div class="crm-card crm-animate-fade-up p-4 mt-4">
                <h5 class="fw-bold mb-3">Owner <span class="crm-hindi-translation">(मालिक)</span></h5>
                @if($vehicle->owner)
                    <div class="row g-3">
                        <div class="col-md-6"><strong>Name <span class="crm-hindi-translation">(नाम)</span>:</strong> {{ $vehicle->owner->name }}</div>
                        <div class="col-md-6"><strong>Email <span class="crm-hindi-translation">(ईमेल)</span>:</strong> {{ $vehicle->owner->email }}</div>
                        <div class="col-md-6"><strong>Phone <span class="crm-hindi-translation">(फोन)</span>:</strong> {{ $vehicle->owner->phone ?: 'Not set' }}</div>
                    </div>
                @else
                    <p class="text-muted mb-0">The original owner record is no longer available.</p>
                @endif
            </div>

            <div class="crm-card crm-animate-fade-up p-4 mt-4">
                <h5 class="fw-bold mb-3">Rental History <span class="crm-hindi-translation">(किराये का इतिहास)</span></h5>
                @if($vehicle->rentals->isNotEmpty())
                    <div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Booking <span class="crm-hindi-translation">(बुकिंग)</span></th><th>Customer <span class="crm-hindi-translation">(ग्राहक)</span></th><th>Period <span class="crm-hindi-translation">(अवधि)</span></th><th>Status <span class="crm-hindi-translation">(स्थिति)</span></th></tr></thead><tbody>
                        @foreach($vehicle->rentals as $rental)
                            <tr><td><a href="{{ route('rentals.show', $rental) }}">{{ $rental->rental_number }}</a></td><td>{{ $rental->customer?->name ?? 'Customer unavailable' }}</td><td>{{ $crmFormatDate($rental->starts_at, false, 'd M Y') }} – {{ $crmFormatDate($rental->expected_return_at, false, 'd M Y') }}</td><td>{{ ucfirst(str_replace('_', ' ', $rental->status)) }}</td></tr>
                        @endforeach
                    </tbody></table></div>
                @else
                    <p class="text-muted mb-0">No rentals for this vehicle yet <span class="crm-hindi-translation">(इस गाड़ी की अभी कोई बुकिंग नहीं है)</span>.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const maintenanceForms = document.querySelectorAll('form[action*="/maintenance"]');
    const table = document.querySelector('[data-maintenance-table]');
    if (!maintenanceForms.length || !table) return;

    function bindMaintenanceForm(form) {
        form.addEventListener('submit', async function (event) {
            event.preventDefault();
            if (form.matches('[data-maintenance-delete-form]') && !window.confirm('Remove this maintenance record?')) return;
            const button = form.querySelector('button[type="submit"]');
            if (button) button.disabled = true;
            try {
                const response = await fetch(form.action, { method: 'POST', headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, body: new FormData(form) });
                const data = await response.json();
                if (!response.ok) throw new Error(Object.values(data.errors || {}).flat()[0] || data.message || 'Unable to update maintenance.');
                table.innerHTML = data.html;
                table.querySelectorAll('form[action*="/maintenance"]').forEach(bindMaintenanceForm);
                const notice = document.createElement('div');
                notice.className = 'alert alert-success crm-alert mt-3';
                notice.textContent = data.message;
                table.parentElement.insertBefore(notice, table);
                window.setTimeout(function () { notice.remove(); }, 3500);
            } catch (error) {
                const notice = document.createElement('div');
                notice.className = 'alert alert-danger crm-alert mt-3';
                notice.textContent = error.message;
                table.parentElement.insertBefore(notice, table);
            } finally { if (button) button.disabled = false; }
        });
    }

    maintenanceForms.forEach(bindMaintenanceForm);
});
</script>
@endpush