<?php

namespace Database\Factories;

use App\Models\Business;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Service>
 */
class ServiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = ['Hair & Beauty', 'Health & Wellness', 'Fitness', 'Consulting', 'Automotive', 'Home Services'];
        $services = [
            'Hair & Beauty' => ['Haircut', 'Hair Coloring', 'Manicure', 'Pedicure', 'Facial', 'Massage'],
            'Health & Wellness' => ['Consultation', 'Checkup', 'Therapy Session', 'Wellness Coaching'],
            'Fitness' => ['Personal Training', 'Group Class', 'Nutrition Consultation'],
            'Consulting' => ['Business Consultation', 'Financial Planning', 'Legal Advice'],
            'Automotive' => ['Oil Change', 'Tire Service', 'Brake Inspection', 'Car Wash'],
            'Home Services' => ['Plumbing', 'Electrical Work', 'Cleaning Service', 'Lawn Care'],
        ];

        $category = fake()->randomElement($categories);
        $serviceName = fake()->randomElement($services[$category]);

        return [
            'business_id' => Business::factory(),
            'name' => $serviceName,
            'description' => fake()->sentence(),
            'duration' => fake()->randomElement([30, 45, 60, 90, 120]),
            'price' => fake()->randomFloat(2, 25, 200),
            'deposit_amount' => fake()->boolean(30) ? fake()->randomFloat(2, 10, 50) : null,
            'requires_deposit' => fake()->boolean(30),
            'category' => $category,
            'is_virtual' => fake()->boolean(20),
            'is_active' => true,
            'buffer_time_before' => fake()->randomElement([0, 5, 10, 15]),
            'buffer_time_after' => fake()->randomElement([0, 5, 10, 15]),
            'booking_settings' => [
                'max_advance_days' => fake()->numberBetween(7, 90),
                'min_advance_hours' => fake()->numberBetween(1, 24),
            ],
        ];
    }

    /**
     * Indicate that the service is virtual.
     */
    public function virtual(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_virtual' => true,
        ]);
    }

    /**
     * Indicate that the service requires a deposit.
     */
    public function withDeposit(): static
    {
        return $this->state(fn (array $attributes) => [
            'requires_deposit' => true,
            'deposit_amount' => fake()->randomFloat(2, 10, 50),
        ]);
    }

    /**
     * Indicate that the service is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}