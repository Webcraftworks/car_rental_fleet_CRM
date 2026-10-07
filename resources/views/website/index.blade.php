<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="description" content="Smart Car Rental - Premium self-drive car rentals with flexible plans, transparent pricing and 24/7 support.">
  <title>{{ $crmSettings['company_name'] }} | Self Drive. More Freedom.</title>

  @if(!empty($crmSettings['favicon_path']))
    <link rel="icon" href="{{ asset('storage/'.$crmSettings['favicon_path']) }}">
  @endif
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
  <link href="{{ asset('website/assets/css/style.css') }}?v={{ filemtime(public_path('website/assets/css/style.css')) }}" rel="stylesheet">
</head>
<body data-whatsapp-number="{{ preg_replace('/\D+/', '', (string) $crmSettings['contact_whatsapp_number']) }}">

<!-- Announcement -->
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

<!-- Header -->
<header class="site-header" id="siteHeader">
  <nav class="navbar navbar-expand-lg">
    <div class="container-fluid px-lg-4">
      <a class="navbar-brand brand" href="#home">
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
          <li class="nav-item"><a class="nav-link active" href="#home">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('website.cars') }}">Our Cars</a></li>
          <li class="nav-item"><a class="nav-link" href="#why-us">Why Us</a></li>
          <li class="nav-item"><a class="nav-link" href="#how-it-works">How It Works</a></li>
          <li class="nav-item"><a class="nav-link" href="#reviews">Reviews</a></li>
          <li class="nav-item"><a class="nav-link" href="#faqs">FAQs</a></li>
          <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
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

