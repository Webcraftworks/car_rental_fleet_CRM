@extends('website.layouts.app')

@section('document_title', 'Self Drive Car Rental Delhi & Ghaziabad | '.$crmSettings['company_name'])
@section('meta_description', 'Looking for self drive car rental in Delhi or Ghaziabad? Browse available cars, compare daily rates and contact '.$crmSettings['company_name'].' to confirm dates, pickup options and booking details.')
@push('styles')
  <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
@endpush

@section('content')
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
        <div class="eyebrow">SELF DRIVE1111 &nbsp; | &nbsp; FLEXIBLE &nbsp; | &nbsp; AFFORDABLE</div>
        <h1>Self Drive Car Rental<br><span>Delhi &amp; Ghaziabad</span></h1>
        <p>Find self-drive cars for Delhi and Ghaziabad, browse current daily rates and ask our team about availability and pickup options in both areas.<br class="d-none d-md-block"> Confirm your dates and booking details with us.</p>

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

@endsection

@push('scripts')
  <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
@endpush
