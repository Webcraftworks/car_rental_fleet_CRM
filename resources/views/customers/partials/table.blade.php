<div class="table-responsive crm-table-responsive">
    <table class="table crm-users-table align-middle mb-0">
        <thead>
            <tr>
                <th>Customer <span class="crm-hindi-translation">(ग्राहक)</span></th>
                <th>Contact <span class="crm-hindi-translation">(संपर्क)</span></th>
                <th>Driving Licence <span class="crm-hindi-translation">(ड्राइविंग लाइसेंस)</span></th>
                <th>KYC Files <span class="crm-hindi-translation">(KYC फ़ाइलें)</span></th>
                <th>Status <span class="crm-hindi-translation">(स्थिति)</span></th>
                <th class="text-end">Actions <span class="crm-hindi-translation">(काम)</span></th>
            </tr>
        </thead>
        <tbody>
            @forelse($customers as $customer)
                <tr>
                    <td>
                        <div class="crm-user-table-profile">
                            @if($customer->profile_photo_path)
                                <img src="{{ asset('storage/'.$customer->profile_photo_path) }}" alt="{{ $customer->name }}" class="crm-table-avatar" style="object-fit:cover">
                            @else
                                <div class="crm-table-avatar" style="background:#e9ecef;color:#6c757d">
                                    <i class="bi bi-person-fill"></i>
                                </div>
                            @endif
                            <div>
                                <div class="crm-table-user-name">{{ $customer->name }}</div>
                                <div class="crm-table-user-id">#{{ $customer->id }} · {{ $customer->city ?: 'Location not set' }}@if(!$customer->city) <span class="crm-hindi-translation">(स्थान नहीं दिया)</span>@endif</div>
                            </div>
                        </div>
                    </td>
                    <td><div class="crm-table-email">{{ $customer->phone }}</div><div class="crm-table-date">{{ $customer->email ?: 'No email' }}@if(!$customer->email) <span class="crm-hindi-translation">(ईमेल नहीं)</span>@endif</div></td>
                    <td>
                        <div>{{ $customer->license_number ?: 'Not provided' }}@if(!$customer->license_number) <span class="crm-hindi-translation">(नहीं दिया)</span>@endif</div>
                        @if($customer->license_expires_at)
                            <div class="crm-table-date">Expires {{ $crmFormatDate($customer->license_expires_at, false, 'M d, Y') }}</div>
                        @endif
                    </td>
                    <td><span class="crm-status-badge crm-status-pending"><span class="crm-status-dot"></span>{{ $customer->documents_count }}</span></td>
                    <td><span class="crm-status-badge {{ $customer->status === 'active' ? 'crm-status-active' : ($customer->status === 'blocked' ? 'crm-status-danger' : 'crm-status-inactive') }}"><span class="crm-status-dot"></span>{{ ucfirst($customer->status) }} <span class="crm-hindi-translation">({{ $customer->status === 'active' ? 'सक्रिय' : ($customer->status === 'blocked' ? 'प्रतिबंधित' : 'निष्क्रिय') }})</span></span></td>
                    <td>
                        <div class="crm-table-actions justify-content-end">
                            @can('permission', 'customers.view')
                                <a href="{{ route('customers.show', $customer) }}" class="crm-table-action edit" title="View Customer" aria-label="View customer" data-bs-toggle="tooltip"><i class="bi bi-eye"></i></a>
                            @endcan
                            @can('permission', 'customers.edit')
                                <a href="{{ route('customers.edit', $customer) }}" class="crm-table-action edit" title="Edit Customer" aria-label="Edit customer" data-bs-toggle="tooltip"><i class="bi bi-pencil"></i></a>
                            @endcan
                            @can('permission', 'customers.delete')
                                <button type="button" class="crm-table-action delete" title="Delete Customer" aria-label="Delete customer" data-bs-toggle="tooltip" data-customer-delete data-id="{{ $customer->id }}" data-name="{{ $customer->name }}"><i class="bi bi-trash3"></i></button>
                            @endcan
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6"><div class="crm-empty-state"><div class="crm-state-icon"><i class="bi bi-person-lines-fill"></i></div><h6>No Customers Found <span class="crm-hindi-translation">(कोई ग्राहक नहीं मिला)</span></h6><p>No customers match your current search or filters <span class="crm-hindi-translation">(खोज या फ़िल्टर से कोई ग्राहक नहीं मिला)</span>.</p></div></td></tr>
            @endforelse
        </tbody>
    </table>
</div>