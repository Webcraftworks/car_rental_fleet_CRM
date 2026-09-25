<?php

namespace App\Http\Controllers;

use App\Services\DashboardAnalyticsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected DashboardAnalyticsService $analyticsService
    ) {
    }

    public function index(Request $request): View
    {
        abort_unless(
            $request->user()->can('permission', 'dashboard.view'),
            403
        );

        return view('dashboard');
    }

    public function analytics(Request $request): JsonResponse
    {
        abort_unless(
            $request->user()->can('permission', 'dashboard.view'),
            403
        );

        $period = $request->input('period', '30d');

        return response()->json(
            $this->analyticsService->getAnalytics($period)
        );
    }
}
