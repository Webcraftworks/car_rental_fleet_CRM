@extends('layouts.app')

@section('title', 'Users | Car Rental & Fleet CRM')

@section('content')

<div class="container-fluid">

    {{-- Page Header --}}
    <div class="crm-module-header crm-animate-fade-up">

        <div>
            <h4 class="crm-page-title">Users <span class="crm-hindi-translation">(उपयोगकर्ता)</span></h4>

            <p class="crm-page-subtitle">
                Manage CRM users and their access. <span class="crm-hindi-translation">(CRM उपयोगकर्ताओं और उनकी पहुँच का प्रबंधन करें।)</span>
            </p>
        </div>

        @can('permission', 'users.create')
            <a
                href="{{ route('users.create') }}"
                class="btn crm-primary-btn"
            >
                <i class="bi bi-plus-lg me-1"></i>
                Add User <span class="crm-hindi-translation">(उपयोगकर्ता जोड़ें)</span>
            </a>
        @endcan

    </div>


    {{-- Users Card --}}
    <div class="crm-card crm-users-card crm-animate-fade-up">

        {{-- Toolbar --}}
        <div class="crm-users-toolbar">

            {{-- Search --}}
            <div class="crm-users-search">

                <div class="crm-search-box">

                    <i class="bi bi-search"></i>

                    <input
                        type="text"
                        id="usersSearch"
                        class="form-control"
                        placeholder="Search by name, email or role... / नाम, ईमेल या भूमिका से खोजें..."
                        autocomplete="off"
                    >

                    <button
                        type="button"
                        id="clearUsersSearch"
                        class="crm-search-clear d-none"
                        aria-label="Clear search / खोज साफ़ करें"
                    >
                        <i class="bi bi-x"></i>
                    </button>

                </div>

            </div>


            {{-- Filters --}}
            <div class="crm-users-filters">

                <select
                    id="usersStatus"
                    class="form-select crm-filter-select"
                >
                    <option value="">All Status (सभी स्थितियाँ)</option>

                    <option value="active">
                        Active (सक्रिय)
                    </option>

                    <option value="inactive">
                        Inactive (निष्क्रिय)
                    </option>
                </select>


                <select
                    id="usersRole"
                    class="form-select crm-filter-select"
                >
                    <option value="">
                        All Roles (सभी भूमिकाएँ)
                    </option>

                    @foreach($roles as $role)

                        <option value="{{ $role->id }}">
                            {{ $role->name }}
                        </option>

                    @endforeach

                </select>


                <select
                    id="usersPerPage"
                    class="form-select crm-filter-select crm-per-page"
                >
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                </select>

            </div>

        </div>


        {{-- AJAX Loading --}}
        <div
            id="usersLoading"
            class="crm-users-loading"
        >

            <div class="crm-users-loading-spinner">

                <div
                    class="spinner-border"
                    role="status"
                >
                    <span class="visually-hidden">
                        Loading... / लोड हो रहा है...
                    </span>
                </div>

            </div>

            <div class="crm-users-loading-text">
                Loading users... <span class="crm-hindi-translation">(उपयोगकर्ता लोड हो रहे हैं...)</span>
            </div>

        </div>


        {{-- AJAX Error --}}
        <div
            id="usersError"
            class="crm-users-error d-none"
        >

            <div class="crm-state-icon crm-state-icon-danger">
                <i class="bi bi-exclamation-triangle"></i>
            </div>

            <h6>
                Unable to load users <span class="crm-hindi-translation">(उपयोगकर्ता लोड नहीं हो सके)</span>
            </h6>

            <p>
                Something went wrong while loading the users. <span class="crm-hindi-translation">(उपयोगकर्ता लोड करते समय समस्या हुई।)</span>
            </p>

            <button
                type="button"
                id="retryUsers"
                class="btn crm-secondary-btn"
            >
                <i class="bi bi-arrow-clockwise me-1"></i>
                Try Again <span class="crm-hindi-translation">(फिर कोशिश करें)</span>
            </button>

        </div>


        {{-- Users Table --}}
        <div
            id="usersTableWrapper"
            class="d-none"
        >

            <div class="table-responsive">

                <table class="table crm-users-table align-middle mb-0">

                    <thead>

                        <tr>

                            <th>
                                User <span class="crm-hindi-translation">(उपयोगकर्ता)</span>
                            </th>

                            <th>
                                Email <span class="crm-hindi-translation">(ईमेल)</span>
                            </th>

                            <th>
                                Role <span class="crm-hindi-translation">(भूमिका)</span>
                            </th>

                            <th>
                                Status <span class="crm-hindi-translation">(स्थिति)</span>
                            </th>

                            <th>
                                Created <span class="crm-hindi-translation">(बनाया गया)</span>
                            </th>

                            <th class="text-end">
                                Actions <span class="crm-hindi-translation">(कार्रवाई)</span>
                            </th>

                        </tr>

                    </thead>

                    <tbody id="usersTableBody">

                        {{-- AJAX content --}}

                    </tbody>

                </table>

            </div>

        </div>


        {{-- Pagination --}}
        <div
            id="usersPaginationWrapper"
            class="d-none"
        >
            {{-- AJAX pagination --}}
        </div>

    </div>

</div>


{{-- Delete Confirmation Modal --}}
<div
    class="modal fade"
    id="deleteUserModal"
    tabindex="-1"
    aria-labelledby="deleteUserModalLabel"
    aria-hidden="true"
>

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content crm-modal">

            <div class="modal-header">

                <div>

                    <h5
                        class="modal-title"
                        id="deleteUserModalLabel"
                    >
                        Delete User <span class="crm-hindi-translation">(उपयोगकर्ता हटाएँ)</span>
                    </h5>

                    <p class="crm-modal-subtitle">
                        This action cannot be undone. <span class="crm-hindi-translation">(यह कार्रवाई वापस नहीं की जा सकती।)</span>
                    </p>

                </div>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Close"
                ></button>

            </div>


            <div class="modal-body">

                <div class="crm-delete-warning">

                    <div class="crm-delete-warning-icon">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>

                    <div>

                        <div class="crm-delete-warning-title">
                            Are you sure? <span class="crm-hindi-translation">(क्या आप निश्चित हैं?)</span>
                        </div>

                        <div
                            class="crm-delete-warning-text"
                            id="deleteUserMessage"
                        >
                            You are about to delete this user. <span class="crm-hindi-translation">(आप इस उपयोगकर्ता को हटाने वाले हैं।)</span>
                        </div>

                    </div>

                </div>

            </div>


            <div class="modal-footer">

                <button
                    type="button"
                    class="btn crm-secondary-btn"
                    data-bs-dismiss="modal"
                >
                    Cancel <span class="crm-hindi-translation">(रद्द करें)</span>
                </button>

                @can('permission', 'users.delete')

                    <button
                        type="button"
                        id="confirmDeleteUser"
                        class="btn crm-danger-btn"
                    >
                        <i class="bi bi-trash3 me-1"></i>
                        Delete User <span class="crm-hindi-translation">(उपयोगकर्ता हटाएँ)</span>
                    </button>

                @endcan

            </div>

        </div>

    </div>

</div>


{{-- Common Toast Container --}}
<div
    class="toast-container position-fixed bottom-0 end-0 p-3 crm-toast-container"
    id="crmToastContainer"
></div>

