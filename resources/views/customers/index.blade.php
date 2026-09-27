@extends('layouts.app')

@section('title', 'Customers | Car Rental & Fleet CRM')

@section('content')
<div class="container-fluid">
    <div class="crm-module-header crm-animate-fade-up">
        <div>
            <h4 class="crm-page-title">Customers <span class="crm-hindi-translation">(ग्राहक)</span></h4>
            <p class="crm-page-subtitle">Customer contact, licence and KYC records <span class="crm-hindi-translation">(ग्राहक संपर्क, ड्राइविंग लाइसेंस और KYC रिकॉर्ड)</span>.</p>
        </div>
        @can('permission', 'customers.create')
            <a href="{{ route('customers.create') }}" class="btn crm-primary-btn"><i class="bi bi-plus-lg me-1"></i>Add Customer <span class="crm-hindi-translation">(ग्राहक जोड़ें)</span></a>
        @endcan
    </div>

    <div class="crm-card crm-users-card crm-animate-fade-up">
        <div class="crm-users-toolbar">
            <div class="crm-users-search">
                <div class="crm-search-box">
                    <i class="bi bi-search"></i>
                    <input type="text" id="customersSearch" class="form-control" placeholder="Search name, phone, email or licence..." autocomplete="off">
                    <button type="button" id="clearCustomersSearch" class="crm-search-clear d-none" aria-label="Clear search"><i class="bi bi-x"></i></button>
                </div>
            </div>
            <div class="crm-users-filters">
                <select id="customersStatus" class="form-select crm-filter-select" aria-label="Filter customers by status">
                    <option value="">All Status</option>
                    <option value="active">Active</option>
                    <option value="blocked">Blocked</option>
                    <option value="inactive">Inactive</option>
                </select>
                <select id="customersPerPage" class="form-select crm-filter-select crm-per-page" aria-label="Customers per page">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                </select>
            </div>
        </div>

        <div id="customersLoading" class="crm-users-loading">
            <div class="crm-users-loading-spinner"><div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div></div>
            <div class="crm-users-loading-text">Loading customers...</div>
        </div>
        <div id="customersError" class="crm-users-error d-none">
            <div class="crm-state-icon crm-state-icon-danger"><i class="bi bi-exclamation-triangle"></i></div>
            <h6>Unable to load customers <span class="crm-hindi-translation">(ग्राहकों की सूची लोड नहीं हो सकी)</span></h6>
            <p>Something went wrong while loading customers <span class="crm-hindi-translation">(ग्राहकों की जानकारी लोड करते समय समस्या हुई)</span>.</p>
            <button type="button" id="retryCustomers" class="btn crm-secondary-btn"><i class="bi bi-arrow-clockwise me-1"></i>Try Again <span class="crm-hindi-translation">(फिर कोशिश करें)</span></button>
        </div>
        <div id="customersTableWrapper" class="d-none"></div>
        <div id="customersPaginationWrapper" class="d-none"></div>
    </div>
</div>

<div class="toast-container position-fixed bottom-0 end-0 p-3 crm-toast-container" id="crmToastContainer"></div>
@endsection

@push('scripts')
<script>
(function ($) {
    'use strict';

    const listUrl = @json(route('customers.list'));
    const deleteUrlTemplate = @json(route('customers.destroy', ['customer' => '__ID__']));
    let currentPage = 1;
    let searchTimer = null;

    function escapeHtml(value) {
        return $('<div>').text(value ?? '').html();
    }

    function showToast(message, type = 'success') {
        const container = $('#crmToastContainer');
        const toast = $(`<div class="toast align-items-center border-0" role="alert"><div class="d-flex"><div class="toast-body">${escapeHtml(message)}</div><button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button></div></div>`);
        container.append(toast);
        const instance = new bootstrap.Toast(toast[0], { delay: 3500 });
        toast.addClass(type === 'danger' ? 'text-bg-danger' : 'text-bg-success');
        instance.show();
        toast.on('hidden.bs.toast', function () { $(this).remove(); });
    }

    function showError() {
        $('#customersLoading, #customersTableWrapper, #customersPaginationWrapper').addClass('d-none');
        $('#customersError').removeClass('d-none');
    }

    function initTooltips() {
        document.querySelectorAll('#customersTableWrapper [data-bs-toggle="tooltip"]').forEach(function (element) {
            if (!bootstrap.Tooltip.getInstance(element)) {
                new bootstrap.Tooltip(element);
            }
        });
    }

    function loadCustomers(page = 1) {
        currentPage = page;
        $('#customersLoading').removeClass('d-none');
        $('#customersError, #customersTableWrapper, #customersPaginationWrapper').addClass('d-none');

        $.get(listUrl, {
            search: $('#customersSearch').val(),
            status: $('#customersStatus').val(),
            per_page: $('#customersPerPage').val(),
            page: page
        }).done(function (response) {
            if (!response.success) {
                showError();
                return;
            }
            $('#customersTableWrapper').html(response.html).removeClass('d-none');
            $('#customersPaginationWrapper').html(response.pagination).removeClass('d-none');
            $('#customersLoading').addClass('d-none');
            initTooltips();
        }).fail(function (xhr) {
            showError();
            showToast(xhr.responseJSON?.message || 'Unable to load customers.', 'danger');
        });
    }

    $('#customersSearch').on('input', function () {
        $('#clearCustomersSearch').toggleClass('d-none', !$(this).val());
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function () { loadCustomers(1); }, 350);
    });
    $('#clearCustomersSearch').on('click', function () { $('#customersSearch').val(''); $(this).addClass('d-none'); loadCustomers(1); });
    $('#customersStatus, #customersPerPage').on('change', function () { loadCustomers(1); });
    $('#retryCustomers').on('click', function () { loadCustomers(currentPage); });

    $(document).on('click', '[data-customer-pagination]', function (event) {
        event.preventDefault();
        const item = $(this).closest('.page-item');
        if (item.hasClass('disabled') || item.hasClass('active')) return;
        loadCustomers(Number($(this).data('page')));
    });

    $(document).on('click', '[data-customer-delete]', function () {
        const customerId = $(this).data('id');
        const name = $(this).data('name');

        Swal.fire({
            title: 'Delete Customer? / ग्राहक हटाएँ?',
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
                title: 'Deleting Customer... / ग्राहक हटाया जा रहा है...',
                text: 'Please wait. / कृपया प्रतीक्षा करें।',
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                didOpen: function () { Swal.showLoading(); }
            });

            $.ajax({ url: deleteUrlTemplate.replace('__ID__', customerId), type: 'DELETE' })
                .done(function (response) {
                    Swal.close();
                    showToast(response.message || 'Customer deleted successfully.');
                    loadCustomers(currentPage);
                })
                .fail(function (xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Unable to Delete / हटाया नहीं जा सका',
                        text: xhr.responseJSON?.message || 'Unable to delete customer. / ग्राहक हटाया नहीं जा सका।',
                        buttonsStyling: false,
                        confirmButtonText: 'OK / ठीक है',
                        customClass: { confirmButton: 'btn crm-primary-btn' }
                    });
                });
        });
    });

    $(function () { loadCustomers(); });
})(jQuery);
</script>
@endpush