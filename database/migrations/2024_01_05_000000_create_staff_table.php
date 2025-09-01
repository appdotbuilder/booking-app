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
        Schema::create('staff', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('business_id')->constrained()->onDelete('cascade');
            $table->string('position')->nullable();
            $table->text('bio')->nullable();
            $table->json('working_hours')->nullable()->comment('Staff working schedule');
            $table->json('availability_settings')->nullable()->comment('Break times, lunch hours, etc.');
            $table->decimal('hourly_rate', 8, 2)->nullable();
            $table->decimal('commission_rate', 5, 2)->nullable()->comment('Commission percentage');
            $table->boolean('can_book_for_others')->default(false);
            $table->boolean('is_active')->default(true);
            $table->string('profile_image_path')->nullable();
            $table->timestamps();
            
            $table->unique(['user_id', 'business_id']);
            $table->index('business_id');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('staff');
    }
};