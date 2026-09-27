@extends('layouts.app')

@section('title', $isEdit ? 'Edit User' : 'Add User')

@section('content')

@php
    $isEdit = $isEdit ?? false;
    $user = $user ?? null;
    $canAssignRoles = $canAssignRoles ?? false;
@endphp

<div class="crm-form-page">

    {{-- Page Header --}}
    <div class="crm-module-header mb-4">

        <div>
            <h1 class="crm-page-title">
                {{ $isEdit ? 'Edit User' : 'Add User' }}
                <span class="crm-hindi-translation">({{ $isEdit ? 'उपयोगकर्ता संपादित करें' : 'उपयोगकर्ता जोड़ें' }})</span>
            </h1>

            <p class="crm-page-subtitle">
                {{ $isEdit
                    ? 'Update user information and account settings.'
                    : 'Create a new user account and assign a role.'
                }}
                <span class="crm-hindi-translation">({{ $isEdit ? 'उपयोगकर्ता की जानकारी और खाता सेटिंग अपडेट करें।' : 'नया उपयोगकर्ता खाता बनाएँ और भूमिका दें।' }})</span>
            </p>
        </div>

        <a href="{{ route('users.index') }}"
           class="btn crm-secondary-btn">

            <i class="bi bi-arrow-left me-1"></i>

            Back to Users <span class="crm-hindi-translation">(उपयोगकर्ताओं पर वापस)</span>

        </a>

    </div>


    {{-- Form Card --}}
    <div class="card crm-form-card">

        <div class="card-body">

            @if($errors->any())
                <div class="alert alert-danger crm-alert mb-4" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    Please fix the highlighted fields and try again. <span class="crm-hindi-translation">(चिह्नित जानकारी ठीक करके फिर कोशिश करें।)</span>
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
                            <h5>Basic Information <span class="crm-hindi-translation">(मूल जानकारी)</span></h5>

                            <p>
                                Enter the user's basic account information. <span class="crm-hindi-translation">(उपयोगकर्ता के खाते की मूल जानकारी भरें।)</span>
                            </p>
                        </div>

                    </div>


                    <div class="row g-4">

                        {{-- Name --}}
                        <div class="col-md-6">

                            <label for="name"
                                   class="form-label crm-form-label">

                                Name <span class="crm-hindi-translation">(नाम)</span>

                                <span class="text-danger">*</span>

                            </label>

                            <input type="text"
                                   id="name"
                                   name="name"
                                   class="form-control crm-form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $user?->name) }}"
                                   placeholder="Enter full name / पूरा नाम लिखें"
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

                                Email <span class="crm-hindi-translation">(ईमेल)</span>

                                <span class="text-danger">*</span>

                            </label>

                            <input type="email"
                                   id="email"
                                   name="email"
                                   class="form-control crm-form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email', $user?->email) }}"
                                   placeholder="Enter email address / ईमेल पता लिखें"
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
                            <h5>Account Information <span class="crm-hindi-translation">(खाते की जानकारी)</span></h5>

                            <p>
                                Configure password, role and account status. <span class="crm-hindi-translation">(पासवर्ड, भूमिका और खाते की स्थिति तय करें।)</span>
                            </p>
                        </div>

                    </div>


                    <div class="row g-4">

                        {{-- Password --}}
                        <div class="col-md-6">

                            <label for="password"
                                   class="form-label crm-form-label">

                                Password <span class="crm-hindi-translation">(पासवर्ड)</span>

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
                                           ? 'Leave blank to keep current password / वर्तमान पासवर्ड रखने के लिए खाली छोड़ें'
                                           : 'Enter password / पासवर्ड लिखें'
                                       }}"
                                       autocomplete="new-password">


                                <button type="button"
                                        class="crm-password-toggle"
                                        data-password-target="password"
                                        tabindex="-1"
                                        aria-label="Show or hide password / पासवर्ड दिखाएँ या छिपाएँ">

                                    <i class="bi bi-eye"></i>

                                </button>

                            </div>


                            <div class="form-text">

                                @if($isEdit)

                                    Leave blank if you do not want to
                                    change the password. <span class="crm-hindi-translation">(पासवर्ड नहीं बदलना हो तो खाली छोड़ें।)</span>

                                @else

                                    Password must be at least 8 characters. <span class="crm-hindi-translation">(पासवर्ड कम से कम 8 अक्षरों का होना चाहिए।)</span>

                                @endif

                            </div>


                            <div class="invalid-feedback d-block"
                                 id="error-password">
                                @error('password') {{ $message }} @enderror
                            </div>

                        </div>


                        {{-- Role --}}
                        @if($canAssignRoles)
                        <div class="col-md-6">

                            <label for="role_id"
                                   class="form-label crm-form-label">

                                Role <span class="crm-hindi-translation">(भूमिका)</span>

                                <span class="text-danger">*</span>

                            </label>


                            <select id="role_id"
                                    name="role_id"
                                    class="form-select crm-form-control @error('role_id') is-invalid @enderror">

                                <option value="">
                                    Select Role (भूमिका चुनें)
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
                        @elseif($isEdit)
                            <div class="col-md-6"><label class="form-label crm-form-label">Role <span class="crm-hindi-translation">(भूमिका)</span></label><div class="form-control crm-form-control bg-light">{{ $user?->roles?->first()?->name ?? 'No role assigned' }}</div><div class="form-text">Only a super administrator can change roles.</div></div>
                        @else
                            <div class="col-md-6"><div class="form-label crm-form-label">Role <span class="crm-hindi-translation">(भूमिका)</span></div><div class="form-control crm-form-control bg-light">No role assigned</div><div class="form-text">A super administrator must assign this account a role.</div></div>
                        @endif


                        {{-- Status --}}
                        <div class="col-md-6">

                            <label for="status"
                                   class="form-label crm-form-label">

                                Status <span class="crm-hindi-translation">(स्थिति)</span>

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

                                    Active (सक्रिय)

                                </option>


                                <option value="inactive"
                                    {{ old(
                                        'status',
                                        $user?->status
                                    ) === 'inactive'
                                        ? 'selected'
                                        : ''
                                    }}>

                                    Inactive (निष्क्रिय)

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

                        Cancel <span class="crm-hindi-translation">(रद्द करें)</span>

                    </a>


                    <button type="submit"
                            id="saveUserBtn"
                            class="btn crm-primary-btn">

                        <span class="crm-save-text">

                            <i class="bi bi-check2-circle me-1"></i>

                            {{ $isEdit ? 'Update User' : 'Create User' }}
                            <span class="crm-hindi-translation">({{ $isEdit ? 'उपयोगकर्ता अपडेट करें' : 'उपयोगकर्ता बनाएँ' }})</span>

                        </span>


                        <span class="crm-save-loading d-none">

                            <span class="spinner-border spinner-border-sm me-1"></span>

                            Saving... <span class="crm-hindi-translation">(सेव हो रहा है...)</span>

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

    const userHindiMessages = {
        'Unable to load users.': 'उपयोगकर्ता लोड नहीं हो सके।',
        'User deleted successfully.': 'उपयोगकर्ता सफलतापूर्वक हटा दिया गया।',
        'Unable to delete user.': 'उपयोगकर्ता हटाया नहीं जा सका।',
        'User status updated successfully.': 'उपयोगकर्ता की स्थिति अपडेट हो गई।',
        'Unable to update user status.': 'उपयोगकर्ता की स्थिति अपडेट नहीं हो सकी।'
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
                        ${escapeHtml(message)}${userHindiMessages[message] ? ` <span class="crm-hindi-translation">(${userHindiMessages[message]})</span>` : ''}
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
                    'SweetAlert2 is not loaded. Please check the SweetAlert2 script. / SweetAlert2 लोड नहीं हुआ। कृपया इसकी स्क्रिप्ट जाँचें।'
                );

                return;
            }


            Swal.fire({

                title: isActivating
                    ? 'Activate User? / उपयोगकर्ता सक्रिय करें?'
                    : 'Deactivate User? / उपयोगकर्ता निष्क्रिय करें?',

                text:
                    `Are you sure you want to ${actionText} ${name}? (क्या आप ${name} को ${isActivating ? 'सक्रिय' : 'निष्क्रिय'} करना चाहते हैं?)`,

                icon: 'warning',

                showCancelButton: true,

                confirmButtonText: isActivating
                    ? 'Yes, Activate / हाँ, सक्रिय करें'
                    : 'Yes, Deactivate / हाँ, निष्क्रिय करें',

                cancelButtonText: 'Cancel / रद्द करें',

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

                                title: 'Unable to Update / अपडेट नहीं हो सका',

                                text:
                                    response.message ||
                                    'Unable to update user status. / उपयोगकर्ता की स्थिति अपडेट नहीं हो सकी।'

                            });

                        }

                    },

                    error: function (xhr) {

                        console.error(xhr);

                        Swal.fire({

                            icon: 'error',

                            title: 'Error / त्रुटि',

                            text:
                                xhr.responseJSON?.message ||
                                'Unable to update user status. / उपयोगकर्ता की स्थिति अपडेट नहीं हो सकी।'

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

                title: 'Delete User? / उपयोगकर्ता हटाएँ?',

                html: `
                    <div class="text-start">

                        <p class="mb-2">
                            Are you sure you want to delete / क्या आप हटाना चाहते हैं
                            <strong>
                                ${escapeHtml(name)}
                            </strong>?
                        </p>

                        <small class="text-muted">
                            This action cannot be undone. / यह कार्रवाई वापस नहीं की जा सकती।
                        </small>

                    </div>
                `,

                icon: 'warning',

                showCancelButton: true,

                confirmButtonText: 'Yes, Delete User / हाँ, उपयोगकर्ता हटाएँ',

                cancelButtonText: 'Cancel / रद्द करें',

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

                    title: 'Deleting User... / उपयोगकर्ता हटाया जा रहा है...',

                    text: 'Please wait. / कृपया प्रतीक्षा करें।',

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

                                title: 'Unable to Delete / हटाया नहीं जा सका',

                                text:
                                    response.message ||
                                    'Unable to delete user. / उपयोगकर्ता हटाया नहीं जा सका।'

                            });

                        }

                    },

                    error: function (xhr) {

                        console.error(xhr);

                        Swal.fire({

                            icon: 'error',

                            title: 'Error / त्रुटि',

                            text:
                                xhr.responseJSON?.message ||
                                'Unable to delete user. / उपयोगकर्ता हटाया नहीं जा सका।'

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
