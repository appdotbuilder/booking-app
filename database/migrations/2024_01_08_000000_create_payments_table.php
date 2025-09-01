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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('appointment_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('payment_intent_id')->nullable()->comment('Stripe payment intent ID');
            $table->decimal('amount', 10, 2);
            $table->string('currency', 3)->default('USD');
            $table->enum('type', ['deposit', 'full_payment', 'additional', 'refund']);
            $table->enum('status', ['pending', 'processing', 'succeeded', 'failed', 'cancelled', 'refunded'])->default('pending');
            $table->string('payment_method')->nullable()->comment('card, cash, bank_transfer, etc.');
            $table->string('gateway')->nullable()->comment('stripe, paypal, square, etc.');
            $table->string('transaction_id')->nullable()->comment('Gateway transaction ID');
            $table->text('gateway_response')->nullable()->comment('Full gateway response for debugging');
            $table->timestamp('processed_at')->nullable();
            $table->text('failure_reason')->nullable();
            $table->timestamps();
            
            $table->index('appointment_id');
            $table->index('user_id');
            $table->index('status');
            $table->index('payment_intent_id');
            $table->index('transaction_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};