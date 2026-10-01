@extends('website.info-layout')

@section('page_title', 'Our Cars')
@section('page_description', 'Browse currently available self-drive cars, daily rates, vehicle details, and photos.')
@section('heading', 'Our Cars')
@section('intro', 'Browse the cars currently available for self-drive rental. Daily rates and specifications are shown from our live fleet; contact us to confirm dates and booking details.')

@section('content')
  <div class="public-cars-toolbar">
    <p><i class="bi bi-check-circle-fill"></i> Showing vehicles currently marked available</p>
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
@endsection
