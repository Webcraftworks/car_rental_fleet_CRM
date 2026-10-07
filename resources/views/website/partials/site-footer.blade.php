@php
    $websitePhone = $crmSettings['contact_phone'] ?: $crmSettings['contact_whatsapp_number'];
    $websitePhoneLink = preg_replace('/\D+/', '', (string) $websitePhone);
    $websiteWhatsAppNumber = preg_replace('/\D+/', '', (string) $crmSettings['contact_whatsapp_number']);
    $websiteWhatsAppMessage = rawurlencode('Hi, I found your website and would like to enquire about a self-drive car rental. Please share available cars, rental rates, and booking details. Thank you.');
@endphp

<footer class="site-footer">
  <div class="container-fluid px-lg-5">
    <div class="row g-4">
      <div class="col-lg-4">
        <a class="brand footer-brand" href="{{ route('website.home') }}#home">
          @if(!empty($crmSettings['logo_path']))
            <img class="website-brand-logo" src="{{ asset('storage/'.$crmSettings['logo_path']) }}" alt="{{ $crmSettings['company_name'] }}" style="display:block;width:auto;height:auto;max-width:190px;max-height:64px;object-fit:contain">
          @else
            <span class="website-brand-name">{{ $crmSettings['company_name'] }}</span>
          @endif
        </a>
        <p class="footer-copy">Self Drive. More Freedom.<br>Premium cars, flexible plans and dependable support.</p>
      </div>
      <div class="col-6 col-lg-2">
        <h5>Explore</h5>
        <a href="{{ route('website.home') }}">Home</a>
        <a href="{{ route('website.cars') }}">Our Cars</a>
        <a href="{{ route('website.home') }}#how-it-works">How It Works</a>
        <a href="{{ route('website.home') }}#faqs">FAQs</a>
      </div>
      <div class="col-6 col-lg-2">
        <h5>Information</h5>
        <a href="{{ route('website.about') }}">About Us</a>
        <a href="{{ route('website.terms') }}">Terms &amp; Conditions</a>
        <a href="{{ route('website.privacy') }}">Privacy Policy</a>
        <a href="{{ route('website.home') }}#contact">Contact Us</a>
        <a href="#" class="js-cookie-settings">Cookie settings</a>
      </div>
      <div class="col-12 col-lg-4">
        <h5>Contact Us</h5>
        <a href="tel:{{ $websitePhoneLink }}"><i class="bi bi-telephone"></i> {{ $websitePhone }}</a>
        <a href="https://wa.me/{{ $websiteWhatsAppNumber }}?text={{ $websiteWhatsAppMessage }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-whatsapp"></i> Chat on WhatsApp</a>
        @if($crmSettings['contact_email'])
          <a href="mailto:{{ $crmSettings['contact_email'] }}"><i class="bi bi-envelope"></i> {{ $crmSettings['contact_email'] }}</a>
        @endif
        <span><i class="bi bi-geo-alt"></i> {{ $crmSettings['contact_address'] }}</span>
      </div>
    </div>
    <div class="footer-bottom">
      <span>© {{ date('Y') }} {{ $crmSettings['company_name'] }}. All Rights Reserved.</span>
      <span>Self Drive. More Freedom.</span>
      <span>Developed by <a href="https://elitewebs.in" target="_blank" rel="noopener noreferrer">Elite Webs</a></span>
    </div>
  </div>
</footer>

<div class="mobile-bottom-bar">
  <a href="https://wa.me/{{ $websiteWhatsAppNumber }}?text={{ $websiteWhatsAppMessage }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-whatsapp"></i> WhatsApp</a>
  <a href="https://wa.me/{{ $websiteWhatsAppNumber }}?text={{ rawurlencode('Hi, I found your website and would like to book a self-drive car. Please share available cars, rental rates, and booking details. My travel dates are: ___. Thank you.') }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-calendar-event"></i> Book Now</a>
  <a href="tel:{{ $websitePhoneLink }}"><i class="bi bi-telephone-fill"></i> Call Now</a>
</div>
