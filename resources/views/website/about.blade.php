@extends('website.layouts.app')

@section('document_title', 'About Us | '.$crmSettings['company_name'])
@section('meta_description', 'Learn about Smart Car Rental and how our self-drive rental service works.')

@section('content')
  <section class="info-hero" aria-labelledby="infoHeroTitle">
    <picture class="info-hero-media">
      <source media="(max-width: 767px)" srcset="{{ asset('website/assets/banner-mobile.png') }}">
      <img src="{{ asset('website/assets/banner-desktop.png') }}" alt="Self-drive car rental in the city">
    </picture>
    <div class="info-hero-overlay"></div>
    <div class="container info-hero-inner">
      <div class="info-hero-copy">
        <div class="mini-label">{{ $crmSettings['company_name'] }}</div>
        <h1 id="infoHeroTitle">About Us</h1>
        <p class="info-intro">A self-drive car should make it easier to travel on your own schedule. Smart Car Rental helps drivers find a suitable car, understand the booking details, and plan their trip with clear communication.</p>
      </div>
    </div>
  </section>

  <main class="info-main container">
    <div class="info-content">
      <a class="info-back" href="{{ route('website.home') }}"><i class="bi bi-arrow-left"></i> Back to home</a>
  <section class="info-section">
    <h2>What self-drive means</h2>
    <p>With a self-drive rental, the approved customer drives the rented vehicle. A chauffeur is not included. The person making the booking is responsible for ensuring that every driver is authorised, properly licensed, and follows the rental terms confirmed for that booking.</p>
  </section>

  <section class="info-section">
    <h2>How a booking works</h2>
    <ul>
      <li>Choose a vehicle and tell us your planned dates and trip requirements.</li>
      <li>We confirm availability, rental duration, price, any security amount, and applicable conditions before the booking is final.</li>
      <li>Complete the requested driver and identity verification before pickup.</li>
      <li>Review the vehicle condition and handover details, then return it at the agreed time and location.</li>
    </ul>
  </section>

  <section class="info-section">
    <h2>Our approach</h2>
    <p>We aim to make the important details easy to discuss before a trip: which car is available, what the booking includes, where pickup and return happen, and who to contact if plans change. Vehicle availability and individual rental conditions can vary, so the written booking confirmation is the reference for each trip.</p>
  </section>

  <section class="info-section">
    <h2>Talk to us</h2>
    <p>For availability and booking questions, contact us at <a href="tel:{{ preg_replace('/\D+/', '', (string) ($crmSettings['contact_phone'] ?: $crmSettings['contact_whatsapp_number'])) }}">{{ $crmSettings['contact_phone'] ?: $crmSettings['contact_whatsapp_number'] }}</a>@if($crmSettings['contact_email']) or <a href="mailto:{{ $crmSettings['contact_email'] }}">{{ $crmSettings['contact_email'] }}</a>@endif. Visit us at {{ $crmSettings['contact_address'] }}.</p>
    <p>Explore <a href="{{ route('website.cars') }}">Our Cars</a>, read our <a href="{{ route('website.terms') }}">Terms &amp; Conditions</a> and <a href="{{ route('website.privacy') }}">Privacy Policy</a>, or <a href="{{ route('website.home') }}#contact">send us an enquiry</a>.</p>
  </section>
    </div>
  </main>
@endsection
