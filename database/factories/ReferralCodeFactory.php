<?php

namespace Database\Factories;

use App\Models\ReferralCode;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<ReferralCode>
 */
class ReferralCodeFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => strtoupper(Str::random(8)),
            'user_id' => (string) fake()->randomNumber(5),
            'owner_name' => fake()->name(),
            'type' => fake()->randomElement(['standard', 'premium', 'affiliate']),
            'usage_limit' => fake()->optional()->numberBetween(1, 100),
            'usage_count' => 0,
            'is_active' => true,
            'expires_at' => fake()->optional()->dateTimeBetween('+1 week', '+1 year'),
        ];
    }

    public function inactive(): static
    {
        return $this->state(['is_active' => false]);
    }

    public function expired(): static
    {
        return $this->state(['expires_at' => now()->subDay()]);
    }

    public function limitReached(): static
    {
        return $this->state(fn (array $attributes) => [
            'usage_limit' => 5,
            'usage_count' => 5,
        ]);
    }

    public function unlimited(): static
    {
        return $this->state(['usage_limit' => null]);
    }
}
