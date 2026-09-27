@extends('layouts.app')

@section('title', 'Vehicles | Car Rental & Fleet CRM')

@section('content')
<div class="container-fluid">
    <div class="crm-module-header crm-animate-fade-up">
        <div>
            <h4 class="crm-page-title">Vehicles <span class="crm-hindi-translation">(गाड़ियाँ)</span></h4>
            <p class="crm-page-subtitle">Manage fleet <span class="crm-hindi-translation">(वाहन बेड़ा)</span> details, ownership and availability <span class="crm-hindi-translation">(मालिकाना और उपलब्धता)</span>.</p>
        </div>
        @can('permission', 'vehicles.create')
            <a href="{{ route('vehicles.create') }}" class="btn crm-primary-btn">
                <i class="bi bi-plus-lg me-1"></i>
                Add Vehicle <span class="crm-hindi-translation">(गाड़ी जोड़ें)</span>
            </a>
        @endcan
    </div>

    <div class="crm-card crm-users-card crm-animate-fade-up">
        <div class="crm-users-toolbar">
            <div class="crm-users-search">
                <div class="crm-search-box">
                    <i class="bi bi-search"></i>
                    <input type="text" id="vehiclesSearch" class="form-control" placeholder="Search registration, vehicle or owner..." autocomplete="off">
                    <button type="button" id="clearVehiclesSearch" class="crm-search-clear d-none" aria-label="Clear search">
                        <i class="bi bi-x"></i>
                    </button>
                </div>
            </div>

            <div class="crm-users-filters">
                <select id="vehiclesStatus" class="form-select crm-filter-select" aria-label="Filter by status">
                    <option value="">All Status</option>
                    @foreach(['available' => 'Available', 'reserved' => 'Reserved', 'rented' => 'Rented', 'maintenance' => 'Maintenance', 'damaged' => 'Accident / Damaged', 'inactive' => 'Inactive'] as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>

                <select id="vehiclesOwner" class="form-select crm-filter-select" aria-label="Filter by owner">
                    <option value="">All Owners</option>
                    @foreach($owners as $owner)
                        <option value="{{ $owner->id }}">{{ $owner->name ?: 'Unnamed Owner' }} ({{ $owner->owner_series }})</option>
                    @endforeach
                </select>

                <select id="vehiclesPerPage" class="form-select crm-filter-select crm-per-page" aria-label="Rows per page">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                </select>
            </div>
        </div>

        <div id="vehiclesLoading" class="crm-users-loading">
            <div class="crm-users-loading-spinner">
                <div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div>
            </div>
            <div class="crm-users-loading-text">Loading vehicles...</div>
        </div>

        <div id="vehiclesError" class="crm-users-error d-none">
            <div class="crm-state-icon crm-state-icon-danger"><i class="bi bi-exclamation-triangle"></i></div>
            <h6>Unable to load vehicles <span class="crm-hindi-translation">(गाड़ियों की सूची नहीं खुल सकी)</span></h6>
            <p>Something went wrong while loading the fleet <span class="crm-hindi-translation">(वाहन बेड़ा लोड करते समय समस्या हुई)</span>.</p>
            <button type="button" id="retryVehicles" class="btn crm-secondary-btn">
                <i class="bi bi-arrow-clockwise me-1"></i>Try Again <span class="crm-hindi-translation">(फिर कोशिश करें)</span>
            </button>
        </div>

        <div id="vehiclesTableWrapper" class="d-none"></div>
        <div id="vehiclesPaginationWrapper" class="d-none"></div>
    </div>
</div>

<div class="toast-container position-fixed bottom-0 end-0 p-3 crm-toast-container" id="crmToastContainer"></div>
@endsection

@push('scripts')
<script>
(function ($) {
    'use strict';

    const listUrl = @json(route('vehicles.list'));
    const baseUrl = @json(url('/vehicles'));
    let currentPage = 1;
    let searchTimer = null;

    function escapeHtml(value) {
        return $('<div>').text(value ?? '').html();
    }

    function showToast(message, type = 'success') {
        const icons = { success: 'bi-check-circle', danger: 'bi-x-circle', warning: 'bi-exclamation-triangle', info: 'bi-info-circle' };
        const container = $('#crmToastContainer');
        const toast = $(`<div class="toast align-items-center border-0" role="alert"><div class="d-flex"><div class="toast-body"><i class="bi ${icons[type] || icons.info} me-2"></i>${escapeHtml(message)}</div><button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button></div></div>`);
        container.append(toast);
        new bootstrap.Toast(toast[0], { delay: 3500 }).show();
        toast.on('hidden.bs.toast', function () { $(this).remove(); });
    }

    function showError() {
        $('#vehiclesLoading, #vehiclesTableWrapper, #vehiclesPaginationWrapper').addClass('d-none');
        $('#vehiclesError').removeClass('d-none');
    }

    function loadVehicles(page = 1) {
        currentPage = page;
        $('#vehiclesLoading').removeClass('d-none');
        $('#vehiclesError, #vehiclesTableWrapper, #vehiclesPaginationWrapper').addClass('d-none');

        $.get(listUrl, {
            search: $('#vehiclesSearch').val(),
            status: $('#vehiclesStatus').val(),
            owner_id: $('#vehiclesOwner').val(),
            per_page: $('#vehiclesPerPage').val(),
            page: page,
        }).done(function (response) {
            if (!response.success) {
                showError();
                return;
            }

            $('#vehiclesTableWrapper').html(response.html).removeClass('d-none');
            $('#vehiclesPaginationWrapper').html(response.pagination).removeClass('d-none');
            $('#vehiclesLoading').addClass('d-none');
            document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (element) {
                if (!bootstrap.Tooltip.getInstance(element)) new bootstrap.Tooltip(element);
            });
        }).fail(function (xhr) {
            showError();
            showToast(xhr.responseJSON?.message || 'Unable to load vehicles.', 'danger');
        });
    }

    $('#vehiclesSearch').on('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function () { loadVehicles(1); }, 400);
        $('#clearVehiclesSearch').toggleClass('d-none', !this.value);
    });

    $('#clearVehiclesSearch').on('click', function () {
        $('#vehiclesSearch').val('');
        $(this).addClass('d-none');
        loadVehicles(1);
    });

    $('#vehiclesStatus, #vehiclesOwner, #vehiclesPerPage').on('change', function () { loadVehicles(1); });
    $('#retryVehicles').on('click', function () { loadVehicles(currentPage); });

    $(document).on('click', '[data-crm-pagination]', function (event) {
        event.preventDefault();
        const item = $(this).closest('.page-item');
        if (item.hasClass('disabled') || item.hasClass('active')) return;
        loadVehicles(parseInt($(this).data('page'), 10));
    });

    $(document).on('click', '[data-crm-action="status"]', function () {
        const button = $(this);
        const statusOptions = {
            available: 'Available',
            reserved: 'Reserved',
            rented: 'Rented',
            maintenance: 'Maintenance',
            damaged: 'Accident / Damaged',
            inactive: 'Inactive',
        };
        Swal.fire({
            title: 'Update vehicle status?',
            text: button.data('name'),
            input: 'select',
            inputOptions: statusOptions,
            inputValue: button.data('current-status'),
            showCancelButton: true,
            confirmButtonColor: '#800020',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, update',
            cancelButtonText: 'Cancel',
            inputValidator: function (value) {
                return value ? undefined : 'Select a vehicle status.';
            },
        }).then(function (result) {
            if (!result.isConfirmed) return;
            $.ajax({
                url: baseUrl + '/' + button.data('id') + '/status',
                type: 'PATCH',
                data: { status: result.value },
            }).done(function (response) {
                showToast(response.message || 'Vehicle status updated successfully.');
                loadVehicles(currentPage);
            }).fail(function (xhr) {
                showToast(xhr.responseJSON?.message || 'Unable to update vehicle status.', 'danger');
            });
        });
    });

    $(document).on('click', '[data-crm-action="delete"]', function () {
        const vehicleId = $(this).data('id');
        const name = $(this).data('name');

        Swal.fire({
            title: 'Delete Vehicle? / गाड़ी हटाएँ?',
            text: `Are you sure you want to delete ${name}? (क्या आप ${name} को हटाना चाहते हैं?)`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, Delete / हाँ, हटाएँ',
            cancelButtonText: 'Cancel / रद्द करें',
            reverseButtons: true,
            buttonsStyling: false,
            customClass: {
                confirmButton: 'btn crm-danger-btn ms-2',
                cancelButton: 'btn crm-secondary-btn'
            }
        }).then(function (result) {
            if (!result.isConfirmed) return;

            Swal.fire({
                title: 'Deleting Vehicle... / गाड़ी हटाई जा रही है...',
                text: 'Please wait. / कृपया प्रतीक्षा करें।',
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                didOpen: function () { Swal.showLoading(); }
            });

            $.ajax({ url: baseUrl + '/' + vehicleId, type: 'DELETE' })
                .done(function (response) {
                    Swal.close();
                    showToast(response.message || 'Vehicle deleted successfully.');
                    loadVehicles(currentPage);
                })
                .fail(function (xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Unable to Delete / हटाया नहीं जा सका',
                        text: xhr.responseJSON?.message || 'Unable to delete vehicle. / गाड़ी हटाई नहीं जा सकी।',
                        buttonsStyling: false,
                        confirmButtonText: 'OK / ठीक है',
                        customClass: { confirmButton: 'btn crm-primary-btn' }
                    });
                });
        });
    });

    $(document).ready(function () { loadVehicles(); });
})(jQuery);
</script>
@endpush