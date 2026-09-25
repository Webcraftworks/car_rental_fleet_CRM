<div class="table-responsive crm-table-responsive">
    <table class="table crm-users-table align-middle mb-0">
        <thead>
            <tr>
                <th>Owner</th>
                <th>Contact</th>
                <th>Cars</th>
                <th>Agreements</th>
                <th>Payout</th>
                <th>Status</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($owners as $owner)
                @php
                    $initial = strtoupper(substr($owner->name, 0, 1));
                @endphp

                <tr>
                    <td>
                        <div class="crm-user-table-profile">
                            <div class="crm-table-avatar">{{ $initial }}</div>
                            <div>
                                <div class="crm-table-user-name">{{ $owner->name }}</div>
                                <div class="crm-table-user-id">#{{ $owner->id }}</div>
                            </div>
                        </div>
                    </td>

                    <td>
                        <div class="crm-table-email">{{ $owner->email }}</div>
                        <div class="crm-table-date">{{ $owner->phone ?: 'No phone' }}</div>
                    </td>

                    <td>
                        <span class="crm-status-badge crm-status-active">
                            <span class="crm-status-dot"></span>
                            0
                        </span>
                    </td>

                    <td>
                        <span class="crm-status-badge crm-status-active">
                            <span class="crm-status-dot"></span>
                            {{ $owner->agreement_state === 'active' ? 1 : 0 }}
                        </span>
                    </td>

                    <td>
                        <span class="crm-table-date">
                            ${{ number_format((float) $owner->monthly_payout, 2) }}
                        </span>
                    </td>

                    <td>
                        <span class="crm-status-badge {{ $owner->status === 'active' ? 'crm-status-active' : 'crm-status-inactive' }}">
                            <span class="crm-status-dot"></span>
                            {{ ucfirst($owner->status) }}
                        </span>
                    </td>

                    <td>
                        <div class="crm-table-actions justify-content-end">
                            @can('permission', 'owners.view')
                                <a href="{{ route('owners.show', $owner) }}" class="crm-table-action edit" title="View Owner" data-bs-toggle="tooltip">
                                    <i class="bi bi-eye"></i>
                                </a>
                            @endcan

                            @can('permission', 'owners.edit')
                                <a href="{{ route('owners.edit', $owner) }}" class="crm-table-action edit" title="Edit Owner" data-bs-toggle="tooltip">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <button type="button" class="crm-table-action status crm-action-status {{ $owner->status === 'active' ? 'active' : 'inactive' }}" title="{{ $owner->status === 'active' ? 'Deactivate' : 'Activate' }}" data-bs-toggle="tooltip" data-crm-action="status" data-id="{{ $owner->id }}" data-status="{{ $owner->status === 'active' ? 'inactive' : 'active' }}" data-name="{{ $owner->name }}">
                                    <i class="bi {{ $owner->status === 'active' ? 'bi-person-dash-fill' : 'bi-person-check-fill' }}"></i>
                                </button>
                            @endcan

                            @can('permission', 'owners.delete')
                                <button type="button" class="crm-table-action delete" title="Delete Owner" data-bs-toggle="tooltip" data-crm-action="delete" data-id="{{ $owner->id }}" data-name="{{ $owner->name }}">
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
                                <i class="bi bi-person-badge"></i>
                            </div>
                            <h6>No Owners Found</h6>
                            <p>No owners match your current search or filters.</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
