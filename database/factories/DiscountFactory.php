<?php

namespace Database\Factories;

use App\Models\Business;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Discount>
 */
class DiscountFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $types = ['percentage', 'fixed_amount', 'loyalty_points'];
        $type = fake()->randomElement($types);
        
        $value = match($type) {
            'percentage' => fake()->numberBetween(5, 50),
            'fixed_amount' => fake()->randomFloat(2, 5, 100),
            'loyalty_points' => fake()->numberBetween(100, 500),
            default => fake()->numberBetween(5, 50),
        };

        $discountNames = [
            'New Customer Special',
            'Holiday Promotion',
            'Birthday Discount',
            'Loyalty Reward',
            'Flash Sale',
            'Student Discount',
            'Senior Discount',
            'Referral Bonus'
        ];

        $startsAt = fake()->dateTimeBetween('-30 days', '+30 days');
        $expiresAt = fake()->dateTimeBetween($startsAt, '+90 days');

        return [
            'business_id' => Business::factory(),
            'name' => fake()->randomElement($discountNames),
            'code' => fake()->optional(70)->regexify('[A-Z0-9]{6,10}'),
            'description' => fake()->sentence(),
            'type' => $type,
            'value' => $value,
            'minimum_amount' => fake()->optional(60)->randomFloat(2, 20, 200),
            'usage_limit' => fake()->optional(80)->numberBetween(10, 1000),
            'usage_limit_per_customer' => fake()->optional(70)->numberBetween(1, 5),
            'used_count' => 0,
            'starts_at' => $startsAt,
            'expires_at' => $expiresAt,
            'is_active' => true,
            'applicable_services' => fake()->optional(40)->randomElements([1, 2, 3, 4, 5], fake()->numberBetween(1, 3)),
            'applicable_customer_types' => fake()->optional(50)->randomElements(['new_customer', 'returning_customer', 'vip'], fake()->numberBetween(1, 2)),
        ];
    }

    /**
     * Indicate that the discount is percentage-based.
     */
    public function percentage(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'percentage',
            'value' => fake()->numberBetween(5, 50),
        ]);
    }

    /**
     * Indicate that the discount is a fixed amount.
     */
    public function fixedAmount(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'fixed_amount',
            'value' => fake()->randomFloat(2, 5, 100),
        ]);
    }

    /**
     * Indicate that the discount is expired.
     */
    public function expired(): static
    {
        return $this->state(fn (array $attributes) => [
            'starts_at' => fake()->dateTimeBetween('-60 days', '-30 days'),
            'expires_at' => fake()->dateTimeBetween('-29 days', '-1 day'),
        ]);
    }

    /**
     * Indicate that the discount is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}