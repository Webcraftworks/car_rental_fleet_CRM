@extends('layouts.app')

@section('title', 'Owner Agreements | Car Rental & Fleet CRM')

@section('content')
<div class="container-fluid">
    <div class="crm-module-header crm-animate-fade-up">
        <div>
            <h4 class="crm-page-title">Owner Agreements <span class="crm-hindi-translation">(मालिक के समझौते)</span></h4>
            <p class="crm-page-subtitle">
                Manage owner agreements, renewals, compliance and expiry tracking <span class="crm-hindi-translation">(समझौते, नवीनीकरण और समाप्ति की जानकारी)</span>.
            </p>
        </div>

        @can('permission', 'agreements.create')
            <a href="{{ route('agreements.create') }}" class="btn crm-primary-btn">
                <i class="bi bi-plus-lg me-1"></i>
                Add Agreement <span class="crm-hindi-translation">(समझौता जोड़ें)</span>
            </a>
        @endcan
    </div>

    <div class="crm-card crm-users-card crm-animate-fade-up">
        <div class="crm-users-toolbar">
            <div class="crm-users-search">
                <div class="crm-search-box">
                    <i class="bi bi-search"></i>
                    <input type="text" id="agreementsSearch" class="form-control" placeholder="Search by reference, owner, vehicle..." autocomplete="off">
                    <button type="button" id="clearAgreementsSearch" class="crm-search-clear d-none" aria-label="Clear search">
                        <i class="bi bi-x"></i>
                    </button>
                </div>
            </div>

            <div class="crm-users-filters">
                <select id="agreementsOwner" class="form-select crm-filter-select">
                    <option value="">All Owners</option>
                    @foreach($owners as $owner)
                        <option value="{{ $owner->id }}">{{ $owner->name ?: 'Unnamed Owner' }} ({{ $owner->owner_series }})</option>
                    @endforeach
                </select>

                <select id="agreementsStatus" class="form-select crm-filter-select">
                    <option value="">All Status</option>
                    <option value="draft">Draft</option>
                    <option value="active">Active</option>
                    <option value="expiring_soon">Expiring Soon</option>
                    <option value="expired">Expired</option>
                    <option value="terminated">Terminated</option>
                </select>

                <input type="text" id="agreementsDateFrom" data-flatpickr data-date-format="Y-m-d" class="form-control crm-filter-select" placeholder="Start date" autocomplete="off">
                <input type="text" id="agreementsDateTo" data-flatpickr data-date-format="Y-m-d" class="form-control crm-filter-select" placeholder="End date" autocomplete="off">

                <select id="agreementsPerPage" class="form-select crm-filter-select crm-per-page">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                </select>
            </div>
        </div>

        <div id="agreementsLoading" class="crm-users-loading">
            <div class="crm-users-loading-spinner">
                <div class="spinner-border" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
            <div class="crm-users-loading-text">Loading agreements...</div>
        </div>

        <div id="agreementsError" class="crm-users-error d-none">
            <div class="crm-state-icon crm-state-icon-danger">
                <i class="bi bi-exclamation-triangle"></i>
            </div>
            <h6>Unable to load agreements <span class="crm-hindi-translation">(समझौतों की सूची नहीं खुल सकी)</span></h6>
            <p>Something went wrong while loading the agreements <span class="crm-hindi-translation">(समझौते लोड करते समय समस्या हुई)</span>.</p>
            <button type="button" id="retryAgreements" class="btn crm-secondary-btn">
                <i class="bi bi-arrow-clockwise me-1"></i>
                Try Again <span class="crm-hindi-translation">(फिर कोशिश करें)</span>
            </button>
        </div>

        <div id="agreementsTableWrapper" class="d-none">
            <div class="table-responsive">
                <table class="table crm-users-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Agreement <span class="crm-hindi-translation">(समझौता)</span></th>
                            <th>Owner <span class="crm-hindi-translation">(मालिक)</span></th>
                            <th>Vehicle <span class="crm-hindi-translation">(गाड़ी)</span></th>
                            <th>Dates <span class="crm-hindi-translation">(तारीखें)</span></th>
                            <th>Rent <span class="crm-hindi-translation">(किराया)</span></th>
                            <th>Status <span class="crm-hindi-translation">(स्थिति)</span></th>
                            <th class="text-end">Actions <span class="crm-hindi-translation">(काम)</span></th>
                        </tr>
                    </thead>
                    <tbody id="agreementsTableBody"></tbody>
                </table>
            </div>
        </div>

        <div id="agreementsPaginationWrapper" class="d-none"></div>
    </div>
</div>

