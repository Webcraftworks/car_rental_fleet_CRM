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

            <span class="crm-brand-icon">
                <i class="bi bi-car-front-fill"></i>
            </span>

            <span class="crm-brand-text">
                Car Rental CRM
            </span>

        </a>


        {{-- Desktop Navigation --}}
        <nav class="crm-nav">

            <a
                href="{{ route('dashboard') }}"
                class="crm-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
            >
                <i class="bi bi-grid-1x2"></i>
                <span>Dashboard</span>
            </a>


            @can('permission', 'users.view')

                <a
                    href="{{ route('users.index') }}"
                    class="crm-nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}"
                >
                    <i class="bi bi-people"></i>
                    <span>Users</span>
                </a>

            @endcan

            @can('permission', 'owners.view')

                <a
                    href="{{ route('owners.index') }}"
                    class="crm-nav-link {{ request()->routeIs('owners.*') ? 'active' : '' }}"
                >
                    <i class="bi bi-person-badge"></i>
                    <span>Owners</span>
                </a>

            @endcan

            @can('permission', 'agreements.view')

                <a
                    href="{{ route('agreements.index') }}"
                    class="crm-nav-link {{ request()->routeIs('agreements.*') ? 'active' : '' }}"
                >
                    <i class="bi bi-file-earmark-text"></i>
                    <span>Agreements</span>
                </a>

            @endcan

        </nav>


        {{-- Right Side User --}}
        @auth

            <div class="crm-user-area">

                <div class="crm-user-info">

                    <div class="crm-user-name">
                        {{ auth()->user()->name }}
                    </div>

                    <div class="crm-user-status">
                        {{ ucfirst(auth()->user()->status) }}
                    </div>

                </div>


                <div class="dropdown">

                    <button
                        type="button"
                        class="crm-user-button dropdown-toggle"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                    >

                        <span class="crm-user-avatar">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>

                    </button>


                    <ul class="dropdown-menu dropdown-menu-end crm-user-dropdown">

                        <li>

                            <div class="crm-dropdown-user">

                                <div class="crm-user-avatar crm-user-avatar-lg">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>

                                <div>

                                    <div class="fw-semibold">
                                        {{ auth()->user()->name }}
                                    </div>

                                    <div class="text-muted small">
                                        {{ auth()->user()->email }}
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
    aria-labelledby="crmMobileMenuLabel"
>

    <div class="offcanvas-header crm-offcanvas-header">

        <div class="crm-offcanvas-brand">

            <span class="crm-brand-icon">
                <i class="bi bi-car-front-fill"></i>
            </span>

            <span id="crmMobileMenuLabel">
                Car Rental CRM
            </span>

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


            <a
                href="{{ route('dashboard') }}"
                class="crm-mobile-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
            >
                <span class="crm-mobile-nav-icon">
                    <i class="bi bi-grid-1x2"></i>
                </span>

                <span>Dashboard</span>
            </a>


            @can('permission', 'users.view')

                <a
                    href="{{ route('users.index') }}"
                    class="crm-mobile-nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}"
                >
                    <span class="crm-mobile-nav-icon">
                        <i class="bi bi-people"></i>
                    </span>

                    <span>Users</span>
                </a>

            @endcan

            @can('permission', 'owners.view')

                <a
                    href="{{ route('owners.index') }}"
                    class="crm-mobile-nav-link {{ request()->routeIs('owners.*') ? 'active' : '' }}"
                >
                    <span class="crm-mobile-nav-icon">
                        <i class="bi bi-person-badge"></i>
                    </span>

                    <span>Owners</span>
                </a>

            @endcan

            @can('permission', 'agreements.view')

                <a
                    href="{{ route('agreements.index') }}"
                    class="crm-mobile-nav-link {{ request()->routeIs('agreements.*') ? 'active' : '' }}"
                >
                    <span class="crm-mobile-nav-icon">
                        <i class="bi bi-file-earmark-text"></i>
                    </span>

                    <span>Agreements</span>
                </a>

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