<main id="home">

  <!-- Hero -->
  <section class="hero-section">
    <picture>
      <source media="(max-width: 767px)" srcset="{{ asset('website/assets/banner-mobile.png') }}">
      <img class="hero-banner" src="{{ asset('website/assets/banner-desktop.png') }}" alt="Smart Car Rental">
    </picture>
    <div class="hero-overlay"></div>
    <div class="hero-content container-fluid">
      <div class="hero-copy" data-aos="fade-right" data-aos-duration="900">
        <div class="eyebrow">SELF DRIVE &nbsp; | &nbsp; FLEXIBLE &nbsp; | &nbsp; AFFORDABLE</div>
        <h1>Drive Your Way<br><span>Explore Without Limits</span></h1>
        <p>Premium self-drive cars for your every journey.<br class="d-none d-md-block"> Comfort, freedom and convenience at your fingertips.</p>

        <div class="hero-points">
          <div><i class="bi bi-car-front-fill"></i><b>Wide Range</b><small>of Cars</small></div>
          <div><i class="bi bi-currency-rupee"></i><b>Affordable</b><small>Plans</small></div>
          <div><i class="bi bi-shield-check"></i><b>Well-Maintained</b><small>&amp; Safe</small></div>
          <div><i class="bi bi-geo-alt-fill"></i><b>Flexible</b><small>Rental Terms</small></div>
        </div>

        <div class="hero-buttons">
          <a href="#" class="btn btn-whatsapp magnetic js-whatsapp-general"><i class="bi bi-whatsapp me-2"></i>WhatsApp Now</a>
          <a href="tel:{{ preg_replace('/\D+/', '', (string) ($crmSettings['contact_phone'] ?: $crmSettings['contact_whatsapp_number'])) }}" class="btn btn-outline-maroon magnetic"><i class="bi bi-telephone-fill me-2"></i>Call Now</a>
        </div>
      </div>
    </div>
    <div class="hero-scroll"><span>SCROLL</span><i class="bi bi-mouse"></i></div>
  </section>

  <!-- Latest available cars -->
  <section class="cars-section section-pad" id="cars">
    <div class="container-fluid px-lg-5">
      <div class="section-heading" data-aos="fade-up">
        <div>
          <div class="mini-label">CHOOSE YOUR RIDE</div>
          <h2>Our <span>Cars &amp; Pricing</span></h2>
          <p>Latest available vehicles from our live fleet.</p>
        </div>
        <a class="pricing-note" href="{{ route('website.cars') }}"><i class="bi bi-car-front-fill"></i> View all available cars <i class="bi bi-arrow-up-right"></i></a>
      </div>

      <div class="public-cars-grid home-featured-cars">
        @forelse($featuredCars as $vehicle)
          @include('website.partials.vehicle-card', ['vehicle' => $vehicle])
        @empty
          <div class="public-cars-empty">
            <span><i class="bi bi-car-front"></i></span>
            <h2>No cars available right now</h2>
            <p>Check back soon or message us to ask about upcoming availability.</p>
            <a class="btn btn-maroon" href="#contact">Contact us</a>
          </div>
        @endforelse
      </div>

      <div class="home-cars-cta" data-aos="fade-up">
        <span class="home-cars-icon"><i class="bi bi-car-front-fill"></i></span>
        <div>
          <h3>Explore the full fleet</h3>
          <p>Browse every available car, daily rate, specification, and photo.</p>
        </div>
        <a href="{{ route('website.cars') }}" class="btn btn-maroon">View all cars <i class="bi bi-arrow-right ms-1"></i></a>
      </div>
    </div>
  </section>

  <!-- Feature strip -->
  <section class="feature-strip">
    <div class="container-fluid px-lg-5">
      <div class="row g-0">
        <div class="col-6 col-lg"><div class="feature-item"><i class="bi bi-car-front-fill"></i><span>Latest Model Cars</span></div></div>
        <div class="col-6 col-lg"><div class="feature-item"><i class="bi bi-tools"></i><span>Regularly Serviced</span></div></div>
        <div class="col-6 col-lg"><div class="feature-item"><i class="bi bi-headset"></i><span>24/7 Customer Support</span></div></div>
        <div class="col-6 col-lg"><div class="feature-item"><i class="bi bi-calendar-check"></i><span>Flexible Rental Plans</span></div></div>
        <div class="col-12 col-lg"><div class="feature-item"><i class="bi bi-file-earmark-text"></i><span>No Hidden Charges</span></div></div>
      </div>
    </div>
  </section>

  <!-- How it works -->
  <section class="how-section" id="how-it-works">
    <div class="how-bg"></div>
    <div class="container-fluid px-lg-5 position-relative">
      <div class="section-heading light" data-aos="fade-up">
        <div>
          <div class="mini-label">SIMPLE &amp; QUICK</div>
          <h2>How It <span>Works</span></h2>
          <p>Get your self-drive car in just a few simple steps.</p>
        </div>
      </div>
      <div class="steps-row">
        <div class="step" data-aos="fade-up" data-aos-delay="50"><div class="step-no">01</div><div><h3>Choose Your Car</h3><p>Select from our wide range of cars.</p></div></div>
        <div class="step-arrow"><i class="bi bi-arrow-right"></i></div>
        <div class="step" data-aos="fade-up" data-aos-delay="150"><div class="step-no">02</div><div><h3>Contact Us</h3><p>Reach out via WhatsApp or call.</p></div></div>
        <div class="step-arrow"><i class="bi bi-arrow-right"></i></div>
        <div class="step" data-aos="fade-up" data-aos-delay="250"><div class="step-no">03</div><div><h3>Confirm Details</h3><p>Share your documents and rental duration.</p></div></div>
        <div class="step-arrow"><i class="bi bi-arrow-right"></i></div>
        <div class="step" data-aos="fade-up" data-aos-delay="350"><div class="step-no">04</div><div><h3>Pick &amp; Drive</h3><p>Complete the process and enjoy your journey.</p></div></div>
      </div>
    </div>
  </section>

  <!-- Why us -->
  <section class="why-section section-pad" id="why-us">
    <div class="container-fluid px-lg-5">
      <div class="row align-items-center g-5">
        <div class="col-lg-6" data-aos="fade-right">
          <div class="mini-label">WHY SMART CAR RENTAL?</div>
          <h2>Freedom on the road,<br><span>confidence in every drive.</span></h2>
          <p class="lead-copy">Experience hassle-free self-drive car rentals with complete freedom and peace of mind.</p>
          <div class="why-grid">
            <div class="why-item"><i class="bi bi-currency-rupee"></i><strong>Affordable<br>Daily Rates</strong></div>
            <div class="why-item"><i class="bi bi-shield-check"></i><strong>Well-Maintained<br>&amp; Clean</strong></div>
            <div class="why-item"><i class="bi bi-car-front"></i><strong>Wide Range<br>of Vehicles</strong></div>
            <div class="why-item"><i class="bi bi-geo-alt"></i><strong>Flexible<br>Pickup Options</strong></div>
            <div class="why-item"><i class="bi bi-headset"></i><strong>24/7<br>Support</strong></div>
          </div>
        </div>
        <div class="col-lg-6" data-aos="fade-left">
          <div class="stats-card">
            <div class="stat"><strong class="counter" data-target="250">0</strong><span>+</span><small>Cars in Fleet</small></div>
            <div class="stat"><strong class="counter" data-target="5000">0</strong><span>+</span><small>Happy Customers</small></div>
            <div class="stat"><strong class="counter" data-target="24">0</strong><span>/7</span><small>Customer Support</small></div>
            <div class="stat"><strong class="counter" data-target="10">0</strong><span>+</span><small>Pickup Locations</small></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Reviews -->
  <section class="reviews-section section-pad" id="reviews">
    <div class="container-fluid px-lg-5">
      <div class="section-heading" data-aos="fade-up">
        <div>
          <div class="mini-label">REAL EXPERIENCES</div>
          <h2>Our <span>Happy Customers</span></h2>
        </div>
        <div class="review-arrows">
          <button class="review-prev" aria-label="Previous"><i class="bi bi-chevron-left"></i></button>
          <button class="review-next" aria-label="Next"><i class="bi bi-chevron-right"></i></button>
        </div>
      </div>

      <div id="testimonialCarousel" class="carousel slide testimonial-carousel" data-bs-ride="carousel" data-bs-interval="3500">
        <div class="carousel-inner">
          <div class="carousel-item active">
            <div class="row g-3">
              <div class="col-md-4"><article class="review-card"><div class="avatar">RS</div><div><h4>Rahul Sharma</h4><small>Delhi</small><div class="stars">★★★★★</div></div><p>“Excellent service and well-maintained cars. Highly recommended.”</p></article></div>
              <div class="col-md-4"><article class="review-card"><div class="avatar">PM</div><div><h4>Priya Mehta</h4><small>Noida</small><div class="stars">★★★★★</div></div><p>“Great experience! Smooth booking process and no hidden charges.”</p></article></div>
              <div class="col-md-4"><article class="review-card"><div class="avatar">AK</div><div><h4>Aman Khan</h4><small>Gurgaon</small><div class="stars">★★★★★</div></div><p>“Cars were in great condition and the support team was very helpful.”</p></article></div>
            </div>
          </div>
          <div class="carousel-item">
            <div class="row g-3">
              <div class="col-md-4"><article class="review-card"><div class="avatar">NK</div><div><h4>Neha Kapoor</h4><small>Delhi</small><div class="stars">★★★★★</div></div><p>“Pickup was quick and the car was spotless. Will book again.”</p></article></div>
              <div class="col-md-4"><article class="review-card"><div class="avatar">VR</div><div><h4>Vikas Raj</h4><small>Faridabad</small><div class="stars">★★★★★</div></div><p>“Very transparent pricing and responsive WhatsApp support.”</p></article></div>
              <div class="col-md-4"><article class="review-card"><div class="avatar">AS</div><div><h4>Anjali Singh</h4><small>Noida</small><div class="stars">★★★★★</div></div><p>“Loved the flexibility. The complete experience felt premium.”</p></article></div>
            </div>
          </div>
        </div>
        <div class="carousel-indicators custom-indicators">
          <button type="button" data-bs-target="#testimonialCarousel" data-bs-slide-to="0" class="active"></button>
          <button type="button" data-bs-target="#testimonialCarousel" data-bs-slide-to="1"></button>
        </div>
      </div>
    </div>
  </section>

  <!-- FAQs -->
  <section class="faq-section section-pad" id="faqs">
    <div class="container-fluid px-lg-5">
      <div class="text-center section-heading-center" data-aos="fade-up">
        <div class="mini-label">HAVE QUESTIONS?</div>
        <h2>Frequently Asked <span>Questions</span></h2>
      </div>
      <div class="accordion faq-accordion mx-auto" id="faqAccordion" data-aos="fade-up">
        <div class="accordion-item"><h2 class="accordion-header"><button class="accordion-button" data-bs-toggle="collapse" data-bs-target="#faq1">What documents are required?</button></h2><div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion"><div class="accordion-body">A valid driving licence, government ID and the requested security/deposit documents are required. Exact requirements can vary by vehicle and rental duration.</div></div></div>
        <div class="accordion-item"><h2 class="accordion-header"><button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq2">Do you offer flexible rental periods?</button></h2><div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion"><div class="accordion-body">Yes. Daily, weekly and monthly rental options can be offered depending on vehicle availability.</div></div></div>
        <div class="accordion-item"><h2 class="accordion-header"><button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq3">Is there any hidden charge?</button></h2><div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion"><div class="accordion-body">The booking amount and applicable terms should be confirmed before pickup. The page is designed around transparent pricing and no surprise charges.</div></div></div>
        <div class="accordion-item"><h2 class="accordion-header"><button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq4">How can I book a car?</button></h2><div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion"><div class="accordion-body">Use the Book Now, WhatsApp or Call Now buttons. Your team can then confirm availability, documents, pricing and pickup details.</div></div></div>
      </div>
    </div>
  </section>

  <!-- Contact CTA -->
  <section class="contact-cta" id="contact">
    <div class="container-fluid px-lg-5">
      <div class="cta-inner" data-aos="zoom-in">
        <div><div class="mini-label light-label">READY TO HIT THE ROAD?</div><h2>Book your car.<br><span>Start your journey.</span></h2></div>
        <div class="cta-actions">
          <a href="#" class="btn btn-whatsapp magnetic js-whatsapp-general"><i class="bi bi-whatsapp me-2"></i>WhatsApp Now</a>
          <a href="tel:{{ preg_replace('/\D+/', '', (string) ($crmSettings['contact_phone'] ?: $crmSettings['contact_whatsapp_number'])) }}" class="btn btn-light-red magnetic"><i class="bi bi-telephone-fill me-2"></i>{{ $crmSettings['contact_phone'] ?: $crmSettings['contact_whatsapp_number'] }}</a>
        </div>
      </div>
    </div>
  </section>
</main>

@include('website.partials.site-footer')
@include('website.partials.cookie-consent')
@include('website.partials.website-lead-modal')

<button id="backToTop" aria-label="Back to top"><i class="bi bi-arrow-up"></i></button>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script src="{{ asset('website/assets/js/website-leads.js') }}?v={{ filemtime(public_path('website/assets/js/website-leads.js')) }}"></script>
<script src="{{ asset('website/assets/js/cookie-consent.js') }}?v={{ filemtime(public_path('website/assets/js/cookie-consent.js')) }}"></script>
<script src="{{ asset('website/assets/js/main.js') }}?v={{ filemtime(public_path('website/assets/js/main.js')) }}"></script>
</body>
</html>
