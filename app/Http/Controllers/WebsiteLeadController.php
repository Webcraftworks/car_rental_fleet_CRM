<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\WebsiteLead;
use App\Services\CrmSettingsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class WebsiteLeadController extends Controller
{
    public function store(Request $request, CrmSettingsService $settings): JsonResponse
    {
        $validated = $request->validate([
            'phone' => ['required', 'string', 'max:30', 'regex:/^\+?[0-9\s().-]{7,30}$/'],
            'vehicle_id' => [
                'required',
                'integer',
                Rule::exists('vehicles', 'id')
                    ->where(fn ($query) => $query->where('status', 'available')->whereNull('deleted_at')),
            ],
        ]);

        $phoneDigits = preg_replace('/\D+/', '', $validated['phone']);
        if (strlen($phoneDigits) < 7 || strlen($phoneDigits) > 15) {
            return response()->json([
                'message' => 'Enter a phone number with 7 to 15 digits.',
                'errors' => ['phone' => ['Enter a phone number with 7 to 15 digits.']],
            ], 422);
        }
        $phone = str_starts_with(trim($validated['phone']), '+')
            ? '+'.$phoneDigits
            : (strlen($phoneDigits) === 10 ? '+91'.$phoneDigits : $phoneDigits);

        $vehicle = Vehicle::query()->findOrFail($validated['vehicle_id']);
        $vehicleName = $vehicle->name ?: trim(($vehicle->make ?? '').' '.($vehicle->model ?? ''));
        $settingsValues = $settings->all();
        $currencySymbol = $settings->currencySymbol();
        $details = collect([
            'Variant' => $vehicle->variant,
            'Year' => $vehicle->year,
            'Category' => $vehicle->category,
            'Fuel' => $vehicle->fuel_type,
            'Seating' => $vehicle->seating_capacity ? $vehicle->seating_capacity.' seats' : null,
            'Daily rate' => (float) $vehicle->daily_rate > 0
                ? $currencySymbol.number_format((float) $vehicle->daily_rate, 0).' per day'
                : 'Please share the current rate',
        ])->filter(fn ($value) => filled($value));

        $lead = WebsiteLead::query()->create([
            'phone' => $phone,
            'vehicle_id' => $vehicle->id,
            'vehicle_name' => $vehicleName ?: 'Self-drive car',
            'vehicle_details' => $details->map(fn ($value, $label) => $label.': '.$value)->implode("\n"),
        ]);

        $whatsAppNumber = preg_replace('/\D+/', '', (string) $settingsValues['contact_whatsapp_number']);
        $message = "Hi, I would like to check availability and book this car:\n\n"
            .'Car: '.$lead->vehicle_name."\n"
            .$lead->vehicle_details."\n\n"
            .'My contact number: '.$lead->phone."\n"
            .'My travel dates are: ___. Please share availability and booking details. Thank you.';

        return response()->json([
            'success' => true,
            'whatsapp_url' => 'https://wa.me/'.$whatsAppNumber.'?text='.rawurlencode($message),
        ], 201);
    }

    public function index(Request $request): View
    {
        abort_unless($request->user()->can('permission', 'customers.view'), 403);

        $leads = WebsiteLead::query()
            ->latest()
            ->paginate(25);

        $summary = [
            'total' => WebsiteLead::query()->count(),
            'today' => WebsiteLead::query()->whereDate('created_at', today())->count(),
        ];

        return view('website-leads.index', compact('leads', 'summary'));
    }
}
