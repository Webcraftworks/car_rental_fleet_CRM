@extends('layouts.app')

@section('title', 'Owners | Car Rental & Fleet CRM')

@section('content')

<div class="container-fluid">

    <div class="crm-module-header crm-animate-fade-up">
        <div>
            <h4 class="crm-page-title">Owners <span class="crm-hindi-translation">(मालिक)</span></h4>
            <p class="crm-page-subtitle">
                Manage owners, payouts, agreements and contact information <span class="crm-hindi-translation">(मालिक, भुगतान, समझौते और संपर्क जानकारी)</span>.
            </p>
        </div>

        @can('permission', 'owners.create')
            <a href="{{ route('owners.create') }}" class="btn crm-primary-btn">
                <i class="bi bi-plus-lg me-1"></i>
                Add Owner <span class="crm-hindi-translation">(मालिक जोड़ें)</span>
            </a>
        @endcan
    </div>

    <div class="crm-card crm-users-card crm-animate-fade-up">
        <div class="crm-users-toolbar">
            <div class="crm-users-search">
                <div class="crm-search-box">
                    <i class="bi bi-search"></i>
                    <input type="text" id="ownersSearch" class="form-control" placeholder="Search by name, phone, email or registration..." autocomplete="off">
                    <button type="button" id="clearOwnersSearch" class="crm-search-clear d-none" aria-label="Clear search">
                        <i class="bi bi-x"></i>
                    </button>
                </div>
            </div>

            <div class="crm-users-filters">
                <select id="ownersStatus" class="form-select crm-filter-select">
                    <option value="">All Status</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>

                <select id="ownersAgreementState" class="form-select crm-filter-select">
                    <option value="">All Agreements</option>
                    <option value="active">Active</option>
                    <option value="expired">Expired</option>
                    <option value="pending">Pending</option>
                </select>

                <select id="ownersPerPage" class="form-select crm-filter-select crm-per-page">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                </select>
            </div>
        </div>

        <div id="ownersLoading" class="crm-users-loading">
            <div class="crm-users-loading-spinner">
                <div class="spinner-border" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
            <div class="crm-users-loading-text">Loading owners...</div>
        </div>

        <div id="ownersError" class="crm-users-error d-none">
            <div class="crm-state-icon crm-state-icon-danger">
                <i class="bi bi-exclamation-triangle"></i>
            </div>
            <h6>Unable to load owners <span class="crm-hindi-translation">(मालिकों की सूची नहीं खुल सकी)</span></h6>
            <p>Something went wrong while loading the owners <span class="crm-hindi-translation">(मालिकों की जानकारी लोड करते समय समस्या हुई)</span>.</p>
            <button type="button" id="retryOwners" class="btn crm-secondary-btn">
                <i class="bi bi-arrow-clockwise me-1"></i>
                Try Again <span class="crm-hindi-translation">(फिर कोशिश करें)</span>
            </button>
        </div>

        <div id="ownersTableWrapper" class="d-none">
            <div class="table-responsive">
                <table class="table crm-users-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Owner <span class="crm-hindi-translation">(मालिक)</span></th>
                            <th>Contact <span class="crm-hindi-translation">(संपर्क)</span></th>
                            <th>Cars <span class="crm-hindi-translation">(गाड़ियाँ)</span></th>
                            <th>Agreements <span class="crm-hindi-translation">(समझौते)</span></th>
                            <th>Payout <span class="crm-hindi-translation">(भुगतान)</span></th>
                            <th>Status <span class="crm-hindi-translation">(स्थिति)</span></th>
                            <th class="text-end">Actions <span class="crm-hindi-translation">(काम)</span></th>
                        </tr>
                    </thead>
                    <tbody id="ownersTableBody"></tbody>
                </table>
            </div>
        </div>

        <div id="ownersPaginationWrapper" class="d-none"></div>
    </div>
</div>

