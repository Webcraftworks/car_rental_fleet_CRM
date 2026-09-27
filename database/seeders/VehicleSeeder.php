<?php

namespace Database\Seeders;

use App\Models\Owner;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;

class VehicleSeeder extends Seeder
{
    public function run(): void
    {
        $vehicles = [
            ['make' => 'Toyota', 'model' => 'Camry', 'year' => 2023, 'color' => 'White'],
            ['make' => 'Nissan', 'model' => 'Altima', 'year' => 2022, 'color' => 'Silver'],
            ['make' => 'Honda', 'model' => 'Accord', 'year' => 2024, 'color' => 'Black'],
            ['make' => 'Hyundai', 'model' => 'Sonata', 'year' => 2023, 'color' => 'Blue'],
            ['make' => 'Kia', 'model' => 'K5', 'year' => 2024, 'color' => 'Gray'],
            ['make' => 'Mazda', 'model' => '6', 'year' => 2022, 'color' => 'Red'],
            ['make' => 'Ford', 'model' => 'Taurus', 'year' => 2023, 'color' => 'Black'],
            ['make' => 'BMW', 'model' => '520i', 'year' => 2024, 'color' => 'White'],
            ['make' => 'Mercedes-Benz', 'model' => 'E200', 'year' => 2023, 'color' => 'Silver'],
            ['make' => 'Lexus', 'model' => 'ES 350', 'year' => 2024, 'color' => 'Blue'],
        ];

        foreach ($vehicles as $index => $vehicle) {
            $number = $index + 1;
            $owner = Owner::query()
                ->where('owner_series', sprintf('OWN-DEMO-%03d', $number))
                ->firstOrFail();

            Vehicle::updateOrCreate(
                ['registration_number' => sprintf('DEMO-CAR-%03d', $number)],
                [
                    'owner_id' => $owner->id,
                    'name' => $vehicle['make'].' '.$vehicle['model'],
                    'make' => $vehicle['make'],
                    'model' => $vehicle['model'],
                    'year' => $vehicle['year'],
                    'color' => $vehicle['color'],
                    'fuel_type' => 'Petrol',
                    'seating_capacity' => 5,
                    'attached_at' => now()->toDateString(),
                    'category' => 'Sedan',
                    'monthly_owner_rent' => 3500 + ($number * 200),
                    'odometer' => 12000 + ($number * 1500),
                    'fuel_level' => 80,
                    'location' => $owner->city,
                    'status' => 'available',
                ]
            );
        }
    }
}