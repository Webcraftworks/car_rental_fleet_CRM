@extends('layouts.app')

@section('title', 'Website Leads | Car Rental & Fleet CRM')

@section('content')
<div class="container-fluid">
    <div class="crm-module-header">
        <div>
            <h4 class="crm-page-title">Website Leads <span class="crm-hindi-translation">(वेबसाइट पूछताछ)</span></h4>
            <p class="crm-page-subtitle">Car enquiries and phone numbers submitted from your public website. <span class="crm-hindi-translation">(आपकी वेबसाइट से आई कार पूछताछ और फोन नंबर।)</span></p>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="crm-card p-3 h-100">
                <div class="text-muted small">All website leads <span class="crm-hindi-translation">(कुल पूछताछ)</span></div>
                <div class="fs-4 fw-bold">{{ number_format($summary['total']) }}</div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="crm-card p-3 h-100">
                <div class="text-muted small">Received today <span class="crm-hindi-translation">(आज प्राप्त)</span></div>
                <div class="fs-4 fw-bold">{{ number_format($summary['today']) }}</div>
            </div>
        </div>
    </div>

    <div class="alert alert-info">
        These customers chose to share their phone number while asking about a car. Use Call or WhatsApp to follow up on their enquiry.
        <span class="crm-hindi-translation">(इन ग्राहकों ने कार की पूछताछ के लिए अपना फोन नंबर साझा किया है। संपर्क करने के लिए कॉल या WhatsApp का उपयोग करें।)</span>
    </div>

    <div class="crm-card overflow-hidden">
        <div class="table-responsive">
            <table class="table crm-users-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Received <span class="crm-hindi-translation">(प्राप्त समय)</span></th>
                        <th>Customer phone <span class="crm-hindi-translation">(ग्राहक का फोन)</span></th>
                        <th>Car requested <span class="crm-hindi-translation">(मांगी गई कार)</span></th>
                        <th>Car details <span class="crm-hindi-translation">(कार का विवरण)</span></th>
                        <th>Contact <span class="crm-hindi-translation">(संपर्क)</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leads as $lead)
                        @php($phoneDigits = preg_replace('/\D+/', '', $lead->phone))
                        <tr>
                            <td>{{ $lead->created_at->format('d M Y, H:i') }}</td>
                            <td><a href="tel:{{ $phoneDigits }}" class="fw-semibold">{{ $lead->phone }}</a></td>
                            <td>{{ $lead->vehicle_name }}</td>
                            <td class="text-break">{{ $lead->vehicle_details ?: 'No additional details' }}@if(!$lead->vehicle_details) <span class="crm-hindi-translation">(अतिरिक्त विवरण नहीं)</span>@endif</td>
                            <td>
                                <div class="d-flex flex-wrap gap-2">
                                    <a class="btn btn-sm btn-outline-primary" href="tel:{{ $phoneDigits }}"><i class="bi bi-telephone me-1"></i>Call <span class="crm-hindi-translation">(कॉल)</span></a>
                                    <a class="btn btn-sm btn-success" href="https://wa.me/{{ $phoneDigits }}?text={{ rawurlencode('Hi, we received your enquiry about '.$lead->vehicle_name.'. How can we help you with availability and booking details?') }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-whatsapp me-1"></i>WhatsApp <span class="crm-hindi-translation">(व्हाट्सऐप)</span></a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center py-5 text-muted">No website leads yet. New car enquiries will appear here. <span class="crm-hindi-translation">(अभी कोई वेबसाइट पूछताछ नहीं है। नई कार पूछताछ यहाँ दिखाई देगी।)</span></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($leads->hasPages())
            <div class="p-3">{{ $leads->links() }}</div>
        @endif
    </div>
</div>
@endsection
