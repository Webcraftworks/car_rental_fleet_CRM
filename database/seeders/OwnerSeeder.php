<?php

namespace Database\Seeders;

use App\Models\Owner;
use Illuminate\Database\Seeder;

class OwnerSeeder extends Seeder
{
    public function run(): void
    {
        $owners = [
            ['name' => 'Apex Mobility', 'city' => 'Dubai'],
            ['name' => 'Cedar Fleet Services', 'city' => 'Abu Dhabi'],
            ['name' => 'Horizon Auto Group', 'city' => 'Sharjah'],
            ['name' => 'Metro Drive Holdings', 'city' => 'Ajman'],
            ['name' => 'Summit Vehicle Partners', 'city' => 'Al Ain'],
            ['name' => 'Desert Star Mobility', 'city' => 'Fujairah'],
            ['name' => 'Coastal Road Motors', 'city' => 'Ras Al Khaimah'],
            ['name' => 'Palm City Transport', 'city' => 'Umm Al Quwain'],
            ['name' => 'Emirates Executive Cars', 'city' => 'Dubai'],
            ['name' => 'Blue Dune Auto Leasing', 'city' => 'Abu Dhabi'],
        ];

        foreach ($owners as $index => $owner) {
            $number = $index + 1;
            $series = sprintf('OWN-DEMO-%03d', $number);

            Owner::updateOrCreate(
                ['owner_series' => $series],
                [
                    'name' => $owner['name'],
                    'email' => sprintf('owner.demo.%02d@example.com', $number),
                    'phone' => sprintf('+971500000%03d', $number),
                    'address' => sprintf('%d Fleet Road', 10 + $number),
                    'city' => $owner['city'],
                    'state' => $owner['city'],
                    'country' => 'United Arab Emirates',
                    'status' => 'active',
                    'agreement_state' => 'active',
                    'monthly_payout' => 4500 + ($number * 250),
                    'bank_name' => 'Emirates NBD',
                    'account_holder_name' => $owner['name'],
                    'bank_account_number' => sprintf('100000000%02d', $number),
                    'pin_code' => sprintf('%05d', 10000 + $number),
                    'ifsc_code' => sprintf('DEMO0%06d', $number),
                    'kyc_status' => 'verified',
                    'notes' => 'Demo owner record.',
                ]
            );
        }
    }
}