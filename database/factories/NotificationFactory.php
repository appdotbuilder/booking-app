<?php

namespace Database\Factories;

use App\Models\Appointment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Notification>
 */
class NotificationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $types = ['booking_confirmation', 'reminder', 'cancellation', 'reschedule', 'payment', 'general'];
        $channels = ['email', 'sms', 'push', 'in_app'];
        $statuses = ['pending', 'sent', 'failed', 'cancelled'];

        $type = fake()->randomElement($types);
        $channel = fake()->randomElement($channels);
        $status = fake()->randomElement($statuses);

        $subjects = [
            'booking_confirmation' => 'Appointment Confirmed',
            'reminder' => 'Appointment Reminder',
            'cancellation' => 'Appointment Cancelled',
            'reschedule' => 'Appointment Rescheduled',
            'payment' => 'Payment Confirmation',
            'general' => 'Important Update',
        ];

        $messages = [
            'booking_confirmation' => 'Your appointment has been confirmed for {date} at {time}.',
            'reminder' => 'You have an upcoming appointment tomorrow at {time}.',
            'cancellation' => 'Your appointment scheduled for {date} has been cancelled.',
            'reschedule' => 'Your appointment has been rescheduled to {date} at {time}.',
            'payment' => 'Your payment of {amount} has been processed successfully.',
            'general' => 'We have an important update regarding your account.',
        ];

        return [
            'user_id' => User::factory(),
            'appointment_id' => fake()->optional(80)->randomElement([
                null,
                Appointment::factory()
            ]),
            'type' => $type,
            'channel' => $channel,
            'subject' => $subjects[$type] ?? fake()->sentence(3),
            'message' => $messages[$type] ?? fake()->paragraph(),
            'scheduled_for' => fake()->optional(60)->dateTimeBetween('now', '+7 days'),
            'status' => $status,
            'sent_at' => $status === 'sent' ? fake()->dateTimeBetween('-30 days', 'now') : null,
            'failure_reason' => $status === 'failed' ? fake()->sentence() : null,
            'metadata' => fake()->optional(40)->randomElements([
                'template_id' => fake()->regexify('[a-z0-9]{8}'),
                'priority' => fake()->randomElement(['low', 'normal', 'high']),
                'retry_count' => fake()->numberBetween(0, 3),
            ]),
        ];
    }

    /**
     * Indicate that the notification is a booking confirmation.
     */
    public function bookingConfirmation(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'booking_confirmation',
            'subject' => 'Appointment Confirmed',
            'message' => 'Your appointment has been confirmed. We look forward to seeing you!',
        ]);
    }

    /**
     * Indicate that the notification is a reminder.
     */
    public function reminder(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'reminder',
            'subject' => 'Appointment Reminder',
            'message' => 'This is a friendly reminder about your upcoming appointment.',
        ]);
    }

    /**
     * Indicate that the notification was sent successfully.
     */
    public function sent(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'sent',
            'sent_at' => fake()->dateTimeBetween('-30 days', 'now'),
            'failure_reason' => null,
        ]);
    }

    /**
     * Indicate that the notification failed to send.
     */
    public function failed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'failed',
            'sent_at' => null,
            'failure_reason' => fake()->randomElement([
                'Invalid email address',
                'SMS delivery failed',
                'Push notification error',
                'Network timeout'
            ]),
        ]);
    }
}