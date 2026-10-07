@extends('website.info-layout')

@section('page_title', 'About Us')
@section('page_description', 'Learn about Smart Car Rental and how our self-drive rental service works.')
@section('heading', 'About Us')
@section('intro', 'A self-drive car should make it easier to travel on your own schedule. Smart Car Rental helps drivers find a suitable car, understand the booking details, and plan their trip with clear communication.')

@section('content')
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
@endsection