<div class="toast-container position-fixed bottom-0 end-0 p-3 crm-toast-container" id="crmToastContainer"></div>
@endsection

@push('scripts')
<script>
(function ($) {
    'use strict';

    const listUrl = @json(route('agreements.list'));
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
                    <div class="toast-body">
                        <i class="bi ${icon[type] || icon.info} me-2"></i>
                        ${String(message)}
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

    function showAgreementsError() {
        $('#agreementsLoading').addClass('d-none');
        $('#agreementsTableWrapper').addClass('d-none');
        $('#agreementsPaginationWrapper').addClass('d-none');
        $('#agreementsError').removeClass('d-none');
    }

    function initTooltips() {
        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (element) {
            if (!bootstrap.Tooltip.getInstance(element)) {
                new bootstrap.Tooltip(element);
            }
        });
    }

    function loadAgreements(page = 1) {
        currentPage = page;

        $('#agreementsLoading').removeClass('d-none');
        $('#agreementsError').addClass('d-none');
        $('#agreementsTableWrapper').addClass('d-none');
        $('#agreementsPaginationWrapper').addClass('d-none');

        $.ajax({
            url: listUrl,
            type: 'GET',
            data: {
                search: $('#agreementsSearch').val(),
                owner_id: $('#agreementsOwner').val(),
                status: $('#agreementsStatus').val(),
                date_from: $('#agreementsDateFrom').val(),
                date_to: $('#agreementsDateTo').val(),
                per_page: $('#agreementsPerPage').val(),
                page: page,
            },
            success: function (response) {
                if (!response.success) {
                    showAgreementsError();
                    return;
                }

                $('#agreementsTableWrapper').html(response.html).removeClass('d-none');
                $('#agreementsPaginationWrapper').html(response.pagination).removeClass('d-none');
                $('#agreementsLoading').addClass('d-none');
                initTooltips();
            },
            error: function (xhr) {
                console.error(xhr);
                showAgreementsError();
                showToast(xhr.responseJSON?.message || 'Unable to load agreements.', 'danger');
            }
        });
    }

    $('#agreementsSearch').on('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function () {
            loadAgreements(1);
        }, 400);
    });

    $('#clearAgreementsSearch').on('click', function () {
        $('#agreementsSearch').val('');
        loadAgreements(1);
    });

    $('#agreementsOwner, #agreementsStatus, #agreementsDateFrom, #agreementsDateTo, #agreementsPerPage').on('change', function () {
        loadAgreements(1);
    });

    $(document).on('click', '[data-crm-pagination]', function (e) {
        e.preventDefault();
        const page = $(this).data('page');
        if (page) {
            loadAgreements(page);
        }
    });

    $(document).on('click', '[data-crm-action="delete"]', function () {
        const agreementId = $(this).data('id');
        const agreementName = $(this).data('name') || 'this agreement';

        Swal.fire({
            title: 'Delete Agreement? / समझौता हटाएँ?',
            text: `Are you sure you want to delete ${agreementName}? (क्या आप ${agreementName} को हटाना चाहते हैं?)`,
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
                title: 'Deleting Agreement... / समझौता हटाया जा रहा है...',
                text: 'Please wait. / कृपया प्रतीक्षा करें।',
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                didOpen: function () { Swal.showLoading(); }
            });

            $.ajax({
                url: @json(route('agreements.destroy', ['agreement' => ':id'])).replace(':id', agreementId),
                type: 'DELETE'
            }).done(function (response) {
                Swal.close();
                showToast(response.message || 'Agreement deleted successfully.', 'success');
                loadAgreements(currentPage);
            }).fail(function (xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Unable to Delete / हटाया नहीं जा सका',
                    text: xhr.responseJSON?.message || 'Unable to delete agreement. / समझौता हटाया नहीं जा सका।',
                    buttonsStyling: false,
                    confirmButtonText: 'OK / ठीक है',
                    customClass: { confirmButton: 'btn crm-primary-btn' }
                });
            });
        });
    });

    $(document).on('click', '[data-crm-action="status"]', function () {
        const agreementId = $(this).data('id');
        const targetStatus = $(this).data('status');
        const agreementName = $(this).data('name');

        $.ajax({
            url: @json(route('agreements.status', ['agreement' => ':id'])).replace(':id', agreementId),
            type: 'PATCH',
            data: { status: targetStatus },
            success: function (response) {
                showToast(response.message || 'Agreement status updated.', 'success');
                loadAgreements(currentPage);
            },
            error: function (xhr) {
                showToast(xhr.responseJSON?.message || 'Unable to update agreement status.', 'danger');
            }
        });
    });

    loadAgreements(1);
})(jQuery);
</script>
@endpush
