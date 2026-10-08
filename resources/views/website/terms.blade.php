@extends('website.layouts.app')

@section('document_title', 'Terms & Conditions | '.$crmSettings['company_name'])
@section('meta_description', 'Information about self-drive vehicle enquiries and bookings with Smart Car Rental.')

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
        <h1 id="infoHeroTitle">Terms &amp; Conditions</h1>
        <p class="info-intro">Please review this information when enquiring about a self-drive rental. Vehicle, dates, price, and the applicable booking details are shared with you for review before your reservation is confirmed.</p>
      </div>
    </div>
  </section>

  <main class="info-main container">
    <div class="info-content">
      <a class="info-back" href="{{ route('website.home') }}"><i class="bi bi-arrow-left"></i> Back to home</a>
  <section class="info-section">
    <h2>1. Enquiries and reservations</h2>
    <p>A website message, call, or availability request starts an enquiry. Our team will confirm the selected vehicle, rental dates, charges, pickup and return arrangements, and applicable conditions with you. Your reservation is confirmed when we provide booking confirmation. The written rental agreement and booking confirmation contain the details that apply to your rental.</p>
  </section>

  <section class="info-section">
    <h2>2. Driver and documents</h2>
    <p>Before pickup, please provide the valid driving licence and identification documents requested for the booking. Any person who will drive the vehicle should be listed and approved in the rental agreement. Our team will share the applicable eligibility and document requirements during booking.</p>
  </section>

  <section class="info-section">
    <h2>3. Rental charges and payment</h2>
    <p>Before confirming, our team will share the rental price, payment schedule, security deposit if applicable, included usage, and any additional charges relevant to your selected vehicle and dates. These details will be recorded in your booking confirmation or rental agreement.</p>
  </section>

  <section class="info-section">
    <h2>4. Pickup, vehicle use, and return</h2>
    <p>Please collect and return the vehicle at the agreed location and time. At handover, you and our representative can review and record the vehicle condition, fuel level, and included items. Use the vehicle in accordance with applicable law and the rental agreement, and take reasonable care of it during the rental.</p>
    <p>If you need to change your return time, contact us as early as possible. Any extension depends on availability and confirmation by our team; applicable charges will be shared before the extension is agreed.</p>
  </section>

  <section class="info-section">
    <h2>5. Trip expenses and assistance</h2>
    <p>Your rental agreement or booking confirmation will explain how fuel, tolls, parking, traffic charges, and other trip expenses are handled. If the vehicle needs assistance during your rental, contact our team using the details provided with your booking. For an urgent incident, contact the relevant local emergency service as appropriate.</p>
  </section>

  <section class="info-section">
    <h2>6. Changes to a booking</h2>
    <p>Please contact our team to request a change to your dates, vehicle, or other booking details. We will confirm availability and any applicable change, cancellation, or refund terms for your reservation before processing a change.</p>
  </section>

  <section class="info-section">
    <h2>7. Website information</h2>
    <p>Vehicle listings help you explore available options. Availability and displayed details can change, so our team will confirm the vehicle and rate for your dates before your reservation is finalized. This website is for information and enquiries; the booking confirmation and rental agreement set out your reservation details.</p>
  </section>

  <section class="info-section">
    <h2>8. Contact</h2>
    <p>For questions about a booking, contact us at <a href="tel:{{ preg_replace('/\D+/', '', (string) ($crmSettings['contact_phone'] ?: $crmSettings['contact_whatsapp_number'])) }}">{{ $crmSettings['contact_phone'] ?: $crmSettings['contact_whatsapp_number'] }}</a>@if($crmSettings['contact_email']) or <a href="mailto:{{ $crmSettings['contact_email'] }}">{{ $crmSettings['contact_email'] }}</a>@endif.</p>
  </section>
    </div>
  </main>
@endsection
