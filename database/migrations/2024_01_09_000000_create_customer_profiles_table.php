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
        Schema::create('customer_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('business_id')->constrained()->onDelete('cascade');
            $table->integer('loyalty_points')->default(0);
            $table->integer('total_appointments')->default(0);
            $table->decimal('total_spent', 12, 2)->default(0);
            $table->timestamp('first_visit')->nullable();
            $table->timestamp('last_visit')->nullable();
            $table->json('preferences')->nullable()->comment('Service preferences, staff preferences, etc.');
            $table->text('notes')->nullable()->comment('Staff notes about customer');
            $table->boolean('is_vip')->default(false);
            $table->string('referral_code')->nullable()->unique();
            $table->foreignId('referred_by')->nullable()->constrained('users');
            $table->timestamps();
            
            $table->unique(['user_id', 'business_id']);
            $table->index('business_id');
            $table->index('loyalty_points');
            $table->index('total_spent');
            $table->index('is_vip');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_profiles');
    }
};