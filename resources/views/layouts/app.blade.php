<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-crm-date-format="{{ $crmHasDateFormatSetting ? $crmSettings['date_format'] : '' }}" data-crm-time-format="{{ $crmHasTimeFormatSetting ? $crmSettings['time_format'] : '' }}">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <meta
        name="csrf-token"
        content="{{ csrf_token() }}"
    >

    @php($crmSettings = $crmSettings ?? app(\App\Services\CrmSettingsService::class)->all())

    @if(!empty($crmSettings['favicon_path']))
        <link rel="icon" href="{{ asset('storage/'.$crmSettings['favicon_path']) }}">
    @else
        <link rel="icon" type="image/png" href="{{ asset('assets/images/favicon.png') }}">
    @endif

    <title>
        @php($pageTitle = trim($__env->yieldContent('title', $crmSettings['company_name'])))
        {!! str_replace('Car Rental &amp; Fleet CRM', e($crmSettings['company_name']), $pageTitle) !!}
    </title>


    {{-- =====================================================
         GOOGLE FONT
    ====================================================== --}}

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >


    {{-- =====================================================
         BOOTSTRAP 5
    ====================================================== --}}

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >


    {{-- =====================================================
         BOOTSTRAP ICONS
    ====================================================== --}}

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.css"
        rel="stylesheet"
    >


    {{-- =====================================================
         COMMON CRM CSS
    ====================================================== --}}

    @vite('resources/css/app.css')

    <style>:root { --crm-primary: {{ $crmSettings['primary_color'] }}; --crm-primary-dark: {{ $crmSettings['primary_color'] }}; --crm-primary-light: color-mix(in srgb, {{ $crmSettings['primary_color'] }} 10%, white); --crm-secondary: {{ $crmSettings['secondary_color'] }}; }</style>


    {{-- Page Specific CSS --}}
    @stack('styles')

</head>


<body>


    {{-- =====================================================
         COMMON HEADER
    ====================================================== --}}

    @include('components.header')


    {{-- =====================================================
         MAIN CONTENT
    ====================================================== --}}

    <main class="crm-main crm-page-enter">

        @yield('content')

    </main>


    {{-- =====================================================
         COMMON FOOTER
    ====================================================== --}}

    @include('components.footer')


    {{-- =====================================================
         JQUERY
    ====================================================== --}}

    <script
        src="https://code.jquery.com/jquery-3.7.1.min.js"
    ></script>


    {{-- =====================================================
         BOOTSTRAP JS
    ====================================================== --}}

    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    ></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.js"></script>
    {{-- =====================================================
         COMMON CRM JS
    ====================================================== --}}

    @vite('resources/js/app.js')

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const flashMessages = [
                { message: @json(session('success')), type: 'success' },
                { message: @json(session('error')), type: 'danger' },
                { message: @json(session('warning')), type: 'warning' },
            ];

            const container = document.getElementById('crmToastContainer') || (() => {
                const el = document.createElement('div');
                el.id = 'crmToastContainer';
                el.className = 'toast-container position-fixed bottom-0 end-0 p-3 crm-toast-container';
                document.body.appendChild(el);
                return el;
            })();

            flashMessages
                .filter(function (item) {
                    return !!item.message;
                })
                .forEach(function (item) {
                    const iconMap = {
                        success: 'bi-check-circle',
                        danger: 'bi-x-circle',
                        warning: 'bi-exclamation-triangle',
                        info: 'bi-info-circle'
                    };

                    const toast = document.createElement('div');
                    toast.className = 'toast align-items-center border-0';
                    toast.setAttribute('role', 'alert');
                    toast.innerHTML = `
                        <div class="d-flex">
                            <div class="toast-body">
                                <i class="bi ${iconMap[item.type] || iconMap.info} me-2"></i>
                                ${String(item.message)}
                            </div>
                            <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                        </div>
                    `;

                    container.appendChild(toast);

                    const bsToast = new bootstrap.Toast(toast, {
                        delay: 3500
                    });

                    bsToast.show();

                    toast.addEventListener('hidden.bs.toast', function () {
                        toast.remove();
                    });
                });
        });
    </script>

    {{-- Page Specific JS --}}
    @stack('scripts')

</body>

</html>
