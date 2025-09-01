<?php

namespace Database\Factories;

use App\Models\Appointment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $types = ['deposit', 'full_payment', 'additional'];
        $statuses = ['pending', 'processing', 'succeeded', 'failed'];
        $gateways = ['stripe', 'paypal', 'square'];
        $paymentMethods = ['card', 'bank_transfer', 'digital_wallet'];

        $status = fake()->randomElement($statuses);
        $processedAt = $status === 'succeeded' ? fake()->dateTimeBetween('-30 days', 'now') : null;

        return [
            'appointment_id' => Appointment::factory(),
            'user_id' => User::factory()->customer(),
            'payment_intent_id' => fake()->regexify('pi_[A-Za-z0-9]{24}'),
            'amount' => fake()->randomFloat(2, 10, 500),
            'currency' => 'USD',
            'type' => fake()->randomElement($types),
            'status' => $status,
            'payment_method' => fake()->randomElement($paymentMethods),
            'gateway' => fake()->randomElement($gateways),
            'transaction_id' => fake()->regexify('[A-Za-z0-9]{16}'),
            'gateway_response' => $status === 'succeeded' ? '{"status": "succeeded"}' : null,
            'processed_at' => $processedAt,
            'failure_reason' => $status === 'failed' ? fake()->sentence() : null,
        ];
    }

    /**
     * Indicate that the payment succeeded.
     */
    public function succeeded(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'succeeded',
            'processed_at' => fake()->dateTimeBetween('-30 days', 'now'),
            'gateway_response' => '{"status": "succeeded"}',
            'failure_reason' => null,
        ]);
    }

    /**
     * Indicate that the payment failed.
     */
    public function failed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'failed',
            'processed_at' => fake()->dateTimeBetween('-30 days', 'now'),
            'failure_reason' => fake()->randomElement([
                'Insufficient funds',
                'Card declined',
                'Expired card',
                'Network error'
            ]),
        ]);
    }

    /**
     * Indicate that this is a deposit payment.
     */
    public function deposit(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'deposit',
            'amount' => fake()->randomFloat(2, 10, 100),
        ]);
    }

    /**
     * Indicate that this is a full payment.
     */
    public function fullPayment(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'full_payment',
        ]);
    }
}