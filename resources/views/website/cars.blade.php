@extends('website.layouts.app')

@section('document_title', 'Self Drive Cars for Rent Delhi & Ghaziabad | '.$crmSettings['company_name'])
@section('meta_description', 'Browse self drive cars for Delhi and Ghaziabad. Compare available vehicles, photos and daily rates, then contact us to confirm dates, pickup options and booking details.')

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
        <h1 id="infoHeroTitle">Self Drive Cars for Rent in Delhi &amp; Ghaziabad</h1>
        <p class="info-intro">Browse currently available self-drive cars, photos and daily rates for Delhi and Ghaziabad. Contact us to confirm dates, pickup options and booking details in your area.</p>
      </div>
    </div>
  </section>

  <main class="info-main container info-main-catalog">
    <div class="info-content">
      <a class="info-back" href="{{ route('website.home') }}"><i class="bi bi-arrow-left"></i> Back to home</a>
  <div class="public-cars-toolbar">
    <p><i class="bi bi-check-circle-fill"></i> Showing self-drive vehicles currently marked available</p>
    <a href="{{ route('website.home') }}#contact">Need help choosing? Contact us <i class="bi bi-arrow-up-right"></i></a>
  </div>

  <div class="public-cars-grid">
    @forelse($vehicles as $vehicle)
      @include('website.partials.vehicle-card', ['vehicle' => $vehicle])
    @empty
      <div class="public-cars-empty">
        <span><i class="bi bi-car-front"></i></span>
        <h2>No cars available right now</h2>
        <p>Check back soon or message us to ask about upcoming availability.</p>
        <a class="btn btn-maroon" href="{{ route('website.home') }}#contact">Contact us</a>
      </div>
    @endforelse
  </div>

  @if($vehicles->hasPages())
    <div class="public-cars-pagination">{{ $vehicles->links('pagination::bootstrap-5') }}</div>
  @endif
    </div>
  </main>
@endsection
