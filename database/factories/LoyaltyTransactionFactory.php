<?php

namespace Database\Factories;

use App\Models\Appointment;
use App\Models\CustomerProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\LoyaltyTransaction>
 */
class LoyaltyTransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $types = ['earned', 'redeemed', 'expired', 'adjustment'];
        $type = fake()->randomElement($types);

        $points = match($type) {
            'earned' => fake()->numberBetween(10, 100),
            'redeemed' => -fake()->numberBetween(50, 500),
            'expired' => -fake()->numberBetween(10, 200),
            'adjustment' => fake()->randomElement([
                fake()->numberBetween(1, 50), 
                -fake()->numberBetween(1, 50)
            ]),
            default => fake()->numberBetween(10, 100),
        };

        $descriptions = [
            'earned' => [
                'Points earned from appointment',
                'Bonus points for review',
                'Referral bonus points',
                'Birthday bonus points'
            ],
            'redeemed' => [
                'Points redeemed for discount',
                'Points used for free service',
                'Points exchanged for gift card'
            ],
            'expired' => [
                'Points expired after 1 year',
                'Seasonal points expired'
            ],
            'adjustment' => [
                'Manual points adjustment',
                'System correction',
                'Customer service adjustment'
            ]
        ];

        return [
            'customer_profile_id' => CustomerProfile::factory(),
            'appointment_id' => fake()->optional(70)->randomElement([
                null,
                Appointment::factory()
            ]),
            'type' => $type,
            'points' => $points,
            'description' => fake()->randomElement($descriptions[$type]),
            'expires_at' => $type === 'earned' ? fake()->dateTimeBetween('+6 months', '+1 year') : null,
        ];
    }

    /**
     * Indicate that points were earned.
     */
    public function earned(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'earned',
            'points' => fake()->numberBetween(10, 100),
            'description' => fake()->randomElement([
                'Points earned from appointment',
                'Bonus points for review',
                'Referral bonus points'
            ]),
            'expires_at' => fake()->dateTimeBetween('+6 months', '+1 year'),
        ]);
    }

    /**
     * Indicate that points were redeemed.
     */
    public function redeemed(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'redeemed',
            'points' => -fake()->numberBetween(50, 500),
            'description' => fake()->randomElement([
                'Points redeemed for discount',
                'Points used for free service'
            ]),
            'expires_at' => null,
        ]);
    }

    /**
     * Indicate that points have expired.
     */
    public function expired(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'expired',
            'points' => -fake()->numberBetween(10, 200),
            'description' => 'Points expired after 1 year',
            'expires_at' => null,
        ]);
    }
}