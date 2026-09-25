@extends('layouts.app')

@section('title', $isEdit ? 'Edit User' : 'Add User')

@section('content')

@php
    $isEdit = $isEdit ?? false;
    $user = $user ?? null;
@endphp

<div class="crm-form-page">

    {{-- Page Header --}}
    <div class="crm-module-header mb-4">

        <div>
            <h1 class="crm-page-title">
                {{ $isEdit ? 'Edit User' : 'Add User' }}
            </h1>

            <p class="crm-page-subtitle">
                {{ $isEdit
                    ? 'Update user information and account settings.'
                    : 'Create a new user account and assign a role.'
                }}
            </p>
        </div>

        <a href="{{ route('users.index') }}"
           class="btn crm-secondary-btn">

            <i class="bi bi-arrow-left me-1"></i>

            Back to Users

        </a>

    </div>


    {{-- Form Card --}}
    <div class="card crm-form-card">

        <div class="card-body">

            @if($errors->any())
                <div class="alert alert-danger crm-alert mb-4" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    Please fix the highlighted fields and try again.
                </div>
            @endif

            <form id="userForm"
                  method="POST"
                  action="{{ $isEdit
                      ? route('users.update', $user)
                      : route('users.store')
                  }}"
                  novalidate>

                @csrf

                @if($isEdit)
                    @method('PUT')
                @endif


                {{-- =====================================================
                     BASIC INFORMATION
                ====================================================== --}}

                <div class="crm-form-section">

                    <div class="crm-form-section-header">

                        <div class="crm-form-section-icon">
                            <i class="bi bi-person"></i>
                        </div>

                        <div>
                            <h5>Basic Information</h5>

                            <p>
                                Enter the user's basic account information.
                            </p>
                        </div>

                    </div>


                    <div class="row g-4">

                        {{-- Name --}}
                        <div class="col-md-6">

                            <label for="name"
                                   class="form-label crm-form-label">

                                Name

                                <span class="text-danger">*</span>

                            </label>

                            <input type="text"
                                   id="name"
                                   name="name"
                                   class="form-control crm-form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $user?->name) }}"
                                   placeholder="Enter full name"
                                   maxlength="255"
                                   autocomplete="name">

                            <div class="invalid-feedback d-block"
                                 id="error-name">
                                @error('name') {{ $message }} @enderror
                            </div>

                        </div>


                        {{-- Email --}}
                        <div class="col-md-6">

                            <label for="email"
                                   class="form-label crm-form-label">

                                Email

                                <span class="text-danger">*</span>

                            </label>

                            <input type="email"
                                   id="email"
                                   name="email"
                                   class="form-control crm-form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email', $user?->email) }}"
                                   placeholder="Enter email address"
                                   maxlength="255"
                                   autocomplete="email">

                            <div class="invalid-feedback d-block"
                                 id="error-email">
                                @error('email') {{ $message }} @enderror
                            </div>

                        </div>

                    </div>

                </div>


                {{-- =====================================================
                     ACCOUNT INFORMATION
                ====================================================== --}}

                <div class="crm-form-section">

                    <div class="crm-form-section-header">

                        <div class="crm-form-section-icon">
                            <i class="bi bi-shield-lock"></i>
                        </div>

                        <div>
                            <h5>Account Information</h5>

                            <p>
                                Configure password, role and account status.
                            </p>
                        </div>

                    </div>


                    <div class="row g-4">

                        {{-- Password --}}
                        <div class="col-md-6">

                            <label for="password"
                                   class="form-label crm-form-label">

                                Password

                                @if(!$isEdit)
                                    <span class="text-danger">*</span>
                                @endif

                            </label>


                            <div class="crm-password-field">

                                <input type="password"
                                       id="password"
                                       name="password"
                                       class="form-control crm-form-control @error('password') is-invalid @enderror"
                                       placeholder="{{ $isEdit
                                           ? 'Leave blank to keep current password'
                                           : 'Enter password'
                                       }}"
                                       autocomplete="new-password">


                                <button type="button"
                                        class="crm-password-toggle"
                                        data-password-target="password"
                                        tabindex="-1">

                                    <i class="bi bi-eye"></i>

                                </button>

                            </div>


                            <div class="form-text">

                                @if($isEdit)

                                    Leave blank if you do not want to
                                    change the password.

                                @else

                                    Password must be at least 8 characters.

                                @endif

                            </div>


                            <div class="invalid-feedback d-block"
                                 id="error-password">
                                @error('password') {{ $message }} @enderror
                            </div>

                        </div>


                        {{-- Role --}}
                        <div class="col-md-6">

                            <label for="role_id"
                                   class="form-label crm-form-label">

                                Role

                                <span class="text-danger">*</span>

                            </label>


                            <select id="role_id"
                                    name="role_id"
                                    class="form-select crm-form-control @error('role_id') is-invalid @enderror">

                                <option value="">
                                    Select Role
                                </option>


                                @foreach($roles as $role)

                                    <option value="{{ $role->id }}"
                                        {{ (string) old(
                                            'role_id',
                                            $user?->roles?->first()?->id
                                        ) === (string) $role->id
                                            ? 'selected'
                                            : ''
                                        }}>

                                        {{ $role->name }}

                                    </option>

                                @endforeach

                            </select>


                            <div class="invalid-feedback d-block"
                                 id="error-role_id">
                                @error('role_id') {{ $message }} @enderror
                            </div>

                        </div>


                        {{-- Status --}}
                        <div class="col-md-6">

                            <label for="status"
                                   class="form-label crm-form-label">

                                Status

                                <span class="text-danger">*</span>

                            </label>


                            <select id="status"
                                    name="status"
                                    class="form-select crm-form-control @error('status') is-invalid @enderror">

                                <option value="active"
                                    {{ old(
                                        'status',
                                        $user?->status ?? 'active'
                                    ) === 'active'
                                        ? 'selected'
                                        : ''
                                    }}>

                                    Active

                                </option>


                                <option value="inactive"
                                    {{ old(
                                        'status',
                                        $user?->status
                                    ) === 'inactive'
                                        ? 'selected'
                                        : ''
                                    }}>

                                    Inactive

                                </option>

                            </select>


                            <div class="invalid-feedback d-block"
                                 id="error-status">
                                @error('status') {{ $message }} @enderror
                            </div>

                        </div>

                    </div>

                </div>


                {{-- =====================================================
                     FORM ACTIONS
                ====================================================== --}}

                <div class="crm-form-actions">

                    <a href="{{ route('users.index') }}"
                       class="btn crm-secondary-btn">

                        Cancel

                    </a>


                    <button type="submit"
                            id="saveUserBtn"
                            class="btn crm-primary-btn">

                        <span class="crm-save-text">

                            <i class="bi bi-check2-circle me-1"></i>

                            {{ $isEdit ? 'Update User' : 'Create User' }}

                        </span>


                        <span class="crm-save-loading d-none">

                            <span class="spinner-border spinner-border-sm me-1"></span>

                            Saving...

                        </span>

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection


@push('scripts')

<script>
$(function () {

    'use strict';

    let currentPage = 1;
    let searchTimer = null;

    const listUrl = @json(route('users.list'));

    const userRoutes = {
        delete: @json(url('/users')),
        status: @json(url('/users'))
    };


    /* =========================================================
       CSRF
    ========================================================= */

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'Accept': 'application/json'
        }
    });


    /* =========================================================
       LOAD USERS
    ========================================================= */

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


    /* =========================================================
       ERROR STATE
    ========================================================= */

    function showUsersError() {

        $('#usersLoading').addClass('d-none');

        $('#usersTableWrapper').addClass('d-none');

        $('#usersPaginationWrapper').addClass('d-none');

        $('#usersError').removeClass('d-none');
    }


    /* =========================================================
       BOOTSTRAP TOOLTIPS
    ========================================================= */

    function initTooltips() {

        document
            .querySelectorAll('[data-bs-toggle="tooltip"]')
            .forEach(function (element) {

                if (!bootstrap.Tooltip.getInstance(element)) {

                    new bootstrap.Tooltip(element);

                }

            });
    }


    /* =========================================================
       TOAST
    ========================================================= */

    function showToast(message, type = 'success') {

        let container = $('#crmToastContainer');

        if (!container.length) {

            $('body').append(`
                <div id="crmToastContainer"
                     class="toast-container position-fixed top-0 end-0 p-3">
                </div>
            `);

            container = $('#crmToastContainer');
        }

        const icon = type === 'danger'
            ? 'bi-x-circle'
            : 'bi-check-circle';

        const html = `
            <div class="toast align-items-center border-0"
                 role="alert"
                 aria-live="assertive"
                 aria-atomic="true">

                <div class="d-flex">

                    <div class="toast-body">
                        <i class="bi ${icon} me-2"></i>
                        ${escapeHtml(message)}
                    </div>

                    <button type="button"
                            class="btn-close me-2 m-auto"
                            data-bs-dismiss="toast">
                    </button>

                </div>

            </div>
        `;

        const element = $(html);

        container.append(element);

        const toast = new bootstrap.Toast(element[0], {
            delay: 3000
        });

        toast.show();

        element.on('hidden.bs.toast', function () {

            $(this).remove();

        });
    }


    /* =========================================================
       SEARCH
    ========================================================= */

    $('#usersSearch').on('input', function () {

        clearTimeout(searchTimer);

        searchTimer = setTimeout(function () {

            loadUsers(1);

        }, 400);
    });


    /* =========================================================
       CLEAR SEARCH
    ========================================================= */

    $('#clearUsersSearch').on('click', function () {

        $('#usersSearch').val('');

        loadUsers(1);

    });


    /* =========================================================
       FILTERS
    ========================================================= */

    $('#usersStatus, #usersRole, #usersPerPage')
        .on('change', function () {

            loadUsers(1);

        });


    /* =========================================================
       PAGINATION
    ========================================================= */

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


    /* =========================================================
       RETRY
    ========================================================= */

    $('#retryUsers').on('click', function () {

        loadUsers(currentPage);

    });


    /* =========================================================
       STATUS CHANGE
    ========================================================= */

    $(document).on(
        'click',
        '[data-crm-action="status"]',
        function (e) {

            e.preventDefault();

            e.stopPropagation();

            const $button = $(this);

            const userId = $button.data('id');
            const status = $button.data('status');
            const name = $button.data('name');

            const isActivating = status === 'active';

            const actionText = isActivating
                ? 'activate'
                : 'deactivate';


            /* -------------------------------------------------
               SWEETALERT CHECK
            ------------------------------------------------- */

            if (typeof Swal === 'undefined') {

                alert(
                    'SweetAlert2 is not loaded. Please check the SweetAlert2 script.'
                );

                return;
            }


            Swal.fire({

                title: isActivating
                    ? 'Activate User?'
                    : 'Deactivate User?',

                text:
                    `Are you sure you want to ${actionText} ${name}?`,

                icon: 'warning',

                showCancelButton: true,

                confirmButtonText: isActivating
                    ? 'Yes, Activate'
                    : 'Yes, Deactivate',

                cancelButtonText: 'Cancel',

                reverseButtons: true,

                buttonsStyling: false,

                customClass: {
                    confirmButton:
                        'btn crm-primary-btn ms-2',

                    cancelButton:
                        'btn crm-secondary-btn'
                }

            }).then(function (result) {

                if (!result.isConfirmed) {
                    return;
                }


                $button
                    .prop('disabled', true)
                    .addClass('opacity-50');


                $.ajax({

                    url:
                        `${userRoutes.status}/${userId}/status`,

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


                            /*
                             * Reload current table
                             */

                            loadUsers(currentPage);

                        } else {

                            Swal.fire({

                                icon: 'error',

                                title: 'Unable to Update',

                                text:
                                    response.message ||
                                    'Unable to update user status.'

                            });

                        }

                    },

                    error: function (xhr) {

                        console.error(xhr);

                        Swal.fire({

                            icon: 'error',

                            title: 'Error',

                            text:
                                xhr.responseJSON?.message ||
                                'Unable to update user status.'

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


    /* =========================================================
       DELETE USER
    ========================================================= */

    $(document).on(
        'click',
        '[data-crm-action="delete"]',
        function (e) {

            e.preventDefault();

            e.stopPropagation();

            const $button = $(this);

            const userId = $button.data('id');
            const name = $button.data('name');


            /* -------------------------------------------------
               SWEETALERT CHECK
            ------------------------------------------------- */

            if (typeof Swal === 'undefined') {

                alert(
                    'SweetAlert2 is not loaded. Please check the SweetAlert2 script.'
                );

                return;
            }


            Swal.fire({

                title: 'Delete User?',

                html: `
                    <div class="text-start">

                        <p class="mb-2">
                            Are you sure you want to delete
                            <strong>
                                ${escapeHtml(name)}
                            </strong>?
                        </p>

                        <small class="text-muted">
                            This action cannot be undone.
                        </small>

                    </div>
                `,

                icon: 'warning',

                showCancelButton: true,

                confirmButtonText: 'Yes, Delete User',

                cancelButtonText: 'Cancel',

                reverseButtons: true,

                buttonsStyling: false,

                customClass: {

                    confirmButton:
                        'btn btn-danger ms-2',

                    cancelButton:
                        'btn crm-secondary-btn'

                }

            }).then(function (result) {

                if (!result.isConfirmed) {
                    return;
                }


                /* -------------------------------------------------
                   DELETE LOADING
                ------------------------------------------------- */

                Swal.fire({

                    title: 'Deleting User...',

                    text: 'Please wait.',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    showConfirmButton: false,

                    didOpen: function () {

                        Swal.showLoading();

                    }

                });


                /* -------------------------------------------------
                   DELETE AJAX
                ------------------------------------------------- */

                $.ajax({

                    url:
                        `${userRoutes.delete}/${userId}`,

                    type: 'DELETE',

                    success: function (response) {

                        if (response.success) {

                            showToast(
                                response.message ||
                                'User deleted successfully.'
                            );


                            /*
                             * Reload table
                             */

                            loadUsers(currentPage);

                        } else {

                            Swal.fire({

                                icon: 'error',

                                title: 'Unable to Delete',

                                text:
                                    response.message ||
                                    'Unable to delete user.'

                            });

                        }

                    },

                    error: function (xhr) {

                        console.error(xhr);

                        Swal.fire({

                            icon: 'error',

                            title: 'Error',

                            text:
                                xhr.responseJSON?.message ||
                                'Unable to delete user.'

                        });

                    }

                });

            });

        }
    );


    /* =========================================================
       INITIAL LOAD
    ========================================================= */

    loadUsers(1);


    /* =========================================================
       ESCAPE HTML
    ========================================================= */

    function escapeHtml(value) {

        return $('<div>')
            .text(value ?? '')
            .html();

    }

});
</script>

@endpush
