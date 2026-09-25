<?php

namespace App\Http\Controllers;

use App\Models\Agreement;
use App\Models\AgreementPayment;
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
            'payment_date' => ['required', 'date'],
            'amount' => ['required', 'numeric', 'min:0'],
            'reference' => ['nullable', 'string', 'max:120'],
            'status' => ['required', 'in:pending,paid,overdue,cancelled'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $payment = $agreement->payments()->create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Payment history updated.',
            'payment' => $payment,
        ], 201);
    }
}
