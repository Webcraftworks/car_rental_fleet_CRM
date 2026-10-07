<?php

namespace App\Http\Controllers;

use App\Models\WebsiteCookieConsent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class WebsiteCookieConsentController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'visitor_id' => ['required', 'uuid'],
            'decision' => ['required', 'in:accepted_all,rejected_optional,customized'],
            'essential' => ['required', 'accepted'],
            'preferences' => ['required', 'boolean'],
            'analytics' => ['required', 'boolean'],
            'marketing' => ['required', 'boolean'],
            'page_path' => ['nullable', 'string', 'max:500', 'regex:/^\/[A-Za-z0-9\-._~%!$&\'()*+,;=:@\/]*$/'],
        ]);

        $optionalChoices = array_map(
            fn ($choice) => filter_var($choice, FILTER_VALIDATE_BOOLEAN),
            [
                $validated['preferences'],
                $validated['analytics'],
                $validated['marketing'],
            ]
        );

        if (($validated['decision'] === 'accepted_all' && in_array(false, $optionalChoices, true))
            || ($validated['decision'] === 'rejected_optional' && in_array(true, $optionalChoices, true))) {
            throw ValidationException::withMessages([
                'decision' => 'The selected choice does not match the enabled categories.',
            ]);
        }

        WebsiteCookieConsent::query()->create([
            ...$validated,
            'page_path' => $validated['page_path'] ?? '/',
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 1000),
            'consented_at' => now(),
        ]);

        return response()->json(['success' => true]);
    }

    public function index(Request $request): View
    {
        abort_unless($request->user()->can('permission', 'settings.manage'), 403);

        $consents = WebsiteCookieConsent::query()
            ->latest('consented_at')
            ->paginate(25);

        $summary = WebsiteCookieConsent::query()
            ->select('decision', DB::raw('COUNT(*) as total'))
            ->groupBy('decision')
            ->pluck('total', 'decision');

        return view('settings.cookie-consents', compact('consents', 'summary'));
    }
}
