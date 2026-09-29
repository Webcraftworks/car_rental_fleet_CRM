<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $agreement->agreement_series ?: 'Agreement #'.$agreement->id }} | {{ $crmSettings['company_name'] }}</title>
    <link rel="icon" href="{{ $crmSettings['favicon_path'] ? asset('storage/'.$crmSettings['favicon_path']) : asset('assets/images/favicon.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f1f3f5; color: #20252b; font-family: Arial, sans-serif; }
        .bill-sheet { max-width: 900px; margin: 32px auto; padding: 42px; background: #fff; border: 1px solid #dfe3e7; }
        .bill-rule { border-top: 2px solid #25313d; }
        .bill-label { color: #68727d; font-size: .75rem; font-weight: 700; text-transform: uppercase; }
        .signature-line { min-height: 72px; border-bottom: 1px solid #77808a; }
        .party-photo { width: 112px; height: 88px; object-fit: cover; border: 1px solid #dfe3e7; border-radius: 3px; }
        .vehicle-photo { width: 176px; height: 116px; object-fit: cover; border: 1px solid #dfe3e7; border-radius: 3px; }
        @media print {
            @page { size: A4; margin: 14mm; }
            body { background: #fff; }
            .bill-sheet { max-width: none; margin: 0; padding: 0; border: 0; }
            .print-actions { display: none !important; }
            tr, .signature-block { break-inside: avoid; }
        }
    </style>
</head>
<body>
    <main class="bill-sheet">
        <div class="print-actions d-flex justify-content-between mb-4">
            <a href="{{ route('agreement-bills.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back to Agreement Bills</a>
            <button type="button" class="btn btn-dark" onclick="window.print()"><i class="bi bi-printer me-1"></i>Print / Save PDF</button>
        </div>

        <header class="d-flex justify-content-between gap-4 align-items-start border-bottom pb-4 mb-4">
            <div>
                @if($crmSettings['logo_path'])<img src="{{ asset('storage/'.$crmSettings['logo_path']) }}" alt="{{ $crmSettings['company_name'] }}" style="max-width:180px;max-height:68px;object-fit:contain" class="mb-2"><br>@endif
                <h1 class="h3 mb-1">{{ $crmSettings['company_name'] }}</h1>
                @if($crmSettings['contact_address'])<div class="text-muted">{{ $crmSettings['contact_address'] }}</div>@endif
                <div class="small text-muted">{{ $crmSettings['contact_phone'] }} {{ $crmSettings['contact_email'] }}</div>
            </div>
            <div class="text-end">
                <div class="bill-label">Owner Agreement & Payment Bill</div>
                <h2 class="h5 mt-1">{{ $agreement->agreement_series ?: 'Agreement #'.$agreement->id }}</h2>
                <div class="small text-muted">Issued {{ $crmFormatDate(now(), false, 'M d, Y') }}</div>
            </div>
        </header>

        <section class="row g-4 mb-4">
            <div class="col-sm-6">
                <div class="bill-label mb-1">Vehicle Owner</div>
                @if($agreement->owner?->images->isNotEmpty())
                    <div class="d-flex flex-wrap gap-2 mb-2">@foreach($agreement->owner->images as $image)<img src="{{ asset('storage/'.$image->path) }}" alt="{{ $agreement->owner->name }}" class="party-photo">@endforeach</div>
                @endif
                <h3 class="h5 mb-1">{{ $agreement->owner?->name ?? 'Owner unavailable' }}</h3>
                <div>Owner ID: {{ $agreement->owner?->owner_series ?? 'Not assigned' }}</div>
                <div>{{ $agreement->owner?->phone }}</div>
                <div>{{ $agreement->owner?->email }}</div>
                <div>{{ $agreement->owner?->address }}</div>
                <div>{{ collect([$agreement->owner?->city, $agreement->owner?->state, $agreement->owner?->country, $agreement->owner?->pin_code])->filter()->implode(', ') }}</div>
            </div>
            <div class="col-sm-6">
                <div class="bill-label mb-1">Vehicle</div>
                @if($agreement->vehicle_id && $agreement->vehicle?->images->isNotEmpty())
                    <div class="d-flex flex-wrap gap-2 mb-2">@foreach($agreement->vehicle->images as $image)<img src="{{ asset('storage/'.$image->path) }}" alt="{{ $agreement->vehicle->name }}" class="vehicle-photo">@endforeach</div>
                @endif
                <h3 class="h5 mb-1">{{ $agreement->vehicle_id ? $agreement->vehicle?->name : ($agreement->vehicle_reference ?: 'Vehicle not assigned') }}</h3>
                <div>Registration: {{ $agreement->vehicle_id ? $agreement->vehicle?->registration_number : ($agreement->vehicle_reference ?: 'Not assigned') }}</div>
                @if($agreement->vehicle_reference)<div>Agreement Vehicle Reference: {{ $agreement->vehicle_reference }}</div>@endif
                @if($agreement->vehicle_id && $agreement->vehicle)
                    <div>Make / Model: {{ collect([$agreement->vehicle->make, $agreement->vehicle->model, $agreement->vehicle->variant])->filter()->implode(' ') ?: 'Not specified' }}</div>
                    <div>Year: {{ $agreement->vehicle->year ?: 'Not specified' }} · Color: {{ $agreement->vehicle->color ?: 'Not specified' }}</div>
                    <div>Category: {{ $agreement->vehicle->category ?: 'Not specified' }} · Fuel: {{ $agreement->vehicle->fuel_type ?: 'Not specified' }}</div>
                    <div>Seats: {{ $agreement->vehicle->seating_capacity ?: 'Not specified' }}</div>
                @endif
            </div>
        </section>

        <section class="mb-4">
            <h3 class="h6 fw-bold bill-rule pt-3">Agreement Terms</h3>
            <div class="row g-3 mt-1">
                <div class="col-6 col-md-3"><div class="bill-label">Status</div><div>{{ $agreement->getStatusLabel() }}</div></div>
                <div class="col-6 col-md-3"><div class="bill-label">Monthly Owner Payment</div><div class="fw-semibold">{{ $crmCurrencySymbol }}{{ number_format((float) $agreement->monthly_rent, 2) }}</div></div>
                <div class="col-6 col-md-3"><div class="bill-label">Agreement Term</div><div>{{ $termMonths ? $termMonths.' month(s)' : 'Not specified' }}</div></div>
                <div class="col-6 col-md-3"><div class="bill-label">Total Signed Agreement Value</div><div class="fw-semibold">{{ $totalAgreementValue === null ? 'Not specified' : $crmCurrencySymbol.number_format($totalAgreementValue, 2) }}</div></div>
                <div class="col-6 col-md-3"><div class="bill-label">Payment Due Day</div><div>{{ $agreement->payment_due_day ?: 'Not specified' }}</div></div>
                <div class="col-6 col-md-3"><div class="bill-label">Security / Advance</div><div>{{ $crmCurrencySymbol }}{{ number_format((float) $agreement->security_deposit, 2) }}</div></div>
                <div class="col-6"><div class="bill-label">Agreement Start</div><div>{{ $crmFormatDate($agreement->start_date, false, 'M d, Y') ?? 'Not specified' }}</div></div>
                <div class="col-6"><div class="bill-label">Agreement End</div><div>{{ $crmFormatDate($agreement->end_date, false, 'M d, Y') ?? 'Not specified' }}</div></div>
                <div class="col-6"><div class="bill-label">Renewal Option</div><div>{{ ucfirst(str_replace('_', ' ', $agreement->renewal_option ?: 'none')) }}</div></div>
                <div class="col-6"><div class="bill-label">Next Renewal</div><div>{{ $crmFormatDate($agreement->next_renewal_date, false, 'M d, Y') ?? 'Not specified' }}</div></div>
                @if($agreement->terms)<div class="col-12"><div class="bill-label">Terms & Conditions</div><div class="mt-1">{!! nl2br(e($agreement->terms)) !!}</div></div>@endif
            </div>
        </section>

        <footer class="row g-5 mt-5">
            <div class="col-6 signature-block"><div class="signature-line"></div><div class="small mt-2">Owner acknowledgement</div></div>
            <div class="col-6 signature-block"><div class="signature-line"></div><div class="small mt-2">For {{ $crmSettings['company_name'] }}</div></div>
        </footer>
        @if($crmSettings['invoice_footer'])<div class="border-top mt-4 pt-3 text-center small text-muted">{{ $crmSettings['invoice_footer'] }}</div>@endif
    </main>
</body>
</html>
