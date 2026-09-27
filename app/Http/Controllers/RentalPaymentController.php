<?php

namespace App\Http\Controllers;

use App\Http\Requests\Rental\StoreRentalPaymentRequest;
use App\Models\Rental;
use App\Models\RentalPayment;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class RentalPaymentController extends Controller
{
    public function store(StoreRentalPaymentRequest $request, Rental $rental): JsonResponse
    {
        $validated = $request->validated();
        $amount = round((float) $validated['amount'], 2);

        $payment = DB::transaction(function () use ($request, $rental, $validated, $amount) {
            $lockedRental = Rental::query()->lockForUpdate()->findOrFail($rental->id);
            $this->ensureOpeningAdvance($lockedRental);
            $netRental = $this->netAmount($lockedRental, 'rental');
            $netDeposit = $this->netAmount($lockedRental, 'security_deposit');
            $isRefund = $validated['transaction_type'] === 'refund';
            $category = $validated['category'];
            $currentAmount = $category === 'security_deposit' ? $netDeposit : $netRental;
            $limit = $category === 'security_deposit' ? (float) $lockedRental->security_deposit : (float) $lockedRental->total_amount;

            if ($isRefund && $amount > $currentAmount) {
                throw ValidationException::withMessages([
                    'amount' => 'Refund cannot exceed the posted amount for this category.',
                ]);
            }

            if (! $isRefund && $currentAmount + $amount > $limit) {
                throw ValidationException::withMessages([
                    'amount' => 'Payment cannot exceed the remaining amount for this category.',
                ]);
            }

            $payment = $lockedRental->payments()->create([
                'user_id' => $request->user()->id,
                'payment_number' => 'TMP-'.Str::uuid(),
                'transaction_type' => $validated['transaction_type'],
                'category' => $category,
                'payment_date' => $validated['payment_date'],
                'amount' => $amount,
                'payment_method' => $validated['payment_method'],
                'reference' => $validated['reference'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'status' => 'posted',
            ]);
            $payment->update(['payment_number' => $this->paymentNumberForId($payment->id)]);

            $netRentalAfter = $this->netAmount($lockedRental, 'rental');
            $lockedRental->update([
                'advance_paid' => $netRentalAfter,
                'balance_amount' => max(0, round((float) $lockedRental->total_amount - $netRentalAfter, 2)),
            ]);
            $lockedRental->histories()->create([
                'user_id' => $request->user()->id,
                'event_type' => $isRefund ? 'payment_refunded' : 'payment_received',
                'message' => ($isRefund ? 'Rental payment refunded.' : 'Rental payment received.').' '.$payment->payment_number,
                'metadata' => ['payment_id' => $payment->id, 'amount' => $amount, 'category' => $category],
            ]);

            return $payment;
        });

        return response()->json([
            'success' => true,
            'message' => $validated['transaction_type'] === 'refund' ? 'Refund recorded successfully.' : 'Payment recorded successfully.',
            'payment' => $payment->load('user:id,name'),
            'balance_amount' => $payment->rental->fresh()->balance_amount,
        ], 201);
    }

    private function netAmount(Rental $rental, string $category): float
    {
        $query = $rental->payments()
            ->reorder()
            ->whereIn('category', $category === 'rental' ? ['rental', 'additional_charge'] : [$category])
            ->where('status', 'posted')
            ->selectRaw("COALESCE(SUM(CASE WHEN transaction_type = 'payment' THEN amount ELSE -amount END), 0) AS net_amount");

        return round((float) $query->value('net_amount'), 2);
    }

    private function ensureOpeningAdvance(Rental $rental): void
    {
        if ((float) $rental->advance_paid <= 0 || $rental->payments()->where('category', 'rental')->exists()) {
            return;
        }

        $openingPayment = $rental->payments()->create([
            'user_id' => null,
            'payment_number' => 'TMP-'.Str::uuid(),
            'transaction_type' => 'payment',
            'category' => 'rental',
            'payment_date' => $rental->created_at ?? now(),
            'amount' => $rental->advance_paid,
            'payment_method' => 'other',
            'reference' => 'Opening booking advance',
            'notes' => 'Imported from the booking advance balance.',
            'status' => 'posted',
        ]);
        $openingPayment->update(['payment_number' => $this->paymentNumberForId($openingPayment->id)]);
    }

    private function paymentNumberForId(int $paymentId): string
    {
        $sequence = $paymentId;

        do {
            $number = sprintf('PAY-%s-%05d', now()->year, $sequence++);
        } while (RentalPayment::withTrashed()->where('payment_number', $number)->exists());

        return $number;
    }
}
