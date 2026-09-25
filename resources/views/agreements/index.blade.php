@extends('layouts.app')

@section('title', 'Owner Agreements | Car Rental & Fleet CRM')

@section('content')
<div class="container-fluid">
    <div class="crm-module-header crm-animate-fade-up">
        <div>
            <h4 class="crm-page-title">Owner Agreements</h4>
            <p class="crm-page-subtitle">
                Manage owner agreements, renewals, compliance and expiry tracking.
            </p>
        </div>

        @can('permission', 'agreements.create')
            <a href="{{ route('agreements.create') }}" class="btn crm-primary-btn">
                <i class="bi bi-plus-lg me-1"></i>
                Add Agreement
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
                        <option value="{{ $owner->id }}">{{ $owner->name }}</option>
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

                <input type="date" id="agreementsDateFrom" class="form-control crm-filter-select" placeholder="Start date">
                <input type="date" id="agreementsDateTo" class="form-control crm-filter-select" placeholder="End date">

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
            <h6>Unable to load agreements</h6>
            <p>Something went wrong while loading the agreements.</p>
            <button type="button" id="retryAgreements" class="btn crm-secondary-btn">
                <i class="bi bi-arrow-clockwise me-1"></i>
                Try Again
            </button>
        </div>

        <div id="agreementsTableWrapper" class="d-none">
            <div class="table-responsive">
                <table class="table crm-users-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Agreement</th>
                            <th>Owner</th>
                            <th>Vehicle</th>
                            <th>Dates</th>
                            <th>Rent</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="agreementsTableBody"></tbody>
                </table>
            </div>
        </div>

        <div id="agreementsPaginationWrapper" class="d-none"></div>
    </div>
</div>

<div class="modal fade" id="deleteAgreementModal" tabindex="-1" aria-labelledby="deleteAgreementModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content crm-modal">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title" id="deleteAgreementModalLabel">Delete Agreement</h5>
                    <p class="crm-modal-subtitle">This action cannot be undone.</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="crm-delete-warning">
                    <div class="crm-delete-warning-icon">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>
                    <div>
                        <div class="crm-delete-warning-title">Are you sure?</div>
                        <div class="crm-delete-warning-text" id="deleteAgreementMessage">You are about to delete this agreement.</div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn crm-secondary-btn" data-bs-dismiss="modal">Cancel</button>
                @can('permission', 'agreements.delete')
                    <button type="button" id="confirmDeleteAgreement" class="btn crm-danger-btn">
                        <i class="bi bi-trash3 me-1"></i>
                        Delete Agreement
                    </button>
                @endcan
            </div>
        </div>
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
    let deleteAgreementId = null;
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
        deleteAgreementId = $(this).data('id');
        const agreementName = $(this).data('name') || 'this agreement';
        $('#deleteAgreementMessage').text('You are about to delete ' + agreementName + '.');
        new bootstrap.Modal(document.getElementById('deleteAgreementModal')).show();
    });

    $(document).on('click', '[data-crm-action="status"]', function () {
        const agreementId = $(this).data('id');
        const targetStatus = $(this).data('status');
        const agreementName = $(this).data('name');

        $.ajax({
            url: @json(route('agreements.status', ['agreement' => ':id']))).replace(':id', agreementId),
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

    $('#confirmDeleteAgreement').on('click', function () {
        if (!deleteAgreementId) {
            return;
        }

        $.ajax({
            url: @json(route('agreements.destroy', ['agreement' => ':id']))).replace(':id', deleteAgreementId),
            type: 'DELETE',
            success: function (response) {
                showToast(response.message || 'Agreement deleted successfully.', 'success');
                $('#deleteAgreementModal').modal('hide');
                loadAgreements(currentPage);
            },
            error: function (xhr) {
                showToast(xhr.responseJSON?.message || 'Unable to delete agreement.', 'danger');
            }
        });
    });

    loadAgreements(1);
})(jQuery);
</script>
@endpush
