<div class="table-responsive crm-table-responsive">
    <table class="table crm-users-table align-middle mb-0">
        <thead>
            <tr>
                <th>User <span class="crm-hindi-translation">(उपयोगकर्ता)</span></th>
                <th>Email <span class="crm-hindi-translation">(ईमेल)</span></th>
                <th>Role <span class="crm-hindi-translation">(भूमिका)</span></th>
                <th>Status <span class="crm-hindi-translation">(स्थिति)</span></th>
                <th>Created <span class="crm-hindi-translation">(बनाया गया)</span></th>
                <th class="text-end">Actions <span class="crm-hindi-translation">(कार्रवाई)</span></th>
            </tr>
        </thead>

        <tbody>
            @forelse($users as $user)
                @php
                    $role = $user->roles->first();
                    $initial = strtoupper(substr($user->name, 0, 1));
                @endphp

                <tr>
                    {{-- User --}}
                    <td>
                        <div class="crm-user-table-profile">
                            <div class="crm-table-avatar">
                                {{ $initial }}
                            </div>

                            <div>
                                <div class="crm-table-user-name">
                                    {{ $user->name }}
                                </div>

                                <div class="crm-table-user-id">
                                    #{{ $user->id }}
                                </div>
                            </div>
                        </div>
                    </td>

                    {{-- Email --}}
                    <td>
                        <div class="crm-table-email">
                            {{ $user->email }}
                        </div>
                    </td>

                    {{-- Role --}}
                    <td>
                        @if($role)
                            <span class="crm-role-badge">
                                {{ $role->name }}
                            </span>
                        @else
                            <span class="crm-muted-badge">
                                No Role <span class="crm-hindi-translation">(भूमिका नहीं)</span>
                            </span>
                        @endif
                    </td>

                    {{-- Status --}}
                    <td>
                        <span class="crm-status-badge {{ $user->status === 'active' ? 'crm-status-active' : 'crm-status-inactive' }}">
                            <span class="crm-status-dot"></span>
                            {{ ucfirst($user->status) }} <span class="crm-hindi-translation">({{ $user->status === 'active' ? 'सक्रिय' : 'निष्क्रिय' }})</span>
                        </span>
                    </td>

                    {{-- Created --}}
                    <td>
                        <span class="crm-table-date">
                            {{ $crmFormatDate($user->created_at, false, 'd M Y') }}
                        </span>
                    </td>

                    {{-- Actions --}}
                    <td>
                        <div class="crm-table-actions justify-content-end">

                            @can('permission', 'users.edit')
                                <a href="{{ route('users.edit', $user) }}"
                                   class="crm-table-action edit"
                                   title="Edit User / उपयोगकर्ता संपादित करें"
                                   data-bs-toggle="tooltip">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <button type="button"
                                        class="crm-table-action status crm-action-status {{ $user->status === 'active' ? 'active' : 'inactive' }}"
                                        title="{{ $user->status === 'active' ? 'Deactivate / निष्क्रिय करें' : 'Activate / सक्रिय करें' }}"
                                        data-bs-toggle="tooltip"
                                        data-crm-action="status"
                                        data-id="{{ $user->id }}"
                                        data-status="{{ $user->status === 'active' ? 'inactive' : 'active' }}"
                                        data-name="{{ $user->name }}">

                                    <i class="bi {{ $user->status === 'active'
                                        ? 'bi-person-dash-fill'
                                        : 'bi-person-check-fill' }}">
                                    </i>

                                </button>
                            @endcan

                            @can('permission', 'users.delete')
                                @if(auth()->id() === $user->id)
                                    <button type="button"
                                            class="crm-table-action delete disabled"
                                            title="You cannot delete your own account / अपना खाता नहीं हटा सकते"
                                            data-bs-toggle="tooltip"
                                            disabled
                                            aria-disabled="true">
                                        <i class="bi bi-shield-slash"></i>
                                    </button>
                                @else
                                    <button type="button"
                                            class="crm-table-action delete"
                                            title="Delete User / उपयोगकर्ता हटाएँ"
                                            data-bs-toggle="tooltip"
                                            data-crm-action="delete"
                                            data-id="{{ $user->id }}"
                                            data-name="{{ $user->name }}">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                @endif
                            @endcan

                        </div>
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="6">
                        <div class="crm-empty-state">
                            <div class="crm-state-icon">
                                <i class="bi bi-people"></i>
                            </div>

                            <h6>No Users Found <span class="crm-hindi-translation">(कोई उपयोगकर्ता नहीं मिला)</span></h6>

                            <p>
                                No users match your current search or filters. <span class="crm-hindi-translation">(खोज या फ़िल्टर से कोई उपयोगकर्ता नहीं मिला।)</span>
                            </p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
