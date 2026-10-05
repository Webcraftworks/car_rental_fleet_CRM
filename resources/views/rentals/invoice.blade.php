<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $rental->invoice_number }} | {{ $crmSettings['company_name'] }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6f8; color: #17202a; }
        .invoice-page { max-width: 960px; margin: 32px auto; background: #fff; padding: 42px; box-shadow: 0 8px 28px rgba(23, 32, 42, .08); }
        .invoice-label { color: #6b7280; font-size: .78rem; text-transform: uppercase; letter-spacing: .04em; }
        .invoice-total { background: #eef6f2; border: 1px solid #cce8d7; }
        @media print { body { background: #fff; } .invoice-page { margin: 0; max-width: none; padding: 0; box-shadow: none; } .print-hidden { display: none !important; } }
    </style>
</head>
<body>
<div class="invoice-page">
    <div class="d-flex justify-content-between gap-4 border-bottom pb-4 mb-4">
        <div>@if($crmSettings['logo_path'])<img src="{{ asset('storage/'.$crmSettings['logo_path']) }}" alt="{{ $crmSettings['company_name'] }}" style="max-width:160px;max-height:64px;object-fit:contain" class="mb-2">@endif<h1 class="h3 mb-1">{{ $crmSettings['company_name'] }}</h1><div class="text-muted">{{ $crmSettings['invoice_header'] }}</div><div class="small text-muted">{{ $crmSettings['contact_address'] }}</div><div class="small text-muted">{{ $crmSettings['contact_phone'] }} {{ $crmSettings['contact_email'] }}</div></div>
        <div class="text-end"><div class="invoice-label">Invoice Number</div><strong>{{ $rental->invoice_number }}</strong><div class="small text-muted mt-1">{{ $crmFormatDate(now(), false, 'M d, Y') }}</div></div>
    </div>
    <div class="row g-4 mb-4">
        <div class="col-md-6"><div class="invoice-label">Bill To</div><h5>{{ $rental->customer?->name ?: 'Customer' }}</h5><div>{{ $rental->customer?->phone }}</div><div>{{ $rental->customer?->email }}</div><div>{{ $rental->customer?->address }}</div></div>
        <div class="col-md-6"><div class="invoice-label">Vehicle</div><h5>{{ $rental->vehicle?->name }}</h5><div>Registration: {{ $rental->vehicle?->registration_number }}</div><div>Rental: {{ $rental->rental_number }}</div><div>Period: {{ $crmFormatDate($rental->starts_at, true, 'M d, Y H:i') }} to {{ $crmFormatDate($rental->actual_return_at ?: $rental->expected_return_at, true, 'M d, Y H:i') }}</div>@if($rental->km_limit_per_day !== null)<div>Included distance: {{ number_format((float) $rental->km_limit_per_day, 2) }} km per day ({{ number_format((float) $rental->total_included_km, 2) }} km total)</div>@endif</div>
    </div>
    <div class="table-responsive mb-4"><table class="table align-middle"><thead><tr><th>Description</th><th class="text-end">Amount ({{ $crmCurrencySymbol }})</th></tr></thead><tbody>
        <tr><td>Rental ({{ $rental->billable_units }} {{ $rental->billable_units === 1 ? 'unit' : 'units' }} × {{ $crmCurrencySymbol }}{{ number_format((float) $rental->rate, 2) }})</td><td class="text-end">{{ $crmCurrencySymbol }}{{ number_format((float) $rental->base_amount, 2) }}</td></tr>
        @if((float) $rental->discount > 0)<tr><td>Discount</td><td class="text-end">− {{ $crmCurrencySymbol }}{{ number_format((float) $rental->discount, 2) }}</td></tr>@endif
        @if($unitemizedAdditionalCharges > 0)<tr><td>Additional Charges</td><td class="text-end">{{ $crmCurrencySymbol }}{{ number_format($unitemizedAdditionalCharges, 2) }}</td></tr>@endif
        @if((float) $rental->tax_amount > 0)<tr><td>Tax</td><td class="text-end">{{ $crmCurrencySymbol }}{{ number_format((float) $rental->tax_amount, 2) }}</td></tr>@endif
        @foreach($rental->charges as $charge)<tr><td>{{ ucfirst(str_replace('_', ' ', $charge->charge_type)) }}: {{ $charge->description }}</td><td class="text-end">{{ $crmCurrencySymbol }}{{ number_format((float) $charge->amount, 2) }}</td></tr>@endforeach
        <tr class="fw-bold border-top"><td>Rental Total</td><td class="text-end">{{ $crmCurrencySymbol }}{{ number_format((float) $rental->total_amount, 2) }}</td></tr>
    </tbody></table></div>
    <div class="row g-4 mb-4">
        <div class="col-md-6"><div class="invoice-label">Payment Summary</div><div>Paid: {{ $crmCurrencySymbol }}{{ number_format((float) $paidAmount, 2) }}</div><div>Balance: {{ $crmCurrencySymbol }}{{ number_format((float) $rental->balance_amount, 2) }}</div><div>Payment status: <strong>{{ (float) $rental->balance_amount <= 0 ? 'Paid' : ($paidAmount > 0 ? 'Partially Paid' : 'Unpaid') }}</strong></div></div>
        <div class="col-md-6"><div class="invoice-total p-3"><div class="invoice-label">Security Deposit</div><div>Required: {{ $crmCurrencySymbol }}{{ number_format((float) $rental->security_deposit, 2) }}</div><div>Held: {{ $crmCurrencySymbol }}{{ number_format((float) $depositPaid, 2) }}</div><div class="mt-2">Deposit is tracked separately from rental revenue.</div></div></div>
    </div>
    <div class="border-top pt-3 small text-muted">{{ $rental->terms ?: $crmSettings['invoice_footer'] }}</div>
    @if($rental->terms_document_path)<div class="small mt-2">Terms & Conditions document: {{ $rental->terms_document_name }}</div>@endif
    <div class="text-center mt-4 print-hidden"><button type="button" class="btn btn-dark" onclick="window.print()"><i class="bi bi-printer me-1"></i>Print / Save PDF</button><a href="{{ route('rentals.show', $rental) }}" class="btn btn-outline-secondary ms-2">Back to Rental</a></div>
</div>
</body>
</html>
