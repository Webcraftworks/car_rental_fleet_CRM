@extends('layouts.app')

@section('title', 'Roles | Car Rental & Fleet CRM')

@section('content')
<div class="container-fluid">
    <div class="crm-module-header crm-animate-fade-up"><div><h4 class="crm-page-title">Roles <span class="crm-hindi-translation">(भूमिकाएँ)</span></h4><p class="crm-page-subtitle">Create roles and assign access. <span class="crm-hindi-translation">(भूमिकाएँ बनाएँ और पहुँच दें।)</span> Only a super administrator can manage this page. <span class="crm-hindi-translation">(यह पेज केवल सुपर एडमिन चला सकता है।)</span></p></div></div>
    <div class="row g-4">
        <div class="col-12 col-xl-4"><div class="crm-card p-4"><h5 class="fw-bold mb-3">Create Role <span class="crm-hindi-translation">(भूमिका बनाएँ)</span></h5><form method="POST" action="{{ route('roles.store') }}">@csrf
            <div class="mb-3"><label class="form-label crm-form-label" for="role_name">Name <span class="crm-hindi-translation">(नाम)</span></label><input id="role_name" name="name" class="form-control crm-form-control" value="{{ old('name') }}" required maxlength="120"></div>
            <div class="mb-3"><label class="form-label crm-form-label" for="role_slug">Slug <span class="crm-hindi-translation">(पहचान नाम)</span></label><input id="role_slug" name="slug" class="form-control crm-form-control" value="{{ old('slug') }}" required maxlength="120" pattern="[A-Za-z0-9_-]+"><div class="form-text">Use lowercase words separated by hyphens. <span class="crm-hindi-translation">(छोटे अक्षरों में शब्दों के बीच हाइफ़न रखें।)</span></div></div>
            <div class="mb-3"><label class="form-label crm-form-label" for="role_description">Description <span class="crm-hindi-translation">(विवरण)</span></label><textarea id="role_description" name="description" class="form-control crm-form-control" rows="2">{{ old('description') }}</textarea></div>
            <button type="submit" class="btn crm-primary-btn"><i class="bi bi-plus-lg me-1"></i>Create Role <span class="crm-hindi-translation">(भूमिका बनाएँ)</span></button>
        </form></div></div>
        <div class="col-12 col-xl-8"><div class="crm-card p-4"><h5 class="fw-bold mb-3">Existing Roles <span class="crm-hindi-translation">(मौजूदा भूमिकाएँ)</span></h5><div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Role <span class="crm-hindi-translation">(भूमिका)</span></th><th>Users <span class="crm-hindi-translation">(उपयोगकर्ता)</span></th><th>Permissions <span class="crm-hindi-translation">(अनुमतियाँ)</span></th><th>Status <span class="crm-hindi-translation">(स्थिति)</span></th><th></th></tr></thead><tbody>
            @foreach($roles as $role)<tr><td><strong>{{ $role->name }}</strong><div class="small text-muted">{{ $role->slug }}</div></td><td>{{ $role->users_count }}</td><td>{{ $role->permissions_count }}</td><td>{{ ucfirst($role->status) }}</td><td class="text-end text-nowrap"><a href="{{ route('roles.edit', $role) }}" class="btn crm-secondary-btn btn-sm"><i class="bi bi-shield-check me-1"></i>Permissions <span class="crm-hindi-translation">(अनुमतियाँ)</span></a>@if(!in_array($role->slug, ['admin', 'super-admin'], true))<form method="POST" action="{{ route('roles.destroy', $role) }}" class="d-inline" data-role-delete-form data-role-name="{{ $role->name }}">@csrf @method('DELETE')<button type="submit" class="btn btn-outline-danger btn-sm" aria-label="Delete {{ $role->name }}" title="Delete role / भूमिका हटाएँ"><i class="bi bi-trash"></i></button></form>@endif</td></tr>@endforeach
        </tbody></table></div></div></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-role-delete-form]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            Swal.fire({
                title: 'Delete role? / भूमिका हटाएँ?',
                text: 'Delete "' + form.dataset.roleName + '"? / क्या इस भूमिका को हटाना चाहते हैं?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete / हाँ, हटाएँ',
                cancelButtonText: 'Cancel / रद्द करें',
                reverseButtons: true,
                buttonsStyling: false,
                customClass: { confirmButton: 'btn crm-danger-btn ms-2', cancelButton: 'btn crm-secondary-btn' }
            }).then(function (result) {
                if (!result.isConfirmed) return;
                Swal.fire({ title: 'Deleting role... / भूमिका हटाई जा रही है...', text: 'Please wait / कृपया प्रतीक्षा करें', allowOutsideClick: false, allowEscapeKey: false, showConfirmButton: false, didOpen: function () { Swal.showLoading(); } });
                form.submit();
            });
        });
    });
});
</script>
@endpush
