@extends('website.layouts.app')

@section('document_title', 'Privacy Policy | '.$crmSettings['company_name'])
@section('meta_description', 'How information shared through self-drive rental enquiries is used.')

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
        <h1 id="infoHeroTitle">Privacy Policy</h1>
        <p class="info-intro">This notice explains how information you choose to share with us may be used when you enquire about a self-drive booking.</p>
      </div>
    </div>
  </section>

  <main class="info-main container">
    <div class="info-content">
      <a class="info-back" href="{{ route('website.home') }}"><i class="bi bi-arrow-left"></i> Back to home</a>
  <section class="info-section">
    <h2>Information you choose to share</h2>
    <p>When you contact us by phone, email, or WhatsApp, you may choose to share your name, contact details, travel dates, vehicle preferences, and booking questions. We use the information you provide to respond to your enquiry and coordinate a reservation.</p>
  </section>

  <section class="info-section">
    <h2>How information is used</h2>
    <p>If you submit your phone number using “Book this car”, we store that number together with the selected car in our CRM so our team can respond to your enquiry. When you continue, a WhatsApp message with the car details opens for you to send. Information relevant to a reservation may also be used to confirm availability and booking details, coordinate vehicle handover, provide booking-related assistance, and maintain business records as required.</p>
  </section>

  <section class="info-section">
    <h2>Service providers and external links</h2>
    <p>Information may be accessed by team members involved in responding to your enquiry or managing a reservation, and may be disclosed where required by applicable law. If you choose to contact us using WhatsApp, your use of that service is also subject to WhatsApp's own terms and privacy information.</p>
  </section>

  <section class="info-section">
    <h2>Cookies and consent choices</h2>
    <p>Essential browser storage supports core website and security functions and remembers your cookie choice. Optional preferences, analytics, and marketing categories are off unless you choose them; optional analytics and marketing tools are not currently enabled on this website. When you make or update a choice, we record the selected categories, the page path, date and time, and browser user-agent against a random visitor ID so the choice can be reviewed in our CRM. This consent log does not include your name, email address, or IP address. The visitor ID and your saved choice are kept in your browser storage so we can remember your selection. You can revisit or change your choice at any time using “Cookie settings” in the website footer.</p>
  </section>

  <section class="info-section">
    <h2>Retention and your requests</h2>
    <p>Business records are retained as needed for the enquiry, reservation, and applicable record-keeping requirements. For a question or a request to correct your contact details, please get in touch using the contact information below.</p>
  </section>

  <section class="info-section">
    <h2>Contact</h2>
    <p>Questions about this notice can be sent to <a href="tel:{{ preg_replace('/\D+/', '', (string) ($crmSettings['contact_phone'] ?: $crmSettings['contact_whatsapp_number'])) }}">{{ $crmSettings['contact_phone'] ?: $crmSettings['contact_whatsapp_number'] }}</a>@if($crmSettings['contact_email']) or <a href="mailto:{{ $crmSettings['contact_email'] }}">{{ $crmSettings['contact_email'] }}</a>@endif.</p>
  </section>
    </div>
  </main>
@endsection
