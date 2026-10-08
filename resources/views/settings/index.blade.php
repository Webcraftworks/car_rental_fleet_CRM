@extends('layouts.app')

@section('title', 'Settings | Car Rental & Fleet CRM')

@section('content')
<div class="container-fluid">
    <div class="crm-module-header crm-animate-fade-up"><div><h4 class="crm-page-title">Settings & Client Branding <span class="crm-hindi-translation">(सेटिंग्स और ब्रांडिंग)</span></h4><p class="crm-page-subtitle">Configure company identity, invoice details, rental rules and reminders. <span class="crm-hindi-translation">(कंपनी की पहचान, इनवॉइस विवरण, किराये के नियम और रिमाइंडर सेट करें।)</span></p></div><a href="{{ route('settings.cookie-consents') }}" class="btn crm-secondary-btn"><i class="bi bi-shield-check me-1"></i>Website Cookie Consent Log <span class="crm-hindi-translation">(वेबसाइट कुकी सहमति लॉग)</span></a></div>
    <form method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data" data-settings-form>
        @csrf
        <div class="alert alert-success d-none" data-settings-success role="status"></div><div class="alert alert-danger d-none" data-settings-error role="alert"></div>
        <div class="row g-4">
            <div class="col-12 col-xl-6"><div class="crm-card p-4 h-100"><h5 class="fw-bold mb-3">Company Details <span class="crm-hindi-translation">(कंपनी विवरण)</span></h5><div class="row g-3">
                <div class="col-12"><label class="form-label crm-form-label">Company Name</label><input name="company_name" class="form-control crm-form-control" value="{{ old('company_name', $settings['company_name']) }}" required></div>
                <div class="col-md-6"><label class="form-label crm-form-label">Phone</label><input name="contact_phone" class="form-control crm-form-control" value="{{ old('contact_phone', $settings['contact_phone']) }}"></div>
                <div class="col-md-6"><label class="form-label crm-form-label">Website WhatsApp Number</label><input type="tel" name="contact_whatsapp_number" class="form-control crm-form-control" value="{{ old('contact_whatsapp_number', $settings['contact_whatsapp_number']) }}" placeholder="+91 7827621249" required><small class="form-text d-block">Used for WhatsApp enquiries on the public website. Include country code.</small><small class="invalid-feedback d-block" data-settings-field-error="contact_whatsapp_number">@error('contact_whatsapp_number') {{ $message }} @enderror</small></div>
                <div class="col-md-6"><label class="form-label crm-form-label">Email</label><input type="email" name="contact_email" class="form-control crm-form-control" value="{{ old('contact_email', $settings['contact_email']) }}"></div>
                <div class="col-12"><label class="form-label crm-form-label">Address</label><textarea name="contact_address" class="form-control crm-form-control" rows="2">{{ old('contact_address', $settings['contact_address']) }}</textarea></div>
                <div class="col-md-6"><label class="form-label crm-form-label" for="facebookUrl">Facebook URL</label><input type="url" id="facebookUrl" name="facebook_url" class="form-control crm-form-control" value="{{ old('facebook_url', $settings['facebook_url']) }}" placeholder="https://www.facebook.com/your-page"><small class="invalid-feedback d-block" data-settings-field-error="facebook_url">@error('facebook_url') {{ $message }} @enderror</small></div>
                <div class="col-md-6"><label class="form-label crm-form-label" for="instagramUrl">Instagram URL</label><input type="url" id="instagramUrl" name="instagram_url" class="form-control crm-form-control" value="{{ old('instagram_url', $settings['instagram_url']) }}" placeholder="https://www.instagram.com/your-profile"><small class="invalid-feedback d-block" data-settings-field-error="instagram_url">@error('instagram_url') {{ $message }} @enderror</small></div>
                <div class="col-md-6"><label class="form-label crm-form-label">Logo</label><input type="file" name="logo" class="form-control crm-form-control" accept=".jpg,.jpeg,.png,.webp"><small class="form-text d-block">Image size limit: 1 MB.</small><small class="invalid-feedback d-block" data-settings-field-error="logo">@error('logo') {{ $message }} @enderror</small>@if($settings['logo_path'])<img src="{{ asset('storage/'.$settings['logo_path']) }}" class="mt-2" style="max-height:48px" alt="Company logo">@endif</div>
                <div class="col-md-6"><label class="form-label crm-form-label">Favicon</label><input type="file" name="favicon" class="form-control crm-form-control" accept=".ico,.png,.webp"><small class="form-text d-block">Image size limit: 1 MB.</small><small class="invalid-feedback d-block" data-settings-field-error="favicon">@error('favicon') {{ $message }} @enderror</small></div>
            </div></div></div>
            <div class="col-12 col-xl-6"><div class="crm-card p-4 h-100"><h5 class="fw-bold mb-3">Invoice & Appearance <span class="crm-hindi-translation">(इनवॉइस और रंग)</span></h5><div class="row g-3">
                <div class="col-md-6"><label class="form-label crm-form-label">Primary Color</label><input type="color" name="primary_color" class="form-control form-control-color" value="{{ old('primary_color', $settings['primary_color']) }}"></div>
                <div class="col-md-6"><label class="form-label crm-form-label">Secondary Color</label><input type="color" name="secondary_color" class="form-control form-control-color" value="{{ old('secondary_color', $settings['secondary_color']) }}"></div>
                <div class="col-md-6"><label class="form-label crm-form-label">Currency</label><input name="currency" maxlength="3" class="form-control crm-form-control" value="{{ old('currency', $settings['currency']) }}" required></div>
                <div class="col-md-6"><label class="form-label crm-form-label">Date Format</label><select name="date_format" class="form-select crm-form-control"><option value="Y-m-d" @selected($settings['date_format'] === 'Y-m-d')>2026-09-27</option><option value="d-m-Y" @selected($settings['date_format'] === 'd-m-Y')>27-09-2026</option><option value="d/m/Y" @selected($settings['date_format'] === 'd/m/Y')>27/09/2026</option><option value="m/d/Y" @selected($settings['date_format'] === 'm/d/Y')>09/27/2026</option></select></div>
                <div class="col-12"><label class="form-label crm-form-label">Invoice Header</label><input name="invoice_header" class="form-control crm-form-control" value="{{ old('invoice_header', $settings['invoice_header']) }}"></div>
                <div class="col-12"><label class="form-label crm-form-label">Invoice Footer</label><textarea name="invoice_footer" class="form-control crm-form-control" rows="2">{{ old('invoice_footer', $settings['invoice_footer']) }}</textarea></div>
            </div></div></div>
            <div class="col-12 col-xl-6"><div class="crm-card p-4 h-100"><h5 class="fw-bold mb-3">Rental Rules <span class="crm-hindi-translation">(किराया नियम)</span></h5><div class="row g-3">
                <div class="col-md-6"><label class="form-label crm-form-label">Default Late Fee / Day</label><input type="number" step="0.01" min="0" name="default_late_fee_per_day" class="form-control crm-form-control" value="{{ old('default_late_fee_per_day', $settings['default_late_fee_per_day']) }}"></div>
                <div class="col-md-6"><label class="form-label crm-form-label">Default Security Deposit</label><input type="number" step="0.01" min="0" name="default_security_deposit" class="form-control crm-form-control" value="{{ old('default_security_deposit', $settings['default_security_deposit']) }}"></div>
                <div class="col-12"><label class="form-label crm-form-label">Payment Methods</label><input name="payment_methods" class="form-control crm-form-control" value="{{ old('payment_methods', $settings['payment_methods']) }}"><div class="form-text">Comma-separated values used by the CRM.</div></div>
            </div></div></div>
            <div class="col-12 col-xl-6"><div class="crm-card p-4 h-100"><h5 class="fw-bold mb-3">Notification Thresholds <span class="crm-hindi-translation">(सूचना सीमाएँ)</span></h5><div class="row g-3">
                <div class="col-md-6"><label class="form-label crm-form-label">Agreement Reminder Days</label><input type="number" min="1" max="365" name="notification_agreement_days" class="form-control crm-form-control" value="{{ old('notification_agreement_days', $settings['notification_agreement_days']) }}"></div>
                <div class="col-md-6"><label class="form-label crm-form-label">Maintenance Reminder Days</label><input type="number" min="1" max="365" name="notification_maintenance_days" class="form-control crm-form-control" value="{{ old('notification_maintenance_days', $settings['notification_maintenance_days']) }}"></div>
                <div class="col-12"><label class="form-label crm-form-label">Time Format</label><select name="time_format" class="form-select crm-form-control"><option value="H:i" @selected($settings['time_format'] === 'H:i')>24-hour</option><option value="h:i A" @selected($settings['time_format'] === 'h:i A')>12-hour</option></select></div>
            </div></div></div>
        </div>
        <div class="crm-form-actions mt-4"><button type="submit" class="btn crm-primary-btn"><i class="bi bi-check-lg me-1"></i>Save Settings</button></div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('[data-settings-form]');
    const success = document.querySelector('[data-settings-success]');
    const error = document.querySelector('[data-settings-error]');
    form?.addEventListener('submit', async function (event) {
        event.preventDefault();
        success?.classList.add('d-none');
        error?.classList.add('d-none');
        const button = form.querySelector('button[type="submit"]');
        button.disabled = true;
        try {
            const response = await fetch(form.action, { method: 'POST', headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, body: new FormData(form) });
            const data = await response.json();
            if (!response.ok) {
                const submissionError = new Error(Object.values(data.errors || {}).flat()[0] || data.message || 'Unable to save settings.');
                submissionError.validationErrors = data.errors || {};
                throw submissionError;
            }
            if (success) { success.textContent = data.message; success.classList.remove('d-none'); }
            window.setTimeout(function () { window.location.reload(); }, 800);
        } catch (submissionError) {
            if (error) { error.textContent = submissionError.message; error.classList.remove('d-none'); }
            Object.entries(submissionError.validationErrors || {}).forEach(function ([field, messages]) {
                const fieldError = form.querySelector('[data-settings-field-error="' + field + '"]');
                if (fieldError) fieldError.textContent = messages[0] || '';
            });
        } finally { button.disabled = false; }
    });
});
</script>
@endpush
