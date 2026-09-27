<?php

namespace Database\Seeders;

use App\Models\Agreement;
use App\Models\Owner;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;

class AgreementSeeder extends Seeder
{
    public function run(): void
    {
        $startDate = now()->startOfDay();
        $endDate = $startDate->copy()->addYear();

        for ($number = 1; $number <= 10; $number++) {
            $owner = Owner::query()
                ->where('owner_series', sprintf('OWN-DEMO-%03d', $number))
                ->firstOrFail();
            $vehicle = Vehicle::query()
                ->where('registration_number', sprintf('DEMO-CAR-%03d', $number))
                ->firstOrFail();

            Agreement::updateOrCreate(
                ['agreement_series' => sprintf('AGR-DEMO-%03d', $number)],
                [
                    'owner_id' => $owner->id,
                    'vehicle_id' => $vehicle->id,
                    'vehicle_reference' => $vehicle->registration_number,
                    'start_date' => $startDate->toDateString(),
                    'end_date' => $endDate->toDateString(),
                    'duration_days' => $startDate->diffInDays($endDate) + 1,
                    'monthly_rent' => 4000 + ($number * 250),
                    'payment_due_day' => 5,
                    'security_deposit' => 8000 + ($number * 500),
                    'status' => 'active',
                    'renewal_option' => 'manual_review',
                    'renewal_active' => false,
                    'expiry_date' => $endDate->toDateString(),
                    'terms' => 'Demo vehicle rental agreement.',
                    'notes' => 'Demo agreement record.',
                ]
            );
        }
    }
}