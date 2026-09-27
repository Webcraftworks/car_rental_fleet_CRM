<?php

namespace Database\Factories;

use App\Models\Owner;
use Illuminate\Database\Eloquent\Factories\Factory;

class OwnerFactory extends Factory
{
    protected $model = Owner::class;

    public function definition(): array
    {
        return [
            'name' => fake()->company(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'address' => fake()->streetAddress(),
            'city' => fake()->city(),
            'country' => fake()->country(),
            'owner_series' => 'OWN-'.fake()->year().'-'.fake()->numerify('###'),
            'status' => fake()->randomElement(['active', 'inactive']),
            'agreement_state' => fake()->randomElement(['active', 'expired', 'pending']),
            'monthly_payout' => fake()->randomFloat(2, 1000, 15000),
            'bank_name' => fake()->company().' Bank',
            'account_holder_name' => fake()->name(),
            'bank_account_number' => fake()->numerify('##########'),
            'pin_code' => fake()->numerify('#####'),
            'ifsc_code' => strtoupper(fake()->bothify('????0######')),
            'kyc_status' => fake()->randomElement(['verified', 'pending', 'rejected']),
            'notes' => fake()->sentence(),
        ];
    }
}
