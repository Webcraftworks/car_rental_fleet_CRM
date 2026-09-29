<div class="table-responsive crm-table-responsive">
    <table class="table crm-users-table align-middle mb-0">
        <thead><tr><th>Booking <span class="crm-hindi-translation">(बुकिंग)</span></th><th>Customer <span class="crm-hindi-translation">(ग्राहक)</span></th><th>Vehicle <span class="crm-hindi-translation">(गाड़ी)</span></th><th>Rental Period <span class="crm-hindi-translation">(किराये की अवधि)</span></th><th>Total ({{ $crmCurrencySymbol }}) <span class="crm-hindi-translation">(कुल)</span></th><th>Status <span class="crm-hindi-translation">(स्थिति)</span></th><th class="text-end">Actions <span class="crm-hindi-translation">(कार्रवाई)</span></th></tr></thead>
        <tbody>
            @forelse($rentals as $rental)
                @php
                    $statusClass = match($rental->status) {
                        'confirmed' => 'crm-status-pending',
                        'ongoing', 'extended' => 'crm-status-active',
                        'completed' => 'crm-status-active',
                        'cancelled', 'overdue' => 'crm-status-danger',
                        default => 'crm-status-inactive',
                    };
                    $statusHindi = ['draft' => 'मसौदा', 'confirmed' => 'पुष्ट', 'ongoing' => 'जारी', 'extended' => 'बढ़ाया गया', 'completed' => 'पूरा', 'cancelled' => 'रद्द', 'overdue' => 'अतिदेय'][$rental->status] ?? '';
                @endphp
                <tr>
                    <td><div class="crm-table-user-name">{{ $rental->rental_number }}</div><div class="crm-table-user-id">{{ ucfirst(str_replace('_', ' ', $rental->rental_type)) }}</div></td>
                    <td><div class="crm-table-user-name">{{ $rental->customer?->name ?? 'Customer removed' }}</div><div class="crm-table-date">{{ $rental->customer?->phone }}</div></td>
                    <td><div class="crm-table-user-name">{{ $rental->vehicle?->name ?? 'Vehicle removed' }}</div><div class="crm-table-date">{{ $rental->vehicle?->registration_number }}</div></td>
                    <td><div>{{ $crmFormatDate($rental->starts_at, true, 'd M Y, H:i') }}</div><div class="crm-table-date">to {{ $crmFormatDate($rental->expected_return_at, true, 'd M Y, H:i') }}</div></td>
                    <td><div>{{ $crmCurrencySymbol }}{{ number_format((float) $rental->total_amount, 2) }}</div><div class="crm-table-date">Balance {{ $crmCurrencySymbol }}{{ number_format((float) $rental->balance_amount, 2) }}</div></td>
                    <td><span class="crm-status-badge {{ $statusClass }}"><span class="crm-status-dot"></span>{{ ucfirst(str_replace('_', ' ', $rental->status)) }} <span class="crm-hindi-translation">({{ $statusHindi }})</span></span></td>
                    <td><div class="crm-table-actions justify-content-end">
                        @can('permission', 'rentals.view')<a href="{{ route('rentals.show', $rental) }}" class="crm-table-action edit" title="View booking / बुकिंग देखें" aria-label="View booking" data-bs-toggle="tooltip"><i class="bi bi-eye"></i></a>@endcan
                        @can('permission', 'rentals.edit')<a href="{{ route('rentals.edit', $rental) }}" class="crm-table-action edit" title="Edit booking / बुकिंग संपादित करें" aria-label="Edit booking" data-bs-toggle="tooltip"><i class="bi bi-pencil"></i></a>@endcan
                        @can('permission', 'rentals.delete')
                            @if(in_array($rental->status, ['draft', 'cancelled'], true))<button type="button" class="crm-table-action delete" title="Remove booking / बुकिंग हटाएँ" aria-label="Remove booking" data-bs-toggle="tooltip" data-rental-delete data-id="{{ $rental->id }}" data-number="{{ $rental->rental_number }}"><i class="bi bi-trash3"></i></button>@endif
                        @endcan
                    </div></td>
                </tr>
            @empty
                <tr><td colspan="7"><div class="crm-empty-state"><div class="crm-state-icon"><i class="bi bi-calendar2-check"></i></div><h6>No Rentals Found <span class="crm-hindi-translation">(कोई बुकिंग नहीं मिली)</span></h6><p>No rentals match your search or filters <span class="crm-hindi-translation">(खोज या फ़िल्टर से कोई बुकिंग नहीं मिली)</span>.</p></div></td></tr>
            @endforelse
        </tbody>
    </table>
</div>