@extends('layouts.app')

@section('title', 'Car Inspections | Car Rental & Fleet CRM')

@section('content')
<div class="container-fluid">
    <div class="crm-module-header crm-animate-fade-up">
        <div>
            <h4 class="crm-page-title">Car Inspections <span class="crm-hindi-translation">(गाड़ी जाँच)</span></h4>
            <p class="crm-page-subtitle">
                Owner vehicle onboarding and offboarding inspections <span class="crm-hindi-translation">(मालिक की गाड़ी लेने और वापस करने की जाँच)</span>.
            </p>
        </div>

        @can('permission', 'agreements.edit')
            <div class="d-flex gap-2">
                <div class="d-flex gap-2 align-items-end">
                    <div>
                        <label class="form-label crm-form-label small mb-1">Vehicle <span class="crm-hindi-translation">(गाड़ी)</span></label>
                        <select id="newInspectionVehicle" class="form-select crm-filter-select" style="min-width:200px">
                            <option value="">Select vehicle</option>
                            @foreach($vehicles as $vehicle)
                                <option value="{{ $vehicle->id }}">{{ $vehicle->name }} · {{ $vehicle->registration_number }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label crm-form-label small mb-1">Phase <span class="crm-hindi-translation">(चरण)</span></label>
                        <select id="newInspectionPhase" class="form-select crm-filter-select" style="min-width:160px">
                            <option value="onboarding">Onboarding (गाड़ी लेना)</option>
                            <option value="offboarding">Offboarding (गाड़ी वापस करना)</option>
                        </select>
                    </div>
                    <button type="button" id="goInspectionBtn" class="btn crm-primary-btn">
                        <i class="bi bi-clipboard-check me-1"></i>
                        Open Inspection
                    </button>
                </div>
            </div>
        @endcan
    </div>

    <div class="crm-card crm-users-card crm-animate-fade-up">
        <div class="crm-users-toolbar">
            <div class="crm-users-search">
                <div class="crm-search-box">
                    <i class="bi bi-search"></i>
                    <input type="text" id="viSearch" class="form-control" placeholder="Search by vehicle, owner, agreement..." autocomplete="off">
                    <button type="button" id="clearViSearch" class="crm-search-clear d-none" aria-label="Clear search">
                        <i class="bi bi-x"></i>
                    </button>
                </div>
            </div>

            <div class="crm-users-filters">
                <select id="viVehicle" class="form-select crm-filter-select">
                    <option value="">All Vehicles</option>
                    @foreach($vehicles as $vehicle)
                        <option value="{{ $vehicle->id }}">{{ $vehicle->name }} · {{ $vehicle->registration_number }}</option>
                    @endforeach
                </select>

                <select id="viOwner" class="form-select crm-filter-select">
                    <option value="">All Owners</option>
                    @foreach($owners as $owner)
                        <option value="{{ $owner->id }}">{{ $owner->name }}</option>
                    @endforeach
                </select>

                <select id="viPhase" class="form-select crm-filter-select">
                    <option value="">All Phases</option>
                    <option value="onboarding">Onboarding</option>
                    <option value="offboarding">Offboarding</option>
                </select>

                <select id="viPerPage" class="form-select crm-filter-select crm-per-page">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                </select>
            </div>
        </div>

        <div id="viLoading" class="crm-users-loading">
            <div class="crm-users-loading-spinner">
                <div class="spinner-border" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
            <div class="crm-users-loading-text">Loading inspections...</div>
        </div>

        <div id="viError" class="crm-users-error d-none">
            <div class="crm-state-icon crm-state-icon-danger">
                <i class="bi bi-exclamation-triangle"></i>
            </div>
            <h6>Unable to load inspections <span class="crm-hindi-translation">(जाँच सूची नहीं खुल सकी)</span></h6>
            <p>Something went wrong while loading the inspections.</p>
            <button type="button" id="retryVi" class="btn crm-secondary-btn">
                <i class="bi bi-arrow-clockwise me-1"></i>
                Try Again
            </button>
        </div>

        <div id="viTableWrapper" class="d-none"></div>
        <div id="viPaginationWrapper" class="d-none"></div>
    </div>
</div>

<div class="toast-container position-fixed bottom-0 end-0 p-3 crm-toast-container" id="crmToastContainer"></div>
@endsection

@push('scripts')
<script>
(function ($) {
    'use strict';

    const listUrl = @json(route('vehicle-inspections.list'));
    let currentPage = 1;
    let searchTimer = null;

    function showToast(message, type = 'success') {
        const icon = {
            success: 'bi-check-circle',
            danger: 'bi-x-circle',
            warning: 'bi-exclamation-triangle',
            info: 'bi-info-circle'
        };
        let container = $('#crmToastContainer');
        if (!container.length) {
            $('body').append('<div id="crmToastContainer" class="toast-container position-fixed bottom-0 end-0 p-3 crm-toast-container"></div>');
            container = $('#crmToastContainer');
        }
        const toastHtml = `
            <div class="toast align-items-center border-0" role="alert">
                <div class="d-flex">
                    <div class="toast-body"><i class="bi ${icon[type] || icon.info} me-2"></i>${String(message)}</div>
                    <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        `;
        const toastElement = $(toastHtml);
        container.append(toastElement);
        const toast = new bootstrap.Toast(toastElement[0], { delay: 3500 });
        toast.show();
        toastElement.on('hidden.bs.toast', function () { $(this).remove(); });
    }

    function showViError() {
        $('#viLoading').addClass('d-none');
        $('#viTableWrapper').addClass('d-none');
        $('#viPaginationWrapper').addClass('d-none');
        $('#viError').removeClass('d-none');
    }

    function initTooltips() {
        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (element) {
            if (!bootstrap.Tooltip.getInstance(element)) {
                new bootstrap.Tooltip(element);
            }
        });
    }

    function loadInspections(page = 1) {
        currentPage = page;
        $('#viLoading').removeClass('d-none');
        $('#viError').addClass('d-none');
        $('#viTableWrapper').addClass('d-none');
        $('#viPaginationWrapper').addClass('d-none');

        $.ajax({
            url: listUrl,
            type: 'GET',
            data: {
                search: $('#viSearch').val(),
                vehicle_id: $('#viVehicle').val(),
                owner_id: $('#viOwner').val(),
                phase: $('#viPhase').val(),
                per_page: $('#viPerPage').val(),
                page: page,
            },
            success: function (response) {
                if (!response.success) { showViError(); return; }
                $('#viTableWrapper').html(response.html).removeClass('d-none');
                $('#viPaginationWrapper').html(response.pagination).removeClass('d-none');
                $('#viLoading').addClass('d-none');
                initTooltips();
            },
            error: function (xhr) {
                console.error(xhr);
                showViError();
                showToast(xhr.responseJSON?.message || 'Unable to load inspections.', 'danger');
            }
        });
    }

    $('#viSearch').on('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function () { loadInspections(1); }, 400);
    });
    $('#clearViSearch').on('click', function () { $('#viSearch').val(''); loadInspections(1); });
    $('#viVehicle, #viOwner, #viPhase, #viPerPage').on('change', function () { loadInspections(1); });

    $(document).on('click', '[data-crm-pagination]', function (e) {
        e.preventDefault();
        const page = $(this).data('page');
        if (page) loadInspections(page);
    });

    $('#retryVi').on('click', function () { loadInspections(currentPage); });

    $('#goInspectionBtn').on('click', function () {
        const vid = $('#newInspectionVehicle').val();
        const phase = $('#newInspectionPhase').val();
        if (!vid) {
            showToast('Please select a vehicle first. / पहले गाड़ी चुनें।', 'warning');
            return;
        }
        window.location.href = @json(route('vehicle-inspections.show', ['vehicle' => 'VEHICLE_ID', 'phase' => 'PHASE']))
            .replace('VEHICLE_ID', vid).replace('PHASE', phase);
    });

    loadInspections(1);
})(jQuery);
</script>
@endpush