@push('scripts')
{{-- Users AJAX Configuration --}}
<script>
(function ($) {
    'use strict';

    let currentPage = 1;
    let deleteUserId = null;
    let searchTimer = null;

    const listUrl = @json(route('users.list'));

    const userRoutes = {
        delete: @json(url('/users')),
        status: @json(url('/users'))
    };

    const userHindiMessages = {
        'Unable to load users.': 'उपयोगकर्ता लोड नहीं हो सके।',
        'User deleted successfully.': 'उपयोगकर्ता सफलतापूर्वक हटा दिया गया।',
        'Unable to delete user.': 'उपयोगकर्ता हटाया नहीं जा सका।',
        'User status updated successfully.': 'उपयोगकर्ता की स्थिति अपडेट हो गई।',
        'Unable to update user status.': 'उपयोगकर्ता की स्थिति अपडेट नहीं हो सकी।'
    };

    /*
    |--------------------------------------------------------------------------
    | CSRF
    |--------------------------------------------------------------------------
    */

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'Accept': 'application/json'
        }
    });

    /*
    |--------------------------------------------------------------------------
    | Load Users
    |--------------------------------------------------------------------------
    */

    function loadUsers(page = 1) {

        currentPage = page;

        $('#usersLoading').removeClass('d-none');
        $('#usersError').addClass('d-none');

        $('#usersTableWrapper').addClass('d-none');
        $('#usersPaginationWrapper').addClass('d-none');

        $.ajax({
            url: listUrl,
            type: 'GET',

            data: {
                search: $('#usersSearch').val(),
                status: $('#usersStatus').val(),
                role_id: $('#usersRole').val(),
                per_page: $('#usersPerPage').val(),
                page: page
            },

            success: function (response) {

                if (!response.success) {
                    showUsersError();
                    return;
                }

                $('#usersTableWrapper')
                    .html(response.html)
                    .removeClass('d-none');

                $('#usersPaginationWrapper')
                    .html(response.pagination)
                    .removeClass('d-none');

                $('#usersLoading').addClass('d-none');

                initTooltips();
            },

            error: function (xhr) {

                console.error(xhr);

                showUsersError();

                showToast(
                    xhr.responseJSON?.message ||
                    'Unable to load users.',
                    'danger'
                );
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Error
    |--------------------------------------------------------------------------
    */

    function showUsersError() {

        $('#usersLoading').addClass('d-none');

        $('#usersTableWrapper').addClass('d-none');
        $('#usersPaginationWrapper').addClass('d-none');

        $('#usersError').removeClass('d-none');
    }

    /*
    |--------------------------------------------------------------------------
    | Tooltips
    |--------------------------------------------------------------------------
    */

    function initTooltips() {

        document
            .querySelectorAll('[data-bs-toggle="tooltip"]')
            .forEach(function (element) {

                if (!bootstrap.Tooltip.getInstance(element)) {
                    new bootstrap.Tooltip(element);
                }

            });
    }

    /*
    |--------------------------------------------------------------------------
    | Toast
    |--------------------------------------------------------------------------
    */

    function showToast(message, type = 'success') {

        const icon = {
            success: 'bi-check-circle',
            danger: 'bi-x-circle',
            warning: 'bi-exclamation-triangle',
            info: 'bi-info-circle'
        };

        let container = $('#crmToastContainer');

        if (!container.length) {

            $('body').append(`
                <div id="crmToastContainer"
                     class="toast-container position-fixed top-0 end-0 p-3">
                </div>
            `);

            container = $('#crmToastContainer');
        }

        const toastHtml = `
            <div class="toast align-items-center border-0"
                 role="alert">

                <div class="d-flex">

                    <div class="toast-body">
                        <i class="bi ${icon[type] || icon.info} me-2"></i>
                        ${escapeHtml(message)}${userHindiMessages[message] ? ` <span class="crm-hindi-translation">(${userHindiMessages[message]})</span>` : ''}
                    </div>

                    <button type="button"
                            class="btn-close me-2 m-auto"
                            data-bs-dismiss="toast">
                    </button>

                </div>
            </div>
        `;

        const toastElement = $(toastHtml);

        container.append(toastElement);

        const toast = new bootstrap.Toast(
            toastElement[0],
            {
                delay: 3500
            }
        );

        toast.show();

        toastElement.on('hidden.bs.toast', function () {
            $(this).remove();
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Escape HTML
    |--------------------------------------------------------------------------
    */

    function escapeHtml(value) {

        return $('<div>')
            .text(value ?? '')
            .html();
    }

    /*
    |--------------------------------------------------------------------------
    | Search
    |--------------------------------------------------------------------------
    */

    $('#usersSearch').on('input', function () {

        clearTimeout(searchTimer);

        searchTimer = setTimeout(function () {

            loadUsers(1);

        }, 400);
    });

    /*
    |--------------------------------------------------------------------------
    | Clear Search
    |--------------------------------------------------------------------------
    */

    $('#clearUsersSearch').on('click', function () {

        $('#usersSearch').val('');

        loadUsers(1);
    });

    /*
    |--------------------------------------------------------------------------
    | Filters
    |--------------------------------------------------------------------------
    */

    $('#usersStatus, #usersRole, #usersPerPage')
        .on('change', function () {

            loadUsers(1);

        });

    /*
    |--------------------------------------------------------------------------
    | Pagination
    |--------------------------------------------------------------------------
    */

    $(document).on(
        'click',
        '[data-crm-pagination]',
        function (e) {

            e.preventDefault();

            const $button = $(this);

            if (
                $button.closest('.page-item').hasClass('disabled') ||
                $button.closest('.page-item').hasClass('active')
            ) {
                return;
            }

            const page = parseInt(
                $button.data('page'),
                10
            );

            if (!page || page < 1) {
                return;
            }

            loadUsers(page);
        }
    );

    /*
    |--------------------------------------------------------------------------
    | Retry
    |--------------------------------------------------------------------------
    */

    $('#retryUsers').on('click', function () {

        loadUsers(currentPage);

    });

    /*
    |--------------------------------------------------------------------------
    | Delete User
    |--------------------------------------------------------------------------
    */

    $(document).on(
        'click',
        '[data-crm-action="delete"]',
        function () {

            const $button = $(this);
            const userId = $button.data('id');
            const name = $button.data('name');

            Swal.fire({
                title: 'Delete User?',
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
                if (!result.isConfirmed) {
                    return;
                }

                $button.prop('disabled', true);

                $.ajax({
                    url: `${userRoutes.delete}/${userId}`,
                    type: 'DELETE',
                    success: function (response) {
                        if (response.success) {
                            showToast(
                                response.message ||
                                'User deleted successfully.'
                            );

                            loadUsers(currentPage);
                        } else {
                            showToast(
                                response.message ||
                                'Unable to delete user.',
                                'danger'
                            );
                        }
                    },
                    error: function (xhr) {
                        showToast(
                            xhr.responseJSON?.message ||
                            'Unable to delete user.',
                            'danger'
                        );
                    },
                    complete: function () {
                        $button.prop('disabled', false);
                    }
                });
            });
        }
    );

    /*
    |--------------------------------------------------------------------------
    | Change Status
    |--------------------------------------------------------------------------
    */

    $(document).on(
        'click',
        '[data-crm-action="status"]',
        function () {

            const $button = $(this);

            const userId = $button.data('id');
            const status = $button.data('status');
            const name = $button.data('name');
            const isActivating = status === 'active';
            const action = isActivating ? 'activate' : 'deactivate';

            Swal.fire({
                title: isActivating
                    ? 'Activate User? / उपयोगकर्ता सक्रिय करें?'
                    : 'Deactivate User? / उपयोगकर्ता निष्क्रिय करें?',
                text: `Are you sure you want to ${action} ${name}? (क्या आप ${name} को ${isActivating ? 'सक्रिय' : 'निष्क्रिय'} करना चाहते हैं?)`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: isActivating
                    ? 'Yes, Activate / हाँ, सक्रिय करें'
                    : 'Yes, Deactivate / हाँ, निष्क्रिय करें',
                cancelButtonText: 'Cancel / रद्द करें',
                reverseButtons: true,
                buttonsStyling: false,
                customClass: {
                    confirmButton: 'btn crm-primary-btn ms-2',
                    cancelButton: 'btn crm-secondary-btn'
                }
            }).then(function (result) {
                if (!result.isConfirmed) {
                    return;
                }

                $button
                    .prop('disabled', true)
                    .addClass('opacity-50');

                $.ajax({
                    url: `${userRoutes.status}/${userId}/status`,
                    type: 'PATCH',
                    data: {
                        status: status
                    },
                    success: function (response) {
                        if (response.success) {
                            showToast(
                                response.message ||
                                'User status updated successfully.'
                            );

                            loadUsers(currentPage);
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Unable to Update / अपडेट नहीं हो सका',
                                text: response.message || 'Unable to update user status. / उपयोगकर्ता की स्थिति अपडेट नहीं हो सकी।'
                            });
                        }
                    },
                    error: function (xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error / त्रुटि',
                            text: xhr.responseJSON?.message || 'Unable to update user status. / उपयोगकर्ता की स्थिति अपडेट नहीं हो सकी।'
                        });
                    },
                    complete: function () {
                        $button
                            .prop('disabled', false)
                            .removeClass('opacity-50');
                    }
                });
            });
        }
    );

    /*
    |--------------------------------------------------------------------------
    | Initial Load
    |--------------------------------------------------------------------------
    */

    $(document).ready(function () {

        initTooltips();

        loadUsers(1);

    });

})(jQuery);
</script>
@endpush
@endsection
