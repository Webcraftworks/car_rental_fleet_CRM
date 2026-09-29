@extends('layouts.app')

@section('title', 'Vehicle Rate List | Car Rental & Fleet CRM')

@section('content')
<div class="container-fluid">
    <div class="crm-module-header crm-animate-fade-up">
        <div>
            <h1 class="crm-page-title">Vehicle Rate List <span class="crm-hindi-translation">(गाड़ियों की रेट लिस्ट)</span></h1>
            <p class="crm-page-subtitle">View rental prices, fuel type, images and live fleet status.</p>
        </div>
        @can('permission', 'vehicles.create')
            <a href="{{ route('vehicles.create') }}" class="btn crm-primary-btn"><i class="bi bi-plus-lg me-1"></i>Add Vehicle</a>
        @endcan
    </div>

    <div class="crm-rate-list-grid crm-animate-fade-up">
        @forelse($vehicles as $vehicle)
            @php
                $status = $vehicle->status;
                $statusClass = match ($status) {
                    'available' => 'crm-status-active',
                    'reserved', 'rented', 'maintenance' => 'crm-status-pending',
                    'damaged' => 'crm-status-danger',
                    default => 'crm-status-inactive',
                };
                $images = $vehicle->images;
            @endphp
            <article class="crm-rate-card">
                <div class="crm-rate-card-media">
                    @if($images->count() > 1)
                        <div id="vehicleImages{{ $vehicle->id }}" class="carousel slide h-100" data-bs-ride="carousel" data-bs-interval="3500" data-bs-pause="hover">
                            <div class="carousel-indicators">
                                @foreach($images as $imageIndex => $image)
                                    <button type="button" data-bs-target="#vehicleImages{{ $vehicle->id }}" data-bs-slide-to="{{ $imageIndex }}" class="{{ $imageIndex === 0 ? 'active' : '' }}" aria-current="{{ $imageIndex === 0 ? 'true' : 'false' }}" aria-label="Vehicle image {{ $imageIndex + 1 }}"></button>
                                @endforeach
                            </div>
                            <div class="carousel-inner h-100">
                                @foreach($images as $imageIndex => $image)
                                    <div class="carousel-item h-100 {{ $imageIndex === 0 ? 'active' : '' }}">
                                        <img src="{{ asset('storage/'.$image->path) }}" alt="{{ $vehicle->name }} image {{ $imageIndex + 1 }}">
                                    </div>
                                @endforeach
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#vehicleImages{{ $vehicle->id }}" data-bs-slide="prev" aria-label="Previous vehicle image"><span class="carousel-control-prev-icon"></span></button>
                            <button class="carousel-control-next" type="button" data-bs-target="#vehicleImages{{ $vehicle->id }}" data-bs-slide="next" aria-label="Next vehicle image"><span class="carousel-control-next-icon"></span></button>
                        </div>
                    @elseif($images->count() === 1)
                        <img src="{{ asset('storage/'.$images->first()->path) }}" alt="{{ $vehicle->name }}">
                    @else
                        <div class="crm-rate-card-no-image"><i class="bi bi-car-front-fill"></i><span>No image</span></div>
                    @endif
                    <span class="crm-status-badge {{ $statusClass }} crm-rate-card-status"><span class="crm-status-dot"></span>{{ ucfirst($status) }}</span>
                </div>
                <div class="crm-rate-card-body">
                    <div class="d-flex align-items-start justify-content-between gap-3">
                        <div>
                            <h2>{{ $vehicle->name ?: 'Unnamed vehicle' }}</h2>
                            <p class="crm-rate-card-registration">{{ $vehicle->registration_number ?: 'Registration not set' }}</p>
                        </div>
                        <div class="crm-rate-card-price">{{ $crmCurrencySymbol }}{{ number_format((float) $vehicle->daily_rate, 2) }}<small>/day</small></div>
                    </div>
                    <div class="crm-rate-card-meta">
                        <span><i class="bi bi-fuel-pump"></i>{{ $vehicle->fuel_type ?: 'Fuel not set' }}</span>
                        <span><i class="bi bi-people"></i>{{ $vehicle->seating_capacity ?: '-' }} seats</span>
                        <span><i class="bi bi-tag"></i>{{ $vehicle->category ?: 'Fleet' }}</span>
                    </div>
                    <div class="crm-rate-card-actions">
                        @if($status === 'available')
                            @can('permission', 'rentals.create')
                                <a href="{{ route('rentals.create', ['vehicle_id' => $vehicle->id]) }}" class="btn crm-primary-btn flex-grow-1"><i class="bi bi-calendar2-plus me-1"></i>Book Now</a>
                            @endcan
                        @else
                            <span class="crm-rate-card-unavailable"><i class="bi bi-info-circle me-1"></i>{{ ucfirst($status) }} - not available</span>
                        @endif
                        @can('permission', 'vehicles.view')
                            <a href="{{ route('vehicles.show', $vehicle) }}" class="btn crm-secondary-btn" title="View vehicle" data-bs-toggle="tooltip" aria-label="View vehicle"><i class="bi bi-eye"></i></a>
                        @endcan
                    </div>
                </div>
            </article>
        @empty
            <div class="crm-empty-state crm-rate-list-empty">
                <div class="crm-state-icon"><i class="bi bi-car-front"></i></div>
                <h6>No vehicles added yet</h6>
                <p>Add a vehicle to start building the rate list.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
