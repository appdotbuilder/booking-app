<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('appointment_id')->nullable()->constrained()->onDelete('cascade');
            $table->enum('type', ['booking_confirmation', 'reminder', 'cancellation', 'reschedule', 'payment', 'general']);
            $table->enum('channel', ['email', 'sms', 'push', 'in_app']);
            $table->string('subject')->nullable();
            $table->text('message');
            $table->timestamp('scheduled_for')->nullable();
            $table->enum('status', ['pending', 'sent', 'failed', 'cancelled'])->default('pending');
            $table->timestamp('sent_at')->nullable();
            $table->text('failure_reason')->nullable();
            $table->json('metadata')->nullable()->comment('Additional data for the notification');
            $table->timestamps();
            
            $table->index('user_id');
            $table->index('appointment_id');
            $table->index('type');
            $table->index('status');
            $table->index('scheduled_for');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};