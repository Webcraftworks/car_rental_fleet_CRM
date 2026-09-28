@extends('layouts.app')

@section('title', 'Rentals & Bookings | Car Rental & Fleet CRM')

@section('content')
<div class="container-fluid">
    <div class="crm-module-header crm-animate-fade-up">
        <div>
            <h4 class="crm-page-title">Rentals & Bookings <span class="crm-hindi-translation">(किराये और बुकिंग)</span></h4>
            <p class="crm-page-subtitle">Manage customer bookings, vehicle dates and rental totals <span class="crm-hindi-translation">(ग्राहक बुकिंग, गाड़ी की तारीखें और किराये की राशि प्रबंधित करें)</span>.</p>
        </div>
        @can('permission', 'rentals.create')
            <a href="{{ route('rentals.create') }}" class="btn crm-primary-btn"><i class="bi bi-plus-lg me-1"></i>New Rental <span class="crm-hindi-translation">(नई बुकिंग)</span></a>
        @endcan
    </div>

    <div class="crm-card crm-users-card crm-animate-fade-up">
        <div class="crm-users-toolbar">
            <div class="crm-users-search">
                <div class="crm-search-box">
                    <i class="bi bi-search"></i>
                    <input type="text" id="rentalsSearch" class="form-control" placeholder="Search booking, customer, or vehicle... / बुकिंग, ग्राहक या गाड़ी खोजें..." autocomplete="off">
                    <button type="button" id="clearRentalsSearch" class="crm-search-clear d-none" aria-label="Clear search"><i class="bi bi-x"></i></button>
                </div>
            </div>
            <div class="crm-users-filters">
                <select id="rentalsStatus" class="form-select crm-filter-select" aria-label="Filter rentals by status">
                    <option value="">All Status (सभी स्थितियाँ)</option>
                    <option value="draft">Draft (मसौदा)</option>
                    <option value="confirmed">Confirmed (पुष्ट)</option>
                    <option value="ongoing">Ongoing (जारी)</option>
                    <option value="extended">Extended (बढ़ाया गया)</option>
                    <option value="completed">Completed (पूरा)</option>
                    <option value="cancelled">Cancelled (रद्द)</option>
                    <option value="overdue">Overdue (अतिदेय)</option>
                </select>
                <select id="rentalsPerPage" class="form-select crm-filter-select crm-per-page" aria-label="Rentals per page">
                    <option value="10">10</option><option value="25">25</option><option value="50">50</option>
                </select>
            </div>
        </div>

        <div id="rentalsLoading" class="crm-users-loading"><div class="crm-users-loading-spinner"><div class="spinner-border" role="status"><span class="visually-hidden">Loading... / लोड हो रहा है...</span></div></div><div class="crm-users-loading-text">Loading rentals... <span class="crm-hindi-translation">(बुकिंग लोड हो रही हैं...)</span></div></div>
        <div id="rentalsError" class="crm-users-error d-none">
            <div class="crm-state-icon crm-state-icon-danger"><i class="bi bi-exclamation-triangle"></i></div>
            <h6>Unable to load rentals <span class="crm-hindi-translation">(बुकिंग लोड नहीं हो सकीं)</span></h6>
            <p>Something went wrong while loading bookings <span class="crm-hindi-translation">(बुकिंग लोड करते समय समस्या हुई)</span>.</p>
            <button type="button" id="retryRentals" class="btn crm-secondary-btn"><i class="bi bi-arrow-clockwise me-1"></i>Try Again <span class="crm-hindi-translation">(फिर कोशिश करें)</span></button>
        </div>
        <div id="rentalsTableWrapper" class="d-none"></div>
        <div id="rentalsPaginationWrapper" class="d-none"></div>
    </div>
</div>

<div class="modal fade" id="deleteRentalModal" tabindex="-1" aria-labelledby="deleteRentalModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content crm-modal">
        <div class="modal-header"><div><h5 class="modal-title" id="deleteRentalModalLabel">Remove Rental <span class="crm-hindi-translation">(बुकिंग हटाएँ)</span></h5><p class="crm-modal-subtitle">Only draft or cancelled bookings can be removed <span class="crm-hindi-translation">(केवल मसौदा या रद्द बुकिंग हटाई जा सकती हैं)</span>.</p></div><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
        <div class="modal-body"><div class="crm-delete-warning"><div class="crm-delete-warning-icon"><i class="bi bi-exclamation-triangle"></i></div><div><div class="crm-delete-warning-title">Are you sure? <span class="crm-hindi-translation">(क्या आप निश्चित हैं?)</span></div><div class="crm-delete-warning-text" id="deleteRentalMessage"></div></div></div></div>
        <div class="modal-footer"><button type="button" class="btn crm-secondary-btn" data-bs-dismiss="modal">Cancel <span class="crm-hindi-translation">(रद्द करें)</span></button>@can('permission', 'rentals.delete')<button type="button" id="confirmDeleteRental" class="btn crm-danger-btn"><i class="bi bi-trash3 me-1"></i>Remove <span class="crm-hindi-translation">(हटाएँ)</span></button>@endcan</div>
    </div></div>
</div>
<div class="toast-container position-fixed bottom-0 end-0 p-3 crm-toast-container" id="crmToastContainer"></div>
@endsection

@push('scripts')
<script>
(function ($) {
    'use strict';
    const listUrl = @json(route('rentals.list'));
    const deleteUrlTemplate = @json(route('rentals.destroy', ['rental' => '__ID__']));
    const initialFilters = @json(request()->only(['status', 'schedule']));
    let currentPage = 1;
    let pendingDeleteId = null;
    let searchTimer = null;

    function escapeHtml(value) { return $('<div>').text(value ?? '').html(); }
    function showToast(message, type = 'success') {
        const container = $('#crmToastContainer');
        const toast = $(`<div class="toast align-items-center border-0" role="alert"><div class="d-flex"><div class="toast-body">${escapeHtml(message)}</div><button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button></div></div>`);
        container.append(toast);
        if (type === 'danger') toast.addClass('text-bg-danger');
        new bootstrap.Toast(toast[0], { delay: 3500 }).show();
        toast.on('hidden.bs.toast', function () { $(this).remove(); });
    }
    function showError() {
        $('#rentalsLoading, #rentalsTableWrapper, #rentalsPaginationWrapper').addClass('d-none');
        $('#rentalsError').removeClass('d-none');
    }
    function loadRentals(page = 1) {
        currentPage = page;
        $('#rentalsLoading').removeClass('d-none');
        $('#rentalsError, #rentalsTableWrapper, #rentalsPaginationWrapper').addClass('d-none');
        $.get(listUrl, { search: $('#rentalsSearch').val(), status: $('#rentalsStatus').val(), schedule: initialFilters.schedule || '', per_page: $('#rentalsPerPage').val(), page: page })
            .done(function (response) {
                if (!response.success) return showError();
                $('#rentalsTableWrapper').html(response.html).removeClass('d-none');
                $('#rentalsPaginationWrapper').html(response.pagination).removeClass('d-none');
                $('#rentalsLoading').addClass('d-none');
                document.querySelectorAll('#rentalsTableWrapper [data-bs-toggle="tooltip"]').forEach(function (element) {
                    if (!bootstrap.Tooltip.getInstance(element)) new bootstrap.Tooltip(element);
                });
            })
            .fail(function (xhr) { showError(); showToast(xhr.responseJSON?.message || 'Unable to load rentals. / बुकिंग लोड नहीं हो सकीं।', 'danger'); });
    }
    $('#rentalsSearch').on('input', function () {
        $('#clearRentalsSearch').toggleClass('d-none', !$(this).val());
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function () { loadRentals(1); }, 350);
    });
    $('#clearRentalsSearch').on('click', function () { $('#rentalsSearch').val(''); $(this).addClass('d-none'); loadRentals(1); });
    $('#rentalsStatus, #rentalsPerPage').on('change', function () { loadRentals(1); });
    $('#retryRentals').on('click', function () { loadRentals(currentPage); });
    $(document).on('click', '[data-rental-pagination]', function (event) {
        event.preventDefault();
        const item = $(this).closest('.page-item');
        if (item.hasClass('disabled') || item.hasClass('active')) return;
        loadRentals(Number($(this).data('page')));
    });
    $(document).on('click', '[data-rental-delete]', function () {
        pendingDeleteId = $(this).data('id');
        $('#deleteRentalMessage').text('Remove draft/cancelled booking ' + $(this).data('number') + '?');
        bootstrap.Modal.getOrCreateInstance(document.getElementById('deleteRentalModal')).show();
    });
    $('#confirmDeleteRental').on('click', function () {
        if (!pendingDeleteId) return;
        $.ajax({ url: deleteUrlTemplate.replace('__ID__', pendingDeleteId), type: 'DELETE' })
            .done(function (response) { bootstrap.Modal.getOrCreateInstance(document.getElementById('deleteRentalModal')).hide(); showToast(response.message || 'Rental removed. / बुकिंग हटा दी गई।'); loadRentals(currentPage); })
            .fail(function (xhr) { showToast(xhr.responseJSON?.message || 'Unable to remove rental. / बुकिंग नहीं हटाई जा सकी।', 'danger'); });
    });
    $(function () {
        if (initialFilters.status) $('#rentalsStatus').val(initialFilters.status);
        loadRentals();
    });
})(jQuery);
</script>
@endpush
