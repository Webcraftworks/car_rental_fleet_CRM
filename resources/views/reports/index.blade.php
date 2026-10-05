@extends('layouts.app')

@section('title', 'Reports & Exports | Car Rental & Fleet CRM')

@section('content')
<div class="container-fluid">
    <div class="crm-module-header crm-animate-fade-up">
        <div>
            <h4 class="crm-page-title">Reports & Exports <span class="crm-hindi-translation">(रिपोर्ट और निर्यात)</span></h4>
            <p class="crm-page-subtitle">Filter customers, owners, vehicles, and bookings, then download the matching records.</p>
        </div>
    </div>

    <div class="crm-card crm-animate-fade-up p-4 mb-4">
        <form method="GET" action="{{ route('reports.index') }}" class="row g-3 align-items-end" id="reportFilterForm">
            <div class="col-12 col-md-4 col-xl-3">
                <label class="form-label crm-form-label" for="report_type">Report</label>
                <select id="report_type" name="type" class="form-select crm-form-control">
                    <option value="customers" @selected($filters['type'] === 'customers')>Customer Details</option>
                    <option value="owners" @selected($filters['type'] === 'owners')>Owners</option>
                    <option value="vehicles" @selected($filters['type'] === 'vehicles')>Vehicles</option>
                    <option value="bookings" @selected($filters['type'] === 'bookings')>Bookings</option>
                    <optgroup label="Other reports">
                        <option value="rentals" @selected($filters['type'] === 'rentals')>Rentals</option>
                        <option value="payments" @selected($filters['type'] === 'payments')>Customer Payments</option>
                        <option value="maintenance" @selected($filters['type'] === 'maintenance')>Maintenance Expenses</option>
                        <option value="owner_payouts" @selected($filters['type'] === 'owner_payouts')>Owner Payouts</option>
                    </optgroup>
                </select>
            </div>

            <div class="col-12 col-md-4 col-xl-3" data-report-group="all">
                <label class="form-label crm-form-label" for="query">Search all columns</label>
                <input id="query" type="search" name="query" value="{{ $filters['query'] }}" placeholder="Name, email, number, location..." class="form-control crm-form-control">
            </div>
            <div class="col-12 col-md-4 col-xl-2" data-report-group="all">
                <label class="form-label crm-form-label" for="status">Status</label>
                <input id="status" type="text" name="status" value="{{ $filters['status'] }}" placeholder="Optional status" class="form-control crm-form-control">
            </div>
            <div class="col-12 col-md-6 col-xl-2" data-report-group="all">
                <label class="form-label crm-form-label" for="date_from">Created / booking from</label>
                <input id="date_from" type="text" name="date_from" data-flatpickr data-date-format="Y-m-d" value="{{ $filters['date_from'] }}" placeholder="Select date" autocomplete="off" class="form-control crm-form-control">
            </div>
            <div class="col-12 col-md-6 col-xl-2" data-report-group="all">
                <label class="form-label crm-form-label" for="date_to">Created / booking to</label>
                <input id="date_to" type="text" name="date_to" data-flatpickr data-date-format="Y-m-d" value="{{ $filters['date_to'] }}" placeholder="Select date" autocomplete="off" class="form-control crm-form-control">
            </div>

            <div class="col-12" data-report-group="customers">
                <div class="row g-3">
                    @foreach([
                        'email' => 'Email', 'phone' => 'Phone', 'city' => 'City',
                        'state' => 'State', 'country' => 'Country', 'pin_code' => 'PIN code',
                        'address' => 'Address', 'license_number' => 'License number',
                        'emergency_contact_name' => 'Emergency contact',
                        'emergency_contact_phone' => 'Emergency phone',
                        'restriction_reason' => 'Restriction reason',
                    ] as $field => $label)
                        <div class="col-12 col-md-4 col-xl-3">
                            <label class="form-label crm-form-label" for="{{ $field }}">{{ $label }}</label>
                            <input id="{{ $field }}" type="text" name="{{ $field }}" value="{{ $filters[$field] }}" class="form-control crm-form-control" placeholder="Filter by {{ strtolower($label) }}">
                        </div>
                    @endforeach
                    <div class="col-12 col-md-6 col-xl-3">
                        <label class="form-label crm-form-label" for="date_of_birth_from">Date of birth from</label>
                        <input id="date_of_birth_from" type="text" name="date_of_birth_from" data-flatpickr data-date-format="Y-m-d" value="{{ $filters['date_of_birth_from'] }}" class="form-control crm-form-control" placeholder="Select date">
                    </div>
                    <div class="col-12 col-md-6 col-xl-3">
                        <label class="form-label crm-form-label" for="date_of_birth_to">Date of birth to</label>
                        <input id="date_of_birth_to" type="text" name="date_of_birth_to" data-flatpickr data-date-format="Y-m-d" value="{{ $filters['date_of_birth_to'] }}" class="form-control crm-form-control" placeholder="Select date">
                    </div>
                    <div class="col-12 col-md-6 col-xl-3">
                        <label class="form-label crm-form-label" for="license_issued_from">License issued from</label>
                        <input id="license_issued_from" type="text" name="license_issued_from" data-flatpickr data-date-format="Y-m-d" value="{{ $filters['license_issued_from'] }}" class="form-control crm-form-control" placeholder="Select date">
                    </div>
                    <div class="col-12 col-md-6 col-xl-3">
                        <label class="form-label crm-form-label" for="license_issued_to">License issued to</label>
                        <input id="license_issued_to" type="text" name="license_issued_to" data-flatpickr data-date-format="Y-m-d" value="{{ $filters['license_issued_to'] }}" class="form-control crm-form-control" placeholder="Select date">
                    </div>
                    <div class="col-12 col-md-6 col-xl-3">
                        <label class="form-label crm-form-label" for="license_expires_from">License expires from</label>
                        <input id="license_expires_from" type="text" name="license_expires_from" data-flatpickr data-date-format="Y-m-d" value="{{ $filters['license_expires_from'] }}" class="form-control crm-form-control" placeholder="Select date">
                    </div>
                    <div class="col-12 col-md-6 col-xl-3">
                        <label class="form-label crm-form-label" for="license_expires_to">License expires to</label>
                        <input id="license_expires_to" type="text" name="license_expires_to" data-flatpickr data-date-format="Y-m-d" value="{{ $filters['license_expires_to'] }}" class="form-control crm-form-control" placeholder="Select date">
                    </div>
                </div>
            </div>

            <div class="col-12" data-report-group="owners">
                <div class="row g-3">
                    @foreach([
                        'owner_series' => 'Owner ID', 'email' => 'Email', 'phone' => 'Phone',
                        'city' => 'City', 'state' => 'State', 'country' => 'Country',
                        'pin_code' => 'PIN code', 'bank_name' => 'Bank name',
                    ] as $field => $label)
                        <div class="col-12 col-md-4 col-xl-3">
                            <label class="form-label crm-form-label" for="owner_{{ $field }}">{{ $label }}</label>
                            <input id="owner_{{ $field }}" type="text" name="{{ $field }}" value="{{ $filters[$field] }}" class="form-control crm-form-control" placeholder="Filter by {{ strtolower($label) }}">
                        </div>
                    @endforeach
                    <div class="col-12 col-md-4 col-xl-3">
                        <label class="form-label crm-form-label" for="agreement_state">Agreement status</label>
                        <select id="agreement_state" name="agreement_state" class="form-select crm-form-control">
                            <option value="">All</option>
                            @foreach(['active', 'expired', 'pending'] as $value)
                                <option value="{{ $value }}" @selected($filters['agreement_state'] === $value)>{{ ucfirst($value) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-4 col-xl-3">
                        <label class="form-label crm-form-label" for="kyc_status">KYC status</label>
                        <select id="kyc_status" name="kyc_status" class="form-select crm-form-control">
                            <option value="">All</option>
                            @foreach(['verified', 'pending', 'rejected'] as $value)
                                <option value="{{ $value }}" @selected($filters['kyc_status'] === $value)>{{ ucfirst($value) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-6 col-xl-3">
                        <label class="form-label crm-form-label" for="payout_min">Monthly payout min</label>
                        <input id="payout_min" type="number" min="0" step="0.01" name="payout_min" value="{{ $filters['payout_min'] }}" class="form-control crm-form-control">
                    </div>
                    <div class="col-12 col-md-6 col-xl-3">
                        <label class="form-label crm-form-label" for="payout_max">Monthly payout max</label>
                        <input id="payout_max" type="number" min="0" step="0.01" name="payout_max" value="{{ $filters['payout_max'] }}" class="form-control crm-form-control">
                    </div>
                </div>
            </div>

            <div class="col-12" data-report-group="vehicles">
                <div class="row g-3">
                    @foreach([
                        'registration_number' => 'Registration number', 'make' => 'Make',
                        'model' => 'Model', 'category' => 'Category', 'fuel_type' => 'Fuel type',
                        'location' => 'Location', 'color' => 'Color',
                    ] as $field => $label)
                        <div class="col-12 col-md-4 col-xl-3">
                            <label class="form-label crm-form-label" for="vehicle_{{ $field }}">{{ $label }}</label>
                            <input id="vehicle_{{ $field }}" type="text" name="{{ $field }}" value="{{ $filters[$field] }}" class="form-control crm-form-control" placeholder="Filter by {{ strtolower($label) }}">
                        </div>
                    @endforeach
                    <div class="col-12 col-md-4 col-xl-3">
                        <label class="form-label crm-form-label" for="owner_id">Owner record ID</label>
                        <input id="owner_id" type="number" min="1" name="owner_id" value="{{ $filters['owner_id'] }}" class="form-control crm-form-control">
                    </div>
                    <div class="col-12 col-md-4 col-xl-3">
                        <label class="form-label crm-form-label" for="year">Year</label>
                        <input id="year" type="number" min="1900" max="2100" name="year" value="{{ $filters['year'] }}" class="form-control crm-form-control">
                    </div>
                    <div class="col-12 col-md-4 col-xl-3">
                        <label class="form-label crm-form-label" for="seating_capacity">Seats</label>
                        <input id="seating_capacity" type="number" min="1" max="99" name="seating_capacity" value="{{ $filters['seating_capacity'] }}" class="form-control crm-form-control">
                    </div>
                    <div class="col-12 col-md-6 col-xl-3">
                        <label class="form-label crm-form-label" for="daily_rate_min">Daily rate min</label>
                        <input id="daily_rate_min" type="number" min="0" step="0.01" name="daily_rate_min" value="{{ $filters['daily_rate_min'] }}" class="form-control crm-form-control">
                    </div>
                    <div class="col-12 col-md-6 col-xl-3">
                        <label class="form-label crm-form-label" for="daily_rate_max">Daily rate max</label>
                        <input id="daily_rate_max" type="number" min="0" step="0.01" name="daily_rate_max" value="{{ $filters['daily_rate_max'] }}" class="form-control crm-form-control">
                    </div>
                    <div class="col-12 col-md-6 col-xl-3">
                        <label class="form-label crm-form-label" for="odometer_min">Odometer min</label>
                        <input id="odometer_min" type="number" min="0" step="0.1" name="odometer_min" value="{{ $filters['odometer_min'] }}" class="form-control crm-form-control">
                    </div>
                    <div class="col-12 col-md-6 col-xl-3">
                        <label class="form-label crm-form-label" for="odometer_max">Odometer max</label>
                        <input id="odometer_max" type="number" min="0" step="0.1" name="odometer_max" value="{{ $filters['odometer_max'] }}" class="form-control crm-form-control">
                    </div>
                </div>
            </div>

            <div class="col-12" data-report-group="bookings">
                <div class="row g-3">
                    <div class="col-12 col-md-4 col-xl-3">
                        <label class="form-label crm-form-label" for="rental_number">Booking number</label>
                        <input id="rental_number" type="text" name="rental_number" value="{{ $filters['rental_number'] }}" class="form-control crm-form-control">
                    </div>
                    <div class="col-12 col-md-4 col-xl-3">
                        <label class="form-label crm-form-label" for="customer_query">Customer name / phone</label>
                        <input id="customer_query" type="text" name="customer_query" value="{{ $filters['customer_query'] }}" class="form-control crm-form-control">
                    </div>
                    <div class="col-12 col-md-4 col-xl-3">
                        <label class="form-label crm-form-label" for="vehicle_query">Vehicle / registration</label>
                        <input id="vehicle_query" type="text" name="vehicle_query" value="{{ $filters['vehicle_query'] }}" class="form-control crm-form-control">
                    </div>
                    <div class="col-12 col-md-4 col-xl-3">
                        <label class="form-label crm-form-label" for="rental_type">Rental type</label>
                        <select id="rental_type" name="rental_type" class="form-select crm-form-control">
                            <option value="">All types</option>
                            @foreach(['daily', 'weekly', 'monthly', 'custom', 'long_term'] as $value)
                                <option value="{{ $value }}" @selected($filters['rental_type'] === $value)>{{ ucfirst(str_replace('_', ' ', $value)) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-6 col-xl-3">
                        <label class="form-label crm-form-label" for="return_from">Expected return from</label>
                        <input id="return_from" type="text" name="return_from" data-flatpickr data-date-format="Y-m-d" value="{{ $filters['return_from'] }}" class="form-control crm-form-control" placeholder="Select date">
                    </div>
                    <div class="col-12 col-md-6 col-xl-3">
                        <label class="form-label crm-form-label" for="return_to">Expected return to</label>
                        <input id="return_to" type="text" name="return_to" data-flatpickr data-date-format="Y-m-d" value="{{ $filters['return_to'] }}" class="form-control crm-form-control" placeholder="Select date">
                    </div>
                    @foreach(['pickup_location' => 'Pickup location', 'dropoff_location' => 'Dropoff location'] as $field => $label)
                        <div class="col-12 col-md-4 col-xl-3">
                            <label class="form-label crm-form-label" for="{{ $field }}">{{ $label }}</label>
                            <input id="{{ $field }}" type="text" name="{{ $field }}" value="{{ $filters[$field] }}" class="form-control crm-form-control">
                        </div>
                    @endforeach
                    @foreach([
                        'total_min' => 'Total amount min', 'total_max' => 'Total amount max',
                        'advance_min' => 'Paid amount min', 'advance_max' => 'Paid amount max',
                        'balance_min' => 'Balance min', 'balance_max' => 'Balance max',
                    ] as $field => $label)
                        <div class="col-12 col-md-4 col-xl-3">
                            <label class="form-label crm-form-label" for="{{ $field }}">{{ $label }}</label>
                            <input id="{{ $field }}" type="number" min="0" step="0.01" name="{{ $field }}" value="{{ $filters[$field] }}" class="form-control crm-form-control">
                        </div>
                    @endforeach
                    <div class="col-12 col-md-4 col-xl-3">
                        <label class="form-label crm-form-label" for="customer_id">Customer record ID</label>
                        <input id="customer_id" type="number" min="1" name="customer_id" value="{{ $filters['customer_id'] }}" class="form-control crm-form-control">
                    </div>
                    <div class="col-12 col-md-4 col-xl-3">
                        <label class="form-label crm-form-label" for="vehicle_id">Vehicle record ID</label>
                        <input id="vehicle_id" type="number" min="1" name="vehicle_id" value="{{ $filters['vehicle_id'] }}" class="form-control crm-form-control">
                    </div>
                </div>
            </div>

            <div class="col-12" data-report-group="legacy">
                <label class="form-label crm-form-label" for="entity_id">Related record ID</label>
                <input id="entity_id" type="number" min="1" name="entity_id" value="{{ $filters['entity_id'] }}" placeholder="Optional" class="form-control crm-form-control">
            </div>

            <div class="col-12 d-flex flex-wrap gap-2">
                <button type="submit" class="btn crm-primary-btn"><i class="bi bi-funnel me-1"></i>Apply filters</button>
                <a href="{{ route('reports.index', ['type' => $filters['type']]) }}" class="btn crm-secondary-btn">Clear filters</a>
            </div>
        </form>
    </div>

    <div class="crm-card crm-animate-fade-up p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h5 class="fw-bold mb-1">{{ $report['title'] }}</h5>
                <span class="text-muted small">{{ count($report['rows']) }} records</span>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('reports.export', array_merge(request()->query(), ['format' => 'csv'])) }}" class="btn crm-secondary-btn"><i class="bi bi-filetype-csv me-1"></i>Download CSV</a>
                <a href="{{ route('reports.export', array_merge(request()->query(), ['format' => 'excel'])) }}" class="btn crm-secondary-btn"><i class="bi bi-file-earmark-excel me-1"></i>Download Excel</a>
            </div>
        </div>
        @if($report['rows'])
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr>@foreach($report['columns'] as $column)<th>{{ $column }}</th>@endforeach</tr></thead>
                    <tbody>
                        @foreach($report['rows'] as $row)
                            <tr>
                                @foreach($row as $index => $value)
                                    <td>
                                        @if($report['columns'][$index] === 'Image')
                                            @if($value)
                                                <img src="{{ $value }}" alt="" width="56" height="48" class="rounded object-fit-cover" loading="lazy">
                                            @else
                                                <span class="text-muted">—</span>
                                            @endif
                                        @else
                                            {{ $value ?? '—' }}
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-muted mb-0">No records match the selected filters.</p>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const typeSelect = document.getElementById('report_type');
    const filterForm = document.getElementById('reportFilterForm');
    const groups = filterForm.querySelectorAll('[data-report-group]');

    function updateFilterGroups() {
        const type = typeSelect.value;
        groups.forEach(function (group) {
            const groupType = group.dataset.reportGroup;
            const visible = groupType === 'all'
                || groupType === type
                || (groupType === 'legacy' && !['customers', 'owners', 'vehicles', 'bookings'].includes(type));
            group.classList.toggle('d-none', !visible);
            group.querySelectorAll('input, select').forEach(function (field) {
                field.disabled = !visible;
            });
        });
    }

    typeSelect.addEventListener('change', updateFilterGroups);
    updateFilterGroups();
});
</script>
@endpush
