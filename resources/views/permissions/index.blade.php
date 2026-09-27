@extends('layouts.app')

@section('title', 'Permissions | Car Rental & Fleet CRM')

@section('content')
<div class="container-fluid">
    <div class="crm-module-header crm-animate-fade-up"><div><h4 class="crm-page-title">Permissions <span class="crm-hindi-translation">(अनुमतियाँ)</span></h4><p class="crm-page-subtitle">Permission catalog and role assignments. <span class="crm-hindi-translation">(सुविधाओं और भूमिकाओं की सूची।)</span> Change assignments from Roles. <span class="crm-hindi-translation">(बदलाव भूमिकाएँ पेज से करें।)</span></p></div><a href="{{ route('roles.index') }}" class="btn crm-primary-btn"><i class="bi bi-people me-1"></i>Manage Roles <span class="crm-hindi-translation">(भूमिकाएँ सँभालें)</span></a></div>
    @foreach($permissions as $module => $modulePermissions)
        <div class="crm-card p-4 mb-4"><h5 class="fw-bold text-capitalize mb-3">{{ str_replace('_', ' ', $module) }}</h5><div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Permission <span class="crm-hindi-translation">(अनुमति)</span></th><th>Key <span class="crm-hindi-translation">(पहचान)</span></th><th>Assigned Roles <span class="crm-hindi-translation">(दी गई भूमिकाएँ)</span></th></tr></thead><tbody>@foreach($modulePermissions as $permission)<tr><td>{{ $permission->name }}</td><td><code>{{ $permission->slug }}</code></td><td>@forelse($permission->roles as $role)<span class="badge text-bg-light border me-1">{{ $role->name }}</span>@empty<span class="text-muted">Not assigned <span class="crm-hindi-translation">(नहीं दी गई)</span></span>@endforelse</td></tr>@endforeach</tbody></table></div></div>
    @endforeach
</div>
@endsection
