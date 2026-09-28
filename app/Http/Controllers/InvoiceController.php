<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    public function show(Request $request, Rental $rental): View
    {
        abort_unless($request->user()->can('permission', 'rentals.view'), 403);

        DB::transaction(function () use ($rental) {
            $lockedRental = Rental::query()->lockForUpdate()->findOrFail($rental->id);
            if (! $lockedRental->invoice_number) {
                $lockedRental->update(['invoice_number' => $this->invoiceNumberForRental($lockedRental)]);
            }
        });

        $rental->load(['customer', 'vehicle', 'charges', 'payments']);
        $rental->refresh();

        $paidAmount = $rental->payments
            ->whereIn('category', ['rental', 'additional_charge'])
            ->where('status', 'posted')
            ->sum(fn ($payment) => $payment->transaction_type === 'refund' ? -(float) $payment->amount : (float) $payment->amount);
        $depositPaid = $rental->payments
            ->where('category', 'security_deposit')
            ->where('status', 'posted')
            ->sum(fn ($payment) => $payment->transaction_type === 'refund' ? -(float) $payment->amount : (float) $payment->amount);
        $itemizedCharges = (float) $rental->charges->sum('amount');
        $unitemizedAdditionalCharges = max(0, round((float) $rental->additional_charges - $itemizedCharges, 2));

        return view('rentals.invoice', compact('rental', 'paidAmount', 'depositPaid', 'unitemizedAdditionalCharges'));
    }

    private function invoiceNumberForRental(Rental $rental): string
    {
        $number = sprintf('INV-%s-%05d', now()->year, $rental->id);
        $sequence = $rental->id;
        while (Rental::withTrashed()->where('invoice_number', $number)->where('id', '!=', $rental->id)->exists()) {
            $number = sprintf('INV-%s-%05d', now()->year, ++$sequence);
        }
        return $number;
    }
}
