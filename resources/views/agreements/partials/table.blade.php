<div class="table-responsive crm-table-responsive">
    <table class="table crm-users-table align-middle mb-0">
        <thead>
            <tr>
                <th>Agreement <span class="crm-hindi-translation">(समझौता)</span></th>
                <th>Owner <span class="crm-hindi-translation">(मालिक)</span></th>
                <th>Vehicle <span class="crm-hindi-translation">(गाड़ी)</span></th>
                <th>Dates <span class="crm-hindi-translation">(तारीखें)</span></th>
                <th>Rent <span class="crm-hindi-translation">(किराया)</span></th>
                <th>Status <span class="crm-hindi-translation">(स्थिति)</span></th>
                <th class="text-end">Actions <span class="crm-hindi-translation">(काम)</span></th>
            </tr>
        </thead>

        <tbody>
            @forelse($agreements as $agreement)
                <tr>
                    <td>
                        <div class="crm-user-table-profile">
                            <div class="crm-table-avatar">{{ strtoupper(substr((string) $agreement->agreement_series, 0, 1)) }}</div>
                            <div>
                                <div class="crm-table-user-name">{{ $agreement->agreement_series ?: 'Agreement #' . $agreement->id }}</div>
                                <div class="crm-table-user-id">#{{ $agreement->id }}</div>
                            </div>
                        </div>
                    </td>

                    <td>
                        <div class="crm-table-email">{{ $agreement->owner?->name ?? 'N/A' }}</div>
                        <div class="crm-table-date">{{ $agreement->owner?->email ?? 'No email' }}</div>
                    </td>

                    <td>
                        <div class="crm-table-email">{{ $agreement->vehicle_reference ?: 'Not assigned' }}</div>
                        <div class="crm-table-date">{{ $agreement->vehicle_id ? 'Vehicle #' . $agreement->vehicle_id : 'Fleet reference' }}@if(!$agreement->vehicle_id) <span class="crm-hindi-translation">(वाहन बेड़ा संदर्भ)</span>@endif</div>
                    </td>

                    <td>
                        <div class="crm-table-email">{{ $crmFormatDate($agreement->start_date, false, 'M d, Y') ?? 'N/A' }}</div>
                        <div class="crm-table-date">{{ $crmFormatDate($agreement->end_date, false, 'M d, Y') ?? 'N/A' }}</div>
                    </td>

                    <td>
                        <span class="crm-table-date">{{ $crmCurrencySymbol }}{{ number_format((float) $agreement->monthly_rent, 2) }}</span>
                    </td>

                    <td>
                        <span class="crm-status-badge {{ $agreement->getStatusBadgeClass() }}">
                            <span class="crm-status-dot"></span>
                            {{ $agreement->getStatusLabel() }}
                        </span>
                    </td>

                    <td>
                        <div class="crm-table-actions justify-content-end">
                            @can('permission', 'agreements.view')
                                <a href="{{ route('agreements.show', $agreement) }}" class="crm-table-action edit" title="View Agreement" data-bs-toggle="tooltip">
                                    <i class="bi bi-eye"></i>
                                </a>
                            @endcan

                            @can('permission', 'agreements.edit')
                                <a href="{{ route('agreements.edit', $agreement) }}" class="crm-table-action edit" title="Edit Agreement" data-bs-toggle="tooltip">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <button type="button" class="crm-table-action status crm-action-status {{ $agreement->status === 'active' ? 'active' : 'inactive' }}" title="{{ $agreement->status === 'active' ? 'Mark as inactive' : 'Activate agreement' }}" data-bs-toggle="tooltip" data-crm-action="status" data-id="{{ $agreement->id }}" data-status="{{ $agreement->status === 'active' ? 'draft' : 'active' }}" data-name="{{ $agreement->agreement_series }}">
                                    <i class="bi {{ $agreement->status === 'active' ? 'bi-toggle-off' : 'bi-toggle-on' }}"></i>
                                </button>
                            @endcan

                            @can('permission', 'agreements.delete')
                                <button type="button" class="crm-table-action delete" title="Delete Agreement" data-bs-toggle="tooltip" data-crm-action="delete" data-id="{{ $agreement->id }}" data-name="{{ $agreement->agreement_series }}">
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
                            <div class="crm-state-icon">
                                <i class="bi bi-file-earmark-text"></i>
                            </div>
                            <h6>No Agreements Found <span class="crm-hindi-translation">(कोई समझौता नहीं मिला)</span></h6>
                            <p>No agreements match your current search or filters <span class="crm-hindi-translation">(खोज या फ़िल्टर से कोई समझौता नहीं मिला)</span>.</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
