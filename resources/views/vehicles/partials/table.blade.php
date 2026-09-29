<div class="table-responsive crm-table-responsive">
    <table class="table crm-users-table align-middle mb-0">
        <thead>
            <tr>
                <th>Vehicle <span class="crm-hindi-translation">(गाड़ी)</span></th>
                <th>Registration <span class="crm-hindi-translation">(पंजीकरण)</span></th>
                <th>Owner <span class="crm-hindi-translation">(मालिक)</span></th>
                <th>Year / Fuel <span class="crm-hindi-translation">(वर्ष / ईंधन)</span></th>
                <th>Monthly Rent <span class="crm-hindi-translation">(मासिक किराया)</span></th>
                <th>Status <span class="crm-hindi-translation">(स्थिति)</span></th>
                <th class="text-end">Actions <span class="crm-hindi-translation">(काम)</span></th>
            </tr>
        </thead>
        <tbody>
            @forelse($vehicles as $vehicle)
                @php
                    $statusClass = match ($vehicle->status) {
                        'available', 'rented' => 'crm-status-active',
                        'reserved', 'maintenance' => 'crm-status-pending',
                        'damaged' => 'crm-status-danger',
                        default => 'crm-status-inactive',
                    };
                @endphp
                <tr>
                    <td>
                        <div class="crm-user-table-profile">
                            <div class="crm-table-avatar"><i class="bi bi-car-front"></i></div>
                            <div>
                                <div class="crm-table-user-name">{{ $vehicle->name }}</div>
                                <div class="crm-table-user-id">{{ $vehicle->variant ?: $vehicle->category ?: 'Fleet vehicle' }}@if(!$vehicle->variant && !$vehicle->category) <span class="crm-hindi-translation">(वाहन)</span>@endif</div>
                            </div>
                        </div>
                    </td>
                    <td><span class="crm-table-email">{{ $vehicle->registration_number }}</span></td>
                    <td>
                        <div class="crm-table-user-name">{{ $vehicle->owner?->name ?? 'Owner removed' }}</div>
                        <div class="crm-table-user-id">{{ $vehicle->make }} {{ $vehicle->model }}</div>
                    </td>
                    <td>
                        <div>{{ $vehicle->year ?: 'Year not set' }}</div>
                        <div class="crm-table-date">{{ $vehicle->fuel_type ?: 'Fuel not set' }}</div>
                    </td>
                    <td>{{ $crmCurrencySymbol }}{{ number_format((float) $vehicle->monthly_owner_rent, 2) }}</td>
                    <td>
                        <span class="crm-status-badge {{ $statusClass }}">
                            <span class="crm-status-dot"></span>{{ ucfirst(str_replace('_', ' ', $vehicle->status)) }}
                        </span>
                    </td>
                    <td>
                        <div class="crm-table-actions justify-content-end">
                            @can('permission', 'vehicles.view')
                                <a href="{{ route('vehicles.show', $vehicle) }}" class="crm-table-action edit" title="View Vehicle" data-bs-toggle="tooltip" aria-label="View vehicle">
                                    <i class="bi bi-eye"></i>
                                </a>
                            @endcan
                            @can('permission', 'vehicles.edit')
                                <a href="{{ route('vehicles.edit', $vehicle) }}" class="crm-table-action edit" title="Edit Vehicle" data-bs-toggle="tooltip" aria-label="Edit vehicle">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="crm-table-action status" title="Change status" data-bs-toggle="tooltip" data-crm-action="status" data-id="{{ $vehicle->id }}" data-current-status="{{ $vehicle->status }}" data-name="{{ $vehicle->name }}" aria-label="Change vehicle status">
                                    <i class="bi bi-arrow-left-right"></i>
                                </button>
                            @endcan
                            @can('permission', 'vehicles.delete')
                                <button type="button" class="crm-table-action delete" title="Delete Vehicle" data-bs-toggle="tooltip" data-crm-action="delete" data-id="{{ $vehicle->id }}" data-name="{{ $vehicle->name }}" aria-label="Delete vehicle">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            @endcan
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">
                        <div class="crm-empty-state">
                            <div class="crm-state-icon"><i class="bi bi-car-front"></i></div>
                            <h6>No Vehicles Found <span class="crm-hindi-translation">(कोई गाड़ी नहीं मिली)</span></h6>
                            <p>No vehicles match the current search or filters <span class="crm-hindi-translation">(खोज या फ़िल्टर से कोई गाड़ी नहीं मिली)</span>.</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>