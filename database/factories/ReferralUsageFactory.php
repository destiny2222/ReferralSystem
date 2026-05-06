<?php

namespace Database\Factories;

use App\Models\ReferralCode;
use App\Models\ReferralUsage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ReferralUsage>
 */
class ReferralUsageFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'referral_code_id' => ReferralCode::factory(),
            'referred_user_id' => (string) fake()->randomNumber(5),
            'referred_user_name' => fake()->name(),
            'app_identifier' => fake()->optional()->word(),
            'metadata' => null,
        ];
    }
}