<div class="toast-container position-fixed bottom-0 end-0 p-3 crm-toast-container" id="crmToastContainer"></div>
@endsection
@push('scripts')
<script>
(function ($) {
    'use strict';

    const appBaseUrl = @json(rtrim(config('app.url'), '/'));
    const listUrl = @json(route('owners.list'));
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
            $('body').append('<div id="crmToastContainer" class="toast-container position-fixed top-0 end-0 p-3"></div>');
            container = $('#crmToastContainer');
        }

        const toastHtml = `
            <div class="toast align-items-center border-0" role="alert">
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="bi ${icon[type] || icon.info} me-2"></i>
                        ${escapeHtml(message)}
                    </div>
                    <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        `;

        const toastElement = $(toastHtml);
        container.append(toastElement);

        const toast = new bootstrap.Toast(toastElement[0], { delay: 3500 });
        toast.show();

        toastElement.on('hidden.bs.toast', function () {
            $(this).remove();
        });
    }

    function escapeHtml(value) {
        return $('<div>').text(value ?? '').html();
    }

    function initTooltips() {
        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (element) {
            if (!bootstrap.Tooltip.getInstance(element)) {
                new bootstrap.Tooltip(element);
            }
        });
    }

    function showOwnersError() {
        $('#ownersLoading').addClass('d-none');
        $('#ownersTableWrapper').addClass('d-none');
        $('#ownersPaginationWrapper').addClass('d-none');
        $('#ownersError').removeClass('d-none');
    }

    function loadOwners(page = 1) {
        currentPage = page;

        $('#ownersLoading').removeClass('d-none');
        $('#ownersError').addClass('d-none');
        $('#ownersTableWrapper').addClass('d-none');
        $('#ownersPaginationWrapper').addClass('d-none');

        $.ajax({
            url: listUrl,
            type: 'GET',
            data: {
                search: $('#ownersSearch').val(),
                status: $('#ownersStatus').val(),
                agreement_state: $('#ownersAgreementState').val(),
                per_page: $('#ownersPerPage').val(),
                page: page,
            },
            success: function (response) {
                if (!response.success) {
                    showOwnersError();
                    return;
                }

                $('#ownersTableWrapper').html(response.html).removeClass('d-none');
                $('#ownersPaginationWrapper').html(response.pagination).removeClass('d-none');
                $('#ownersLoading').addClass('d-none');
                initTooltips();
            },
            error: function (xhr) {
                console.error(xhr);
                showOwnersError();
                showToast(xhr.responseJSON?.message || 'Unable to load owners.', 'danger');
            }
        });
    }

    $('#ownersSearch').on('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function () {
            loadOwners(1);
        }, 400);
    });

    $('#clearOwnersSearch').on('click', function () {
        $('#ownersSearch').val('');
        loadOwners(1);
    });

    $('#ownersStatus, #ownersAgreementState, #ownersPerPage').on('change', function () {
        loadOwners(1);
    });

    $(document).on('click', '[data-crm-pagination]', function (e) {
        e.preventDefault();

        const $button = $(this);

        if ($button.closest('.page-item').hasClass('disabled') || $button.closest('.page-item').hasClass('active')) {
            return;
        }

        loadOwners(parseInt($button.data('page'), 10));
    });

    $(document).on('click', '[data-crm-action="status"]', function () {
        const id = $(this).data('id');
        const status = $(this).data('status');
        const name = $(this).data('name');

        Swal.fire({
            title: 'Update owner status?',
            text: 'Change status for ' + name + ' to ' + status + '?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#800020',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, update',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (!result.isConfirmed) {
                return;
            }

            $.ajax({
                url: appBaseUrl + '/owners/' + id + '/status',
                type: 'PATCH',
                data: { status: status },
                success: function (response) {
                    showToast(response.message || 'Owner status updated successfully.', 'success');
                    loadOwners(currentPage);
                },
                error: function (xhr) {
                    showToast(xhr.responseJSON?.message || 'Unable to update owner status.', 'danger');
                }
            });
        });
    });

    $(document).on('click', '[data-crm-action="delete"]', function () {
        const ownerId = $(this).data('id');
        const name = $(this).data('name');

        Swal.fire({
            title: 'Delete Owner? / मालिक हटाएँ?',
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
                title: 'Deleting Owner... / मालिक हटाया जा रहा है...',
                text: 'Please wait. / कृपया प्रतीक्षा करें।',
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                didOpen: function () { Swal.showLoading(); }
            });

            $.ajax({ url: appBaseUrl + '/owners/' + ownerId, type: 'DELETE' })
                .done(function (response) {
                    Swal.close();
                    showToast(response.message || 'Owner deleted successfully.', 'success');
                    loadOwners(currentPage);
                })
                .fail(function (xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Unable to Delete / हटाया नहीं जा सका',
                        text: xhr.responseJSON?.message || 'Unable to delete owner. / मालिक हटाया नहीं जा सका।',
                        buttonsStyling: false,
                        confirmButtonText: 'OK / ठीक है',
                        customClass: { confirmButton: 'btn crm-primary-btn' }
                    });
                });
        });
    });

    $('#retryOwners').on('click', function () {
        loadOwners(currentPage);
    });

    $(document).ready(function () {
        loadOwners();
    });
})(jQuery);
</script>
@endpush
