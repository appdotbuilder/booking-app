<?php

namespace Database\Factories;

use App\Models\Business;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Staff>
 */
class StaffFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $positions = ['Manager', 'Senior Specialist', 'Specialist', 'Junior Specialist', 'Trainee'];

        return [
            'user_id' => User::factory()->state(['role' => 'staff']),
            'business_id' => Business::factory(),
            'position' => fake()->randomElement($positions),
            'bio' => fake()->paragraph(),
            'working_hours' => [
                'monday' => ['09:00', '17:00'],
                'tuesday' => ['09:00', '17:00'],
                'wednesday' => ['09:00', '17:00'],
                'thursday' => ['09:00', '17:00'],
                'friday' => ['09:00', '17:00'],
                'saturday' => ['10:00', '16:00'],
                'sunday' => null,
            ],
            'availability_settings' => [
                'lunch_break' => ['12:00', '13:00'],
                'break_duration' => 15,
            ],
            'hourly_rate' => fake()->randomFloat(2, 15, 75),
            'commission_rate' => fake()->randomFloat(2, 5, 25),
            'can_book_for_others' => fake()->boolean(30),
            'is_active' => true,
        ];
    }

    /**
     * Indicate that the staff member can book for others.
     */
    public function canBookForOthers(): static
    {
        return $this->state(fn (array $attributes) => [
            'can_book_for_others' => true,
        ]);
    }

    /**
     * Indicate that the staff member is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}