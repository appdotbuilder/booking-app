<?php

namespace Database\Factories;

use App\Models\Business;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CustomerProfile>
 */
class CustomerProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $firstVisit = fake()->dateTimeBetween('-2 years', '-1 month');
        $lastVisit = fake()->dateTimeBetween($firstVisit, 'now');

        return [
            'user_id' => User::factory()->customer(),
            'business_id' => Business::factory(),
            'loyalty_points' => fake()->numberBetween(0, 1000),
            'total_appointments' => fake()->numberBetween(0, 50),
            'total_spent' => fake()->randomFloat(2, 0, 5000),
            'first_visit' => $firstVisit,
            'last_visit' => $lastVisit,
            'preferences' => [
                'preferred_staff' => fake()->optional()->name(),
                'preferred_time' => fake()->randomElement(['morning', 'afternoon', 'evening']),
                'communication_preference' => fake()->randomElement(['email', 'sms', 'phone']),
            ],
            'notes' => fake()->optional()->paragraph(),
            'is_vip' => fake()->boolean(10),
            'referral_code' => fake()->optional()->regexify('[A-Z0-9]{8}'),
        ];
    }

    /**
     * Indicate that the customer is VIP.
     */
    public function vip(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_vip' => true,
            'total_spent' => fake()->randomFloat(2, 1000, 10000),
            'loyalty_points' => fake()->numberBetween(500, 2000),
        ]);
    }

    /**
     * Indicate that the customer is new.
     */
    public function newCustomer(): static
    {
        return $this->state(fn (array $attributes) => [
            'total_appointments' => 0,
            'total_spent' => 0,
            'loyalty_points' => 0,
            'first_visit' => null,
            'last_visit' => null,
        ]);
    }
}