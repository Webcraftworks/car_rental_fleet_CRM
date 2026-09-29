<div class="table-responsive crm-table-responsive">
    <table class="table crm-users-table align-middle mb-0">
        <thead>
            <tr>
                <th>Vehicle <span class="crm-hindi-translation">(गाड़ी)</span></th>
                <th>Owner <span class="crm-hindi-translation">(मालिक)</span></th>
                <th>Agreement <span class="crm-hindi-translation">(समझौता)</span></th>
                <th>Phase <span class="crm-hindi-translation">(चरण)</span></th>
                <th>Date <span class="crm-hindi-translation">(तारीख)</span></th>
                <th>Odometer <span class="crm-hindi-translation">(ओडोमीटर)</span></th>
                <th class="text-end">Actions <span class="crm-hindi-translation">(काम)</span></th>
            </tr>
        </thead>

        <tbody>
            @forelse($inspections as $inspection)
                <tr>
                    <td>
                        <div class="crm-user-table-profile">
                            <div class="crm-table-avatar"><i class="bi bi-car-front"></i></div>
                            <div>
                                <div class="crm-table-user-name">{{ $inspection->vehicle?->name ?? 'N/A' }}</div>
                                <div class="crm-table-user-id">{{ $inspection->vehicle?->registration_number ?? 'N/A' }}</div>
                            </div>
                        </div>
                    </td>

                    <td>
                        <div class="crm-table-email">{{ $inspection->owner?->name ?? 'N/A' }}</div>
                    </td>

                    <td>
                        <div class="crm-table-email">{{ $inspection->agreement?->agreement_series ?? '—' }}</div>
                    </td>

                    <td>
                        <span class="crm-status-badge {{ $inspection->phase === 'onboarding' ? 'crm-status-active' : 'crm-status-inactive' }}">
                            <span class="crm-status-dot"></span>
                            {{ ucfirst($inspection->phase) }}
                            <span class="crm-hindi-translation">({{ $inspection->phase === 'onboarding' ? 'ऑनबोर्डिंग' : 'ऑफबोर्डिंग' }})</span>
                        </span>
                    </td>

                    <td>
                        <div class="crm-table-email">{{ $crmFormatDate($inspection->happened_at, false, 'M d, Y') ?? 'N/A' }}</div>
                        <div class="crm-table-date">{{ $inspection->location ?: 'No location' }}</div>
                    </td>

                    <td>
                        <div class="crm-table-email">{{ $inspection->odometer ? number_format((float) $inspection->odometer, 1).' km' : '—' }}</div>
                        <div class="crm-table-date">Fuel: {{ $inspection->fuel_level ? $inspection->fuel_level.'%' : '—' }}</div>
                    </td>

                    <td>
                        <div class="crm-table-actions justify-content-end">
                            @can('permission', 'agreements.view')
                                <a href="{{ route('vehicle-inspections.show', [$inspection->vehicle_id, $inspection->phase]) }}" class="crm-table-action edit" title="View / Edit Inspection" data-bs-toggle="tooltip">
                                    <i class="bi bi-eye"></i>
                                </a>
                            @endcan
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">
                        <div class="crm-empty-state">
                            <div class="crm-state-icon">
                                <i class="bi bi-clipboard-check"></i>
                            </div>
                            <h6>No Inspections Found <span class="crm-hindi-translation">(कोई जाँच नहीं मिली)</span></h6>
                            <p>No vehicle inspections match your current search or filters <span class="crm-hindi-translation">(खोज या फ़िल्टर से कोई गाड़ी जाँच नहीं मिली)</span>.</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
