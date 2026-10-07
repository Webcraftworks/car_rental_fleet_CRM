<header class="crm-header">

    <div class="crm-header-inner">

        {{-- Mobile Menu Button --}}
        <button
            type="button"
            class="btn crm-mobile-menu"
            data-bs-toggle="offcanvas"
            data-bs-target="#crmMobileMenu"
            aria-controls="crmMobileMenu"
        >
            <i class="bi bi-list"></i>
        </button>


        {{-- Brand --}}
        <a
            href="{{ route('dashboard') }}"
            class="crm-brand"
        >

            <span class="crm-brand-icon">@if(!empty($crmSettings['logo_path']))<img src="{{ asset('storage/'.$crmSettings['logo_path']) }}" alt="{{ $crmSettings['company_name'] }}" class="crm-header-logo">@else<img src="{{ asset('assets/images/logo.png') }}" alt="{{ $crmSettings['company_name'] }} logo" class="crm-header-logo">@endif</span>

        </a>


        {{-- Desktop Navigation --}}
        <nav class="crm-nav">

            @can('permission', 'dashboard.view')
                <a href="{{ route('dashboard') }}" class="crm-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2"></i>
                    <span>Dashboard <span class="crm-hindi-translation">(डैशबोर्ड)</span></span>
                </a>
            @endcan


            @if(auth()->check() && (auth()->user()->can('permission', 'users.view') || auth()->user()->can('permission', 'roles.manage') || auth()->user()->can('permission', 'permissions.manage')))
                <div class="dropdown crm-nav-dropdown">
                    <button type="button" class="crm-nav-link dropdown-toggle {{ request()->routeIs('users.*', 'roles.*', 'permissions.*') ? 'active' : '' }}" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-people"></i><span>Users <span class="crm-hindi-translation">(उपयोगकर्ता)</span></span>
                    </button>
                    <ul class="dropdown-menu">
                        @can('permission', 'users.view')<li><a class="dropdown-item {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}"><i class="bi bi-person-lines-fill"></i>User Management</a></li>@endcan
                        @can('permission', 'roles.manage')
                            <li><a class="dropdown-item {{ request()->routeIs('roles.*') ? 'active' : '' }}" href="{{ route('roles.index') }}"><i class="bi bi-person-gear"></i>Roles</a></li>
                        @endcan
                        @can('permission', 'permissions.manage')
                            <li><a class="dropdown-item {{ request()->routeIs('permissions.*') ? 'active' : '' }}" href="{{ route('permissions.index') }}"><i class="bi bi-shield-lock"></i>Permissions</a></li>
                        @endcan
                    </ul>
                </div>
            @endif

            @if(auth()->check() && (auth()->user()->can('permission', 'owners.view') || auth()->user()->can('permission', 'vehicles.view') || auth()->user()->can('permission', 'agreements.view') || auth()->user()->can('permission', 'agreement-bills.view')))
                <div class="dropdown crm-nav-dropdown">
                    <button
                        type="button"
                        class="crm-nav-link dropdown-toggle {{ request()->routeIs('owners.*', 'vehicles.*', 'agreements.*', 'agreement-bills.*') ? 'active' : '' }}"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                    >
                        <i class="bi bi-collection"></i>
                        <span>Fleet <span class="crm-hindi-translation">(बेड़ा)</span></span>
                    </button>
                    <ul class="dropdown-menu">
                        @can('permission', 'owners.view')
                            <li><a class="dropdown-item {{ request()->routeIs('owners.*') ? 'active' : '' }}" href="{{ route('owners.index') }}"><i class="bi bi-person-badge"></i>Owners <span class="crm-hindi-translation">(मालिक)</span></a></li>
                        @endcan
                        @can('permission', 'vehicles.view')
                            <li><a class="dropdown-item {{ request()->routeIs('vehicles.*') ? 'active' : '' }}" href="{{ route('vehicles.index') }}"><i class="bi bi-car-front"></i>Vehicles <span class="crm-hindi-translation">(गाड़ियाँ)</span></a></li>
                        @endcan
                        @can('permission', 'agreements.view')
                            <li><a class="dropdown-item {{ request()->routeIs('agreements.*') ? 'active' : '' }}" href="{{ route('agreements.index') }}"><i class="bi bi-file-earmark-text"></i>Agreements <span class="crm-hindi-translation">(समझौते)</span></a></li>
                        @endcan
                        @can('permission', 'agreement-bills.view')
                            <li><a class="dropdown-item {{ request()->routeIs('agreement-bills.*') ? 'active' : '' }}" href="{{ route('agreement-bills.index') }}"><i class="bi bi-receipt"></i>Agreement Bills <span class="crm-hindi-translation">(समझौता बिल)</span></a></li>
                        @endcan
                        @can('permission', 'agreements.view')
                            <li><a class="dropdown-item {{ request()->routeIs('vehicle-inspections.*') ? 'active' : '' }}" href="{{ route('vehicle-inspections.index') }}"><i class="bi bi-clipboard-check"></i>Car Inspection <span class="crm-hindi-translation">(गाड़ी जाँच)</span></a></li>
                        @endcan
                    </ul>
                </div>
            @endif

            @if(auth()->check() && (auth()->user()->can('permission', 'rentals.view') || auth()->user()->can('permission', 'vehicles.view')))
                <div class="dropdown crm-nav-dropdown">
                    <button type="button" class="crm-nav-link dropdown-toggle {{ request()->routeIs('rentals.*', 'rate-list.*') ? 'active' : '' }}" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-calendar2-check"></i>
                        <span>Bookings <span class="crm-hindi-translation">(बुकिंग)</span></span>
                    </button>
                    <ul class="dropdown-menu">
                        @can('permission', 'rentals.view')
                            <li><a class="dropdown-item {{ request()->routeIs('rentals.*') ? 'active' : '' }}" href="{{ route('rentals.index') }}"><i class="bi bi-calendar2-check"></i>All Bookings</a></li>
                        @endcan
                        @can('permission', 'vehicles.view')
                            <li><a class="dropdown-item {{ request()->routeIs('rate-list.*') ? 'active' : '' }}" href="{{ route('rate-list.index') }}"><i class="bi bi-tags"></i>Vehicle Rate List</a></li>
                        @endcan
                    </ul>
                </div>
            @endif

            @can('permission', 'customers.view')
                <a
                    href="{{ route('customers.index') }}"
                    class="crm-nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}"
                >
                    <i class="bi bi-person-lines-fill"></i>
                    <span>Customers <span class="crm-hindi-translation">(ग्राहक)</span></span>
                </a>
            @endcan

            @can('permission', 'customers.view')
                <a href="{{ route('website-leads.index') }}" class="crm-nav-link {{ request()->routeIs('website-leads.*') ? 'active' : '' }}">
                    <i class="bi bi-globe2"></i>
                    <span>Website Leads <span class="crm-hindi-translation">(वेबसाइट पूछताछ)</span></span>
                </a>
            @endcan

            @can('permission', 'reports.view')
                <div class="dropdown crm-nav-dropdown">
                    <button type="button" class="crm-nav-link dropdown-toggle {{ request()->routeIs('reports.*') ? 'active' : '' }}" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-bar-chart-line"></i><span>Reports <span class="crm-hindi-translation">(रिपोर्ट)</span></span>
                    </button>
                    <ul class="dropdown-menu">
                        @foreach(['customers' => 'Customer Details', 'owners' => 'Owner Details', 'vehicles' => 'Vehicle Details', 'bookings' => 'Booking Details'] as $reportType => $reportLabel)
                            <li><a class="dropdown-item {{ request()->routeIs('reports.*') && request('type') === $reportType ? 'active' : '' }}" href="{{ route('reports.index', ['type' => $reportType]) }}"><i class="bi bi-bar-chart-line"></i>{{ $reportLabel }} Report</a></li>
                        @endforeach
                        <li><hr class="dropdown-divider"></li>
                        @foreach(['rentals' => 'Rentals', 'payments' => 'Customer Payments', 'maintenance' => 'Maintenance Expenses', 'owner_payouts' => 'Owner Payouts'] as $reportType => $reportLabel)
                            <li><a class="dropdown-item {{ request()->routeIs('reports.*') && request('type') === $reportType ? 'active' : '' }}" href="{{ route('reports.index', ['type' => $reportType]) }}"><i class="bi bi-file-earmark-bar-graph"></i>{{ $reportLabel }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endcan

            @can('permission', 'settings.manage')
                <a href="{{ route('settings.index') }}" class="crm-nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}"><i class="bi bi-gear"></i><span>Settings <span class="crm-hindi-translation">(सेटिंग्स)</span></span></a>
            @endcan

        </nav>

        <button
            type="button"
            class="crm-language-toggle"
            data-crm-language-toggle
            aria-label="Hide Hindi translations"
            aria-pressed="true"
            title="Hide Hindi translations"
        >
            <i class="bi bi-translate" aria-hidden="true"></i>
            <span class="crm-language-toggle-text">हिंदी</span>
            <span class="crm-language-toggle-state" data-language-state>On</span>
        </button>


        {{-- Right Side User --}}
        @auth

            <div class="crm-user-area">

                <div class="dropdown">
                    <button type="button" class="btn crm-notification-button position-relative" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Open notifications" title="Notifications">
                        <i class="bi bi-bell fs-5"></i><span class="position-absolute top-0 start-100 translate-middle badge rounded-pill text-bg-danger d-none" data-notification-count>0</span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end p-0 shadow crm-notification-dropdown" style="min-width: 340px; max-width: min(90vw, 420px);">
                        <div class="d-flex align-items-center justify-content-between p-3 border-bottom"><strong>Notifications <span class="crm-hindi-translation">(सूचनाएँ)</span></strong><button type="button" class="btn btn-link btn-sm p-0" data-notification-read-all>Mark all read</button></div>
                        <div data-notification-list class="p-2 crm-notification-list"><div class="text-muted small p-2">Loading notifications...</div></div>
                        <div class="border-top p-2 text-center"><a href="{{ route('notifications.page') }}" class="small fw-semibold">Show more notifications <span class="crm-hindi-translation">(और देखें)</span></a></div>
                    </div>
                </div>

                <div class="dropdown">

                    <button
                        type="button"
                        class="crm-user-button dropdown-toggle"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                        aria-label="Open account menu for {{ auth()->user()->name }}"
                    >

                        <span class="crm-user-avatar">
                            <i class="bi bi-person-fill" aria-hidden="true"></i>
                        </span>

                    </button>


                    <ul class="dropdown-menu dropdown-menu-end crm-user-dropdown">

                        <li>

                            <div class="crm-dropdown-user">

                                <!-- <div class="crm-user-avatar crm-user-avatar-lg">
                                    <i class="bi bi-person-fill" aria-hidden="true"></i>
                                </div> -->

                                <div class="crm-dropdown-user-details">

                                    <div class="fw-semibold">
                                        {{ auth()->user()->name }}
                                    </div>

                                    <div class="text-muted small">
                                        {{ auth()->user()->email }}
                                    </div>

                                    @php
                                        $headerRoles = auth()->user()->roles()
                                            ->where('status', 'active')
                                            ->whereNull('deleted_at')
                                            ->pluck('name')
                                            ->join(', ');
                                    @endphp

                                    <div class="crm-dropdown-account-status">
                                        <span class="crm-status-badge {{ auth()->user()->status === 'active' ? 'crm-status-active' : 'crm-status-inactive' }}">
                                            <span class="crm-status-dot"></span>
                                            {{ ucfirst(auth()->user()->status) }}
                                        </span>
                                    </div>

                                    <div class="crm-dropdown-role">
                                        {{ $headerRoles ?: 'No role assigned' }}
                                    </div>

                                </div>

                            </div>

                        </li>


                        <li>
                            <hr class="dropdown-divider">
                        </li>


                        <li>

                            <form
                                method="POST"
                                action="{{ route('logout') }}"
                            >

                                @csrf

                                <button
                                    type="submit"
                                    class="dropdown-item crm-logout-button"
                                >
                                    <i class="bi bi-box-arrow-right"></i>
                                    Logout
                                </button>

                            </form>

                        </li>

                    </ul>

                </div>

            </div>

        @endauth

    </div>

</header>


{{-- =========================================
     MOBILE OFFCANVAS
========================================= --}}

<div
    class="offcanvas offcanvas-start crm-mobile-offcanvas"
    tabindex="-1"
    id="crmMobileMenu"
    aria-label="Main navigation"
>

    <div class="offcanvas-header crm-offcanvas-header">

        <div class="crm-offcanvas-brand">

            <span class="crm-brand-icon">@if(!empty($crmSettings['logo_path']))<img src="{{ asset('storage/'.$crmSettings['logo_path']) }}" alt="{{ $crmSettings['company_name'] }}" class="crm-header-logo">@else<img src="{{ asset('assets/images/logo.png') }}" alt="{{ $crmSettings['company_name'] }} logo" class="crm-header-logo">@endif</span>

        </div>

        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="offcanvas"
            aria-label="Close"
        ></button>

    </div>


    <div class="offcanvas-body">

        <div class="crm-mobile-navigation">

            <div class="crm-mobile-section-title">
                MAIN MENU
            </div>


            @can('permission', 'dashboard.view')
                <a href="{{ route('dashboard') }}" class="crm-mobile-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <span class="crm-mobile-nav-icon"><i class="bi bi-grid-1x2"></i></span>
                    <span>Dashboard <span class="crm-hindi-translation">(डैशबोर्ड)</span></span>
                </a>
            @endcan


            @if(auth()->check() && (auth()->user()->can('permission', 'users.view') || auth()->user()->can('permission', 'roles.manage') || auth()->user()->can('permission', 'permissions.manage')))
                <div class="dropdown crm-mobile-nav-group">
                    <button type="button" class="crm-mobile-nav-link dropdown-toggle {{ request()->routeIs('users.*', 'roles.*', 'permissions.*') ? 'active' : '' }}" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="crm-mobile-nav-icon"><i class="bi bi-people"></i></span><span>Users <span class="crm-hindi-translation">(उपयोगकर्ता)</span></span>
                    </button>
                    <div class="dropdown-menu crm-mobile-subnav">
                        @can('permission', 'users.view')<a class="dropdown-item {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}"><i class="bi bi-person-lines-fill"></i>User Management</a>@endcan
                        @can('permission', 'roles.manage')
                            <a class="dropdown-item {{ request()->routeIs('roles.*') ? 'active' : '' }}" href="{{ route('roles.index') }}"><i class="bi bi-person-gear"></i>Roles</a>
                        @endcan
                        @can('permission', 'permissions.manage')
                            <a class="dropdown-item {{ request()->routeIs('permissions.*') ? 'active' : '' }}" href="{{ route('permissions.index') }}"><i class="bi bi-shield-lock"></i>Permissions</a>
                        @endcan
                    </div>
                </div>
            @endif

            @if(auth()->check() && (auth()->user()->can('permission', 'owners.view') || auth()->user()->can('permission', 'vehicles.view') || auth()->user()->can('permission', 'agreements.view') || auth()->user()->can('permission', 'agreement-bills.view')))
                <div class="dropdown crm-mobile-nav-group">
                    <button
                        type="button"
                        class="crm-mobile-nav-link dropdown-toggle {{ request()->routeIs('owners.*', 'vehicles.*', 'agreements.*', 'agreement-bills.*') ? 'active' : '' }}"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                    >
                        <span class="crm-mobile-nav-icon"><i class="bi bi-collection"></i></span>
                        <span>Fleet <span class="crm-hindi-translation">(बेड़ा)</span></span>
                    </button>
                    <div class="dropdown-menu crm-mobile-subnav">
                        @can('permission', 'owners.view')
                            <a class="dropdown-item {{ request()->routeIs('owners.*') ? 'active' : '' }}" href="{{ route('owners.index') }}"><i class="bi bi-person-badge"></i>Owners <span class="crm-hindi-translation">(मालिक)</span></a>
                        @endcan
                        @can('permission', 'vehicles.view')
                            <a class="dropdown-item {{ request()->routeIs('vehicles.*') ? 'active' : '' }}" href="{{ route('vehicles.index') }}"><i class="bi bi-car-front"></i>Vehicles <span class="crm-hindi-translation">(गाड़ियाँ)</span></a>
                        @endcan
                        @can('permission', 'agreements.view')
                            <a class="dropdown-item {{ request()->routeIs('agreements.*') ? 'active' : '' }}" href="{{ route('agreements.index') }}"><i class="bi bi-file-earmark-text"></i>Agreements <span class="crm-hindi-translation">(समझौते)</span></a>
                        @endcan
                        @can('permission', 'agreement-bills.view')
                            <a class="dropdown-item {{ request()->routeIs('agreement-bills.*') ? 'active' : '' }}" href="{{ route('agreement-bills.index') }}"><i class="bi bi-receipt"></i>Agreement Bills <span class="crm-hindi-translation">(समझौता बिल)</span></a>
                        @endcan
                        @can('permission', 'agreements.view')
                            <a class="dropdown-item {{ request()->routeIs('vehicle-inspections.*') ? 'active' : '' }}" href="{{ route('vehicle-inspections.index') }}"><i class="bi bi-clipboard-check"></i>Car Inspection <span class="crm-hindi-translation">(गाड़ी जाँच)</span></a>
                        @endcan
                    </div>
                </div>
            @endif

            @if(auth()->check() && (auth()->user()->can('permission', 'rentals.view') || auth()->user()->can('permission', 'vehicles.view')))
                <div class="dropdown crm-mobile-nav-group">
                    <button type="button" class="crm-mobile-nav-link dropdown-toggle {{ request()->routeIs('rentals.*', 'rate-list.*') ? 'active' : '' }}" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="crm-mobile-nav-icon"><i class="bi bi-calendar2-check"></i></span>
                        <span>Bookings <span class="crm-hindi-translation">(बुकिंग)</span></span>
                    </button>
                    <div class="dropdown-menu crm-mobile-subnav">
                        @can('permission', 'rentals.view')
                            <a class="dropdown-item {{ request()->routeIs('rentals.*') ? 'active' : '' }}" href="{{ route('rentals.index') }}"><i class="bi bi-calendar2-check"></i>All Bookings</a>
                        @endcan
                        @can('permission', 'vehicles.view')
                            <a class="dropdown-item {{ request()->routeIs('rate-list.*') ? 'active' : '' }}" href="{{ route('rate-list.index') }}"><i class="bi bi-tags"></i>Vehicle Rate List</a>
                        @endcan
                    </div>
                </div>
            @endif

            @can('permission', 'customers.view')
                <a
                    href="{{ route('customers.index') }}"
                    class="crm-mobile-nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}"
                >
                    <span class="crm-mobile-nav-icon"><i class="bi bi-person-lines-fill"></i></span>
                    <span>Customers <span class="crm-hindi-translation">(ग्राहक)</span></span>
                </a>
            @endcan

            @can('permission', 'customers.view')
                <a href="{{ route('website-leads.index') }}" class="crm-mobile-nav-link {{ request()->routeIs('website-leads.*') ? 'active' : '' }}">
                    <span class="crm-mobile-nav-icon"><i class="bi bi-globe2"></i></span>
                    <span>Website Leads <span class="crm-hindi-translation">(वेबसाइट पूछताछ)</span></span>
                </a>
            @endcan

            @can('permission', 'reports.view')
                <div class="dropdown crm-mobile-nav-group">
                    <button type="button" class="crm-mobile-nav-link dropdown-toggle {{ request()->routeIs('reports.*') ? 'active' : '' }}" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="crm-mobile-nav-icon"><i class="bi bi-bar-chart-line"></i></span><span>Reports <span class="crm-hindi-translation">(रिपोर्ट)</span></span>
                    </button>
                    <div class="dropdown-menu crm-mobile-subnav">
                        @foreach(['customers' => 'Customer Details', 'owners' => 'Owner Details', 'vehicles' => 'Vehicle Details', 'bookings' => 'Booking Details'] as $reportType => $reportLabel)
                            <a class="dropdown-item {{ request()->routeIs('reports.*') && request('type') === $reportType ? 'active' : '' }}" href="{{ route('reports.index', ['type' => $reportType]) }}"><i class="bi bi-bar-chart-line"></i>{{ $reportLabel }} Report</a>
                        @endforeach
                        <div class="dropdown-divider"></div>
                        @foreach(['rentals' => 'Rentals', 'payments' => 'Customer Payments', 'maintenance' => 'Maintenance Expenses', 'owner_payouts' => 'Owner Payouts'] as $reportType => $reportLabel)
                            <a class="dropdown-item {{ request()->routeIs('reports.*') && request('type') === $reportType ? 'active' : '' }}" href="{{ route('reports.index', ['type' => $reportType]) }}"><i class="bi bi-file-earmark-bar-graph"></i>{{ $reportLabel }}</a>
                        @endforeach
                    </div>
                </div>
            @endcan

            @can('permission', 'settings.manage')
                <a href="{{ route('settings.index') }}" class="crm-mobile-nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}"><span class="crm-mobile-nav-icon"><i class="bi bi-gear"></i></span><span>Settings <span class="crm-hindi-translation">(सेटिंग्स)</span></span></a>
            @endcan

        </div>


        {{-- Mobile User --}}
        @auth

            <div class="crm-mobile-user">

                <div class="crm-user-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div class="crm-mobile-user-details">

                    <div class="crm-user-name">
                        {{ auth()->user()->name }}
                    </div>

                    <div class="crm-user-email">
                        {{ auth()->user()->email }}
                    </div>

                </div>

            </div>


            <form
                method="POST"
                action="{{ route('logout') }}"
                class="mt-3"
            >

                @csrf

                <button
                    type="submit"
                    class="crm-mobile-logout"
                >
                    <i class="bi bi-box-arrow-right"></i>
                    Logout
                </button>

            </form>

        @endauth

    </div>

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const list = document.querySelector('[data-notification-list]');
    const count = document.querySelector('[data-notification-count]');
    const readAll = document.querySelector('[data-notification-read-all]');
    if (!list) return;

    function renderNotifications(data) {
        count.textContent = data.unread_count;
        count.classList.toggle('d-none', data.unread_count === 0);
        list.replaceChildren();
        if (!data.notifications.length) {
            list.innerHTML = '<div class="text-muted small p-2">No notifications.</div>';
            return;
        }
        data.notifications.forEach(function (notification) {
            const item = document.createElement(notification.link ? 'a' : 'div');
            item.className = 'd-block text-decoration-none text-body p-2 rounded mb-1' + (notification.read ? '' : ' bg-light');
            if (notification.link) item.href = notification.link;
            const title = document.createElement('div');
            title.className = 'fw-semibold small';
            title.textContent = notification.title;
            const message = document.createElement('div');
            message.className = 'small text-muted';
            message.textContent = notification.message;
            const timestamp = document.createElement('div');
            timestamp.className = 'small text-secondary mt-1';
            timestamp.textContent = notification.created_at || '';
            item.append(title, message, timestamp);
            if (!notification.read) {
                item.addEventListener('click', function (event) {
                    event.preventDefault();
                    fetch('{{ url('/notifications') }}/' + notification.id + '/read', { method: 'PATCH', headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' } })
                        .then(function () {
                            item.remove();
                            const unreadCount = Math.max(0, Number(count.textContent || 0) - 1);
                            count.textContent = unreadCount;
                            count.classList.toggle('d-none', unreadCount === 0);
                            if (notification.link) window.location.href = notification.link;
                        });
                });
            }
            list.appendChild(item);
        });
    }

    fetch('{{ route('notifications.index') }}', { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
        .then(function (response) { return response.json(); })
        .then(renderNotifications)
        .catch(function () { list.innerHTML = '<div class="text-danger small p-2">Unable to load notifications.</div>'; });

    readAll?.addEventListener('click', function () {
        fetch('{{ route('notifications.read-all') }}', { method: 'PATCH', headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' } }).then(function (response) {
            if (!response.ok) throw new Error('Unable to mark notifications as read');
            count.textContent = '0';
            count.classList.add('d-none');
            list.innerHTML = '<div class="text-muted small p-2">No unread notifications.</div>';
        });
    });
});
</script>
@endpush
