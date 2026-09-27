@extends('layouts.app')

@section('title', 'Access Denied | Car Rental & Fleet CRM')

@section('content')
<div class="container py-5">
    <div class="crm-card mx-auto p-5 text-center" style="max-width: 620px">
        <div class="display-4 fw-bold text-warning">403</div>
        <h1 class="h4 fw-bold mt-3">You don't have access to this page</h1>
        <p class="text-muted">तुम्हें इस पेज को खोलने की अनुमति नहीं है।</p>
        <div class="d-flex justify-content-center gap-2 mt-4">
            <button type="button" class="btn crm-secondary-btn" onclick="history.back()"><i class="bi bi-arrow-left me-1"></i>Go back <span class="crm-hindi-translation">(वापस जाएँ)</span></button>
            @can('permission', 'dashboard.view')<a href="{{ route('dashboard') }}" class="btn crm-primary-btn"><i class="bi bi-grid-1x2 me-1"></i>Dashboard <span class="crm-hindi-translation">(डैशबोर्ड)</span></a>@endcan
        </div>
    </div>
</div>
@endsection
