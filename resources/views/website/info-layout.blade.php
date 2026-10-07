<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="description" content="@yield('page_description', 'Information about Smart Car Rental self-drive bookings and policies.')">
  <title>@yield('page_title') | {{ $crmSettings['company_name'] }}</title>
  @if(!empty($crmSettings['favicon_path']))
    <link rel="icon" href="{{ asset('storage/'.$crmSettings['favicon_path']) }}">
  @endif
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="{{ asset('website/assets/css/style.css') }}?v={{ filemtime(public_path('website/assets/css/style.css')) }}" rel="stylesheet">
</head>
<body data-whatsapp-number="{{ preg_replace('/\D+/', '', (string) $crmSettings['contact_whatsapp_number']) }}">
<header class="info-header">
  <div class="container info-header-inner">
    <a class="brand" href="{{ route('website.home') }}">
      @if(!empty($crmSettings['logo_path']))
        <img class="website-brand-logo" src="{{ asset('storage/'.$crmSettings['logo_path']) }}" alt="{{ $crmSettings['company_name'] }}">
      @else
        <span class="website-brand-name">{{ $crmSettings['company_name'] }}</span>
      @endif
    </a>
    <nav class="info-header-links" aria-label="Website navigation">
      <a href="{{ route('website.cars') }}">Our Cars</a>
      <a href="{{ route('website.home') }}#how-it-works">How It Works</a>
      <a href="{{ route('website.home') }}#contact">Contact</a>
    </nav>
  </div>
</header>

<section class="info-hero" aria-labelledby="infoHeroTitle">
  <picture class="info-hero-media">
    <source media="(max-width: 767px)" srcset="{{ asset('website/assets/banner-mobile.png') }}">
    <img src="{{ asset('website/assets/banner-desktop.png') }}" alt="Self-drive car rental in the city">
  </picture>
  <div class="info-hero-overlay"></div>
  <div class="container info-hero-inner">
    <div class="info-hero-copy">
      <div class="mini-label">{{ $crmSettings['company_name'] }}</div>
      <h1 id="infoHeroTitle">@yield('heading')</h1>
      <p class="info-intro">@yield('intro')</p>
    </div>
  </div>
</section>

<main class="info-main container {{ request()->routeIs('website.cars') ? 'info-main-catalog' : '' }}">
  <div class="info-content">
    <a class="info-back" href="{{ route('website.home') }}"><i class="bi bi-arrow-left"></i> Back to home</a>
    @yield('content')
  </div>
</main>

@include('website.partials.site-footer')
@include('website.partials.cookie-consent')
@if(request()->routeIs('website.cars'))
@include('website.partials.website-lead-modal')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('website/assets/js/website-leads.js') }}?v={{ filemtime(public_path('website/assets/js/website-leads.js')) }}"></script>
@endif
<script src="{{ asset('website/assets/js/cookie-consent.js') }}?v={{ filemtime(public_path('website/assets/js/cookie-consent.js')) }}"></script>
</body>
</html>
