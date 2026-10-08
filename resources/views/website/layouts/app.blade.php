<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="description" content="@yield('meta_description', 'Smart Car Rental - Premium self-drive car rentals with flexible plans, transparent pricing and 24/7 support.')">
  <title>@yield('document_title', $crmSettings['company_name'].' | Self Drive. More Freedom.')</title>

  @if(!empty($crmSettings['favicon_path']))
    <link rel="icon" href="{{ asset('storage/'.$crmSettings['favicon_path']) }}">
  @endif
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="{{ asset('website/assets/css/style.css') }}?v={{ filemtime(public_path('website/assets/css/style.css')) }}" rel="stylesheet">
  @stack('styles')
</head>
<body data-whatsapp-number="{{ preg_replace('/\D+/', '', (string) $crmSettings['contact_whatsapp_number']) }}">
@include('website.layouts.header')

@yield('content')

@php
  $websiteSocialWhatsAppNumber = preg_replace('/\D+/', '', (string) $crmSettings['contact_whatsapp_number']);
@endphp
<nav class="website-social-bar" aria-label="Social media links">
  {{--
  @if(filled($crmSettings['facebook_url']))
    <a class="website-social-link website-social-facebook" href="{{ $crmSettings['facebook_url'] }}" target="_blank" rel="noopener noreferrer" aria-label="Visit us on Facebook">
      <i class="bi bi-facebook" aria-hidden="true"></i>
    </a>
  @else
    <span class="website-social-link website-social-facebook is-unconfigured" aria-label="Facebook profile not configured" title="Facebook profile not configured">
      <i class="bi bi-facebook" aria-hidden="true"></i>
    </span>
  @endif
  --}}
  @if(filled($crmSettings['instagram_url']))
    <a class="website-social-link website-social-instagram" href="{{ $crmSettings['instagram_url'] }}" target="_blank" rel="noopener noreferrer" aria-label="Visit us on Instagram">
      <i class="bi bi-instagram" aria-hidden="true"></i>
    </a>
  @else
    <span class="website-social-link website-social-instagram is-unconfigured" aria-label="Instagram profile not configured" title="Instagram profile not configured">
      <i class="bi bi-instagram" aria-hidden="true"></i>
    </span>
  @endif
  <a class="website-social-link website-social-whatsapp" href="https://wa.me/{{ $websiteSocialWhatsAppNumber }}" target="_blank" rel="noopener noreferrer" aria-label="Chat with us on WhatsApp">
    <i class="bi bi-whatsapp" aria-hidden="true"></i>
  </a>
</nav>

@include('website.layouts.footer')
@include('website.partials.cookie-consent')
@include('website.partials.website-lead-modal')
<button id="backToTop" aria-label="Back to top"><i class="bi bi-arrow-up"></i></button>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('website/assets/js/website-leads.js') }}?v={{ filemtime(public_path('website/assets/js/website-leads.js')) }}"></script>
<script src="{{ asset('website/assets/js/cookie-consent.js') }}?v={{ filemtime(public_path('website/assets/js/cookie-consent.js')) }}"></script>
<script src="{{ asset('website/assets/js/main.js') }}?v={{ filemtime(public_path('website/assets/js/main.js')) }}"></script>
@stack('scripts')
</body>
</html>
