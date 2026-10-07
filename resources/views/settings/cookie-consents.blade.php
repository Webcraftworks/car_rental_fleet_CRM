@extends('layouts.app')

@section('title', 'Website Cookie Consent | Car Rental & Fleet CRM')

@section('content')
<div class="container-fluid">
    <div class="crm-module-header">
        <div>
            <h4 class="crm-page-title">Website Cookie Consent <span class="crm-hindi-translation">(वेबसाइट कुकी सहमति)</span></h4>
            <p class="crm-page-subtitle">Anonymous consent history recorded from the public website. <span class="crm-hindi-translation">(सार्वजनिक वेबसाइट से दर्ज की गई गुमनाम सहमति का इतिहास।)</span></p>
        </div>
        <a href="{{ route('settings.index') }}" class="btn crm-secondary-btn"><i class="bi bi-arrow-left me-1"></i>Back to Settings <span class="crm-hindi-translation">(सेटिंग्स पर वापस)</span></a>
    </div>

    <div class="row g-3 mb-4">
        @foreach(['accepted_all' => ['Accepted all', 'सभी स्वीकार'], 'rejected_optional' => ['Rejected optional', 'वैकल्पिक अस्वीकार'], 'customized' => ['Custom choices', 'अपनी पसंद']] as $decision => $label)
            <div class="col-12 col-sm-4">
                <div class="crm-card p-3 h-100">
                    <div class="text-muted small">{{ $label[0] }} <span class="crm-hindi-translation">({{ $label[1] }})</span></div>
                    <div class="fs-4 fw-bold">{{ number_format((int) ($summary[$decision] ?? 0)) }}</div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="alert alert-info">
        Each row represents a consent action. The site assigns a random visitor ID and records the chosen categories, page path, time, and browser user-agent. No visitor name, email, or IP address is collected in this log. Essential storage is always enabled; optional categories are preferences, analytics, and marketing.
        <span class="crm-hindi-translation">(हर पंक्ति एक सहमति कार्रवाई दिखाती है। वेबसाइट एक यादृच्छिक विज़िटर आईडी बनाती है और चुनी गई श्रेणियाँ, पेज, समय तथा ब्राउज़र जानकारी दर्ज करती है। इस लॉग में नाम, ईमेल या IP पता नहीं लिया जाता। आवश्यक स्टोरेज हमेशा चालू रहता है; प्राथमिकताएँ, एनालिटिक्स और मार्केटिंग वैकल्पिक हैं।)</span>
    </div>

    <div class="crm-card overflow-hidden">
        <div class="table-responsive">
            <table class="table crm-users-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Recorded <span class="crm-hindi-translation">(दर्ज समय)</span></th>
                        <th>Anonymous visitor <span class="crm-hindi-translation">(गुमनाम विज़िटर)</span></th>
                        <th>Choice <span class="crm-hindi-translation">(चयन)</span></th>
                        <th>Categories enabled <span class="crm-hindi-translation">(चालू श्रेणियाँ)</span></th>
                        <th>Page <span class="crm-hindi-translation">(पेज)</span></th>
                        <th>Browser / device <span class="crm-hindi-translation">(ब्राउज़र / डिवाइस)</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($consents as $consent)
                        <tr>
                            <td>{{ $consent->consented_at->format('d M Y, H:i:s') }}</td>
                            <td><code>{{ $consent->visitor_id }}</code></td>
                            <td>
                                @switch($consent->decision)
                                    @case('accepted_all') Accepted all <span class="crm-hindi-translation">(सभी स्वीकार)</span> @break
                                    @case('rejected_optional') Rejected optional <span class="crm-hindi-translation">(वैकल्पिक अस्वीकार)</span> @break
                                    @default Custom choices <span class="crm-hindi-translation">(अपनी पसंद)</span>
                                @endswitch
                            </td>
                            <td>
                                <span class="crm-muted-badge">Essential <span class="crm-hindi-translation">(आवश्यक)</span></span>
                                @foreach(['preferences' => ['Preferences', 'प्राथमिकताएँ'], 'analytics' => ['Analytics', 'एनालिटिक्स'], 'marketing' => ['Marketing', 'मार्केटिंग']] as $key => $label)
                                    @if($consent->{$key})
                                        <span class="crm-role-badge">{{ $label[0] }} <span class="crm-hindi-translation">({{ $label[1] }})</span></span>
                                    @endif
                                @endforeach
                            </td>
                            <td><code>{{ $consent->page_path }}</code></td>
                            <td class="text-break">{{ $consent->user_agent ?: 'Not provided' }}@if(!$consent->user_agent) <span class="crm-hindi-translation">(उपलब्ध नहीं)</span>@endif</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-5 text-muted">No consent records yet. Records appear when a visitor makes a choice on the website. <span class="crm-hindi-translation">(अभी सहमति रिकॉर्ड नहीं हैं। विज़िटर द्वारा वेबसाइट पर विकल्प चुनने के बाद रिकॉर्ड दिखाई देंगे।)</span></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($consents->hasPages())
            <div class="p-3">{{ $consents->links() }}</div>
        @endif
    </div>
</div>
@endsection
