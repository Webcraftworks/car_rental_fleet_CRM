<div class="announcement-bar">
  <div class="announcement-track">
    <span><i class="bi bi-stars"></i> Self Drive &nbsp; | &nbsp; Flexible &nbsp; | &nbsp; Affordable</span>
    <span><i class="bi bi-car-front-fill"></i> Latest Model Cars Available</span>
    <span><i class="bi bi-shield-check"></i> Well-Maintained &amp; Clean Cars</span>
    <span><i class="bi bi-headset"></i> 24/7 Customer Support</span>
    <span><i class="bi bi-tag-fill"></i> No Hidden Charges</span>
    <span><i class="bi bi-stars"></i> Self Drive &nbsp; | &nbsp; Flexible &nbsp; | &nbsp; Affordable</span>
    <span><i class="bi bi-car-front-fill"></i> Latest Model Cars Available</span>
  </div>
</div>

<header class="site-header" id="siteHeader">
  <nav class="navbar navbar-expand-lg">
    <div class="container-fluid px-lg-4">
      <a class="navbar-brand brand" href="{{ route('website.home') }}#home">
        @if(!empty($crmSettings['logo_path']))
          <img class="website-brand-logo" src="{{ asset('storage/'.$crmSettings['logo_path']) }}" alt="{{ $crmSettings['company_name'] }}" style="display:block;width:auto;height:auto;max-width:190px;max-height:64px;object-fit:contain">
        @else
          <span class="website-brand-name">{{ $crmSettings['company_name'] }}</span>
        @endif
      </a>

      <div class="d-flex align-items-center gap-2 d-lg-none">
        <a class="mobile-call" href="tel:{{ preg_replace('/\D+/', '', (string) ($crmSettings['contact_phone'] ?: $crmSettings['contact_whatsapp_number'])) }}" aria-label="Call {{ $crmSettings['contact_phone'] ?: $crmSettings['contact_whatsapp_number'] }}"><i class="bi bi-telephone-fill"></i></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Toggle navigation">
          <i class="bi bi-list"></i>
        </button>
      </div>

      <div class="collapse navbar-collapse" id="mainNav">
        <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link {{ request()->routeIs('website.home') ? 'active' : '' }}" href="{{ route('website.home') }}#home">Home</a></li>
          <li class="nav-item"><a class="nav-link {{ request()->routeIs('website.cars') ? 'active' : '' }}" href="{{ route('website.cars') }}">Our Cars</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('website.home') }}#why-us">Why Us</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('website.home') }}#how-it-works">How It Works</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('website.home') }}#reviews">Reviews</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('website.home') }}#faqs">FAQs</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('website.home') }}#contact">Contact</a></li>
        </ul>

        <div class="header-actions d-none d-lg-flex align-items-center">
          <a class="call-link" href="tel:{{ preg_replace('/\D+/', '', (string) ($crmSettings['contact_phone'] ?: $crmSettings['contact_whatsapp_number'])) }}">
            <i class="bi bi-telephone-fill"></i>
            <span><strong>{{ $crmSettings['contact_phone'] ?: $crmSettings['contact_whatsapp_number'] }}</strong><small>Call or WhatsApp</small></span>
          </a>
          <a class="btn btn-maroon btn-book magnetic js-book-whatsapp" href="#"><i class="bi bi-whatsapp me-2"></i>Book Now</a>
        </div>
      </div>
    </div>
  </nav>
</header>
