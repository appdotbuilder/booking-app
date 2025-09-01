<?php

namespace Database\Factories;

use App\Models\Business;
use App\Models\Service;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Appointment>
 */
class AppointmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $business = Business::factory()->create();
        $service = Service::factory()->for($business)->create();
        $staff = Staff::factory()->for($business)->create();
        
        $startTime = fake()->dateTimeBetween('now', '+30 days');
        $endTime = clone $startTime;
        $endTime->add(new \DateInterval('PT' . $service->duration . 'M'));

        $statuses = ['pending', 'confirmed', 'in_progress', 'completed', 'cancelled'];
        $paymentStatuses = ['pending', 'partial', 'paid', 'refunded'];

        return [
            'business_id' => $business->id,
            'customer_id' => User::factory()->state(['role' => 'customer']),
            'staff_id' => $staff->id,
            'service_id' => $service->id,
            'start_time' => $startTime,
            'end_time' => $endTime,
            'status' => fake()->randomElement($statuses),
            'price' => $service->price,
            'deposit_paid' => 0,
            'total_paid' => 0,
            'payment_status' => fake()->randomElement($paymentStatuses),
            'notes' => fake()->optional()->sentence(),
            'is_virtual' => $service->is_virtual,
            'virtual_meeting_link' => $service->is_virtual ? fake()->url() : null,
        ];
    }

    /**
     * Indicate that the appointment is confirmed.
     */
    public function confirmed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'confirmed',
        ]);
    }

    /**
     * Indicate that the appointment is completed.
     */
    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'completed',
            'payment_status' => 'paid',
            'total_paid' => $attributes['price'],
        ]);
    }

    /**
     * Indicate that the appointment is cancelled.
     */
    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'cancelled',
            'cancelled_at' => fake()->dateTimeBetween('-7 days', 'now'),
            'cancelled_by' => User::factory(),
            'cancellation_reason' => fake()->sentence(),
        ]);
    }

    /**
     * Indicate that the appointment is virtual.
     */
    public function virtual(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_virtual' => true,
            'virtual_meeting_link' => fake()->url(),
        ]);
    }
}