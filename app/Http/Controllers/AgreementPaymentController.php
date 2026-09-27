<?php

namespace App\Http\Controllers;

use App\Models\Agreement;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AgreementPaymentController extends Controller
{
    public function store(Request $request, Agreement $agreement): JsonResponse
    {
        abort_unless(
            $request->user()->can('permission', 'agreements.edit'),
            403
        );

        $validated = $request->validate([
            'payment_date' => ['nullable', 'date'],
            'amount' => ['nullable', 'numeric', 'min:0'],
            'reference' => ['nullable', 'string', 'max:120'],
            'status' => ['nullable', 'in:pending,paid,overdue,cancelled'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $payment = $agreement->payments()->create(array_merge($validated, [
            'payment_date' => $validated['payment_date'] ?? null,
            'amount' => $validated['amount'] ?? 0,
            'status' => $validated['status'] ?? 'pending',
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Payment history updated.',
            'payment' => $payment,
        ], 201);
    }
}
