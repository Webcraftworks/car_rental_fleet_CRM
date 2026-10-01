@php
    $images = $vehicle->images;
    $vehicleName = $vehicle->name ?: trim(($vehicle->make ?? '').' '.($vehicle->model ?? ''));
    $message = rawurlencode('Hello Smart Car Rental, please share the current availability and daily rate for '.$vehicleName.'.');
@endphp

<article class="public-car-card">
    <div class="public-car-media">
        @if($images->count() > 1)
            <div id="publicVehicleGallery{{ $vehicle->id }}" class="carousel slide public-car-carousel" data-bs-ride="carousel" data-bs-interval="3500" data-bs-pause="hover">
                <div class="carousel-inner h-100">
                    @foreach($images as $imageIndex => $image)
                        <div class="carousel-item h-100 {{ $imageIndex === 0 ? 'active' : '' }}">
                            <img src="{{ asset('storage/'.$image->path) }}" alt="{{ $vehicleName }} photo {{ $imageIndex + 1 }}" loading="lazy">
                        </div>
                    @endforeach
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#publicVehicleGallery{{ $vehicle->id }}" data-bs-slide="prev" aria-label="Previous {{ $vehicleName }} photo">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#publicVehicleGallery{{ $vehicle->id }}" data-bs-slide="next" aria-label="Next {{ $vehicleName }} photo">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                </button>
            </div>
        @elseif($images->count() === 1)
            <img src="{{ asset('storage/'.$images->first()->path) }}" alt="{{ $vehicleName }}" loading="lazy">
        @else
            <div class="public-car-no-image"><i class="bi bi-car-front-fill"></i><span>Photo coming soon</span></div>
        @endif
        <span class="public-car-availability"><i class="bi bi-check-circle-fill"></i> Available</span>
    </div>

    <div class="public-car-body">
        <div class="public-car-title-row">
            <div>
                <h2>{{ $vehicleName ?: 'Self-drive car' }}</h2>
                @if($vehicle->variant || $vehicle->year)
                    <p>{{ $vehicle->variant }}@if($vehicle->variant && $vehicle->year) · @endif{{ $vehicle->year }}</p>
                @endif
            </div>
            <div class="public-car-price">
                @if((float) $vehicle->daily_rate > 0)
                    <strong>{{ $crmCurrencySymbol }}{{ number_format((float) $vehicle->daily_rate, 0) }}</strong><small>/ day</small>
                @else
                    <strong class="price-on-request">Price on request</strong>
                @endif
            </div>
        </div>

        <div class="public-car-specs">
            @if($vehicle->fuel_type)<span><i class="bi bi-fuel-pump"></i>{{ $vehicle->fuel_type }}</span>@endif
            @if($vehicle->seating_capacity)<span><i class="bi bi-people"></i>{{ $vehicle->seating_capacity }} seats</span>@endif
            @if($vehicle->category)<span><i class="bi bi-tag"></i>{{ $vehicle->category }}</span>@endif
        </div>

        <a class="public-car-cta" href="https://wa.me/9178276212249?text={{ $message }}" target="_blank" rel="noopener noreferrer">
            <i class="bi bi-whatsapp"></i> Check availability
        </a>
    </div>
</article>
