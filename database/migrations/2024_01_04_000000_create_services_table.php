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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->text('description')->nullable();
            $table->integer('duration')->comment('Duration in minutes');
            $table->decimal('price', 10, 2);
            $table->decimal('deposit_amount', 10, 2)->nullable();
            $table->boolean('requires_deposit')->default(false);
            $table->string('category')->nullable();
            $table->boolean('is_virtual')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('buffer_time_before')->default(0)->comment('Buffer time in minutes before appointment');
            $table->integer('buffer_time_after')->default(0)->comment('Buffer time in minutes after appointment');
            $table->json('booking_settings')->nullable()->comment('Service-specific booking rules');
            $table->string('image_path')->nullable();
            $table->timestamps();
            
            $table->index('business_id');
            $table->index('is_active');
            $table->index('category');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};