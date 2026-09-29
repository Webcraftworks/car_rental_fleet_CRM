<?php

namespace App\Http\Controllers;

use App\Models\Agreement;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AgreementBillController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->can('permission', 'agreement-bills.view'), 403);

        $agreements = Agreement::query()
            ->with(['owner:id,name,phone,email', 'vehicle:id,name,registration_number'])
            ->withCount('payments')
            ->latest('id')
            ->get();

        return view('agreement-bills.index', compact('agreements'));
    }

    public function show(Request $request, Agreement $agreement): View
    {
        abort_unless($request->user()->can('permission', 'agreement-bills.view'), 403);

        $agreement->load(['owner.images', 'vehicle.images']);
        $durationDays = $agreement->duration_days;
        if (! $durationDays && $agreement->start_date && $agreement->end_date) {
            $durationDays = $agreement->start_date->diffInDays($agreement->end_date) + 1;
        }
        $termMonths = $durationDays ? max(1, (int) round($durationDays / 30.4375)) : null;
        $totalAgreementValue = $termMonths === null ? null : (float) $agreement->monthly_rent * $termMonths;

        return view('agreement-bills.show', compact('agreement', 'termMonths', 'totalAgreementValue'));
    }
}
