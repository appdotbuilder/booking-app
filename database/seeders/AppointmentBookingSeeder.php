<?php

namespace Database\Seeders;

use App\Models\Business;
use App\Models\Service;
use App\Models\Staff;
use App\Models\User;
use App\Models\Appointment;
use App\Models\CustomerProfile;
use Illuminate\Database\Seeder;

class AppointmentBookingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin users (business owners)
        $businessOwner1 = User::factory()->create([
            'name' => 'Sarah Johnson',
            'email' => 'sarah@beautyspot.com',
            'role' => 'admin',
        ]);

        $businessOwner2 = User::factory()->create([
            'name' => 'Michael Chen',
            'email' => 'michael@wellnesshub.com',
            'role' => 'admin',
        ]);

        // Create businesses
        $beautySpot = Business::factory()->create([
            'owner_id' => $businessOwner1->id,
            'name' => 'Beauty Spot Salon',
            'description' => 'Premium beauty services in the heart of the city. Expert stylists and relaxing atmosphere.',
            'phone' => '+1 (555) 123-4567',
            'email' => 'info@beautyspot.com',
            'address' => '123 Main Street, Downtown, CA 90210',
        ]);

        $wellnessHub = Business::factory()->create([
            'owner_id' => $businessOwner2->id,
            'name' => 'Wellness Hub',
            'description' => 'Holistic health and wellness center offering personalized care and virtual consultations.',
            'phone' => '+1 (555) 987-6543',
            'email' => 'hello@wellnesshub.com',
            'address' => '456 Oak Avenue, Midtown, CA 90211',
        ]);

        // Create services for Beauty Spot
        $haircut = Service::factory()->create([
            'business_id' => $beautySpot->id,
            'name' => 'Signature Haircut',
            'description' => 'Professional haircut with wash and styling',
            'duration' => 60,
            'price' => 65.00,
            'category' => 'Hair & Beauty',
        ]);

        $coloring = Service::factory()->create([
            'business_id' => $beautySpot->id,
            'name' => 'Hair Coloring',
            'description' => 'Full color treatment with premium products',
            'duration' => 120,
            'price' => 150.00,
            'category' => 'Hair & Beauty',
            'requires_deposit' => true,
            'deposit_amount' => 50.00,
        ]);

        $manicure = Service::factory()->create([
            'business_id' => $beautySpot->id,
            'name' => 'Luxury Manicure',
            'description' => 'Complete nail care with gel polish',
            'duration' => 45,
            'price' => 35.00,
            'category' => 'Hair & Beauty',
        ]);

        $facial = Service::factory()->create([
            'business_id' => $beautySpot->id,
            'name' => 'Deep Cleansing Facial',
            'description' => 'Relaxing facial treatment for all skin types',
            'duration' => 90,
            'price' => 85.00,
            'category' => 'Hair & Beauty',
        ]);

        // Create services for Wellness Hub
        $consultation = Service::factory()->create([
            'business_id' => $wellnessHub->id,
            'name' => 'Health Consultation',
            'description' => 'Comprehensive health assessment and planning',
            'duration' => 60,
            'price' => 120.00,
            'category' => 'Health & Wellness',
            'is_virtual' => true,
        ]);

        $massage = Service::factory()->create([
            'business_id' => $wellnessHub->id,
            'name' => 'Therapeutic Massage',
            'description' => 'Deep tissue massage for stress relief',
            'duration' => 90,
            'price' => 95.00,
            'category' => 'Health & Wellness',
        ]);

        $nutrition = Service::factory()->create([
            'business_id' => $wellnessHub->id,
            'name' => 'Nutrition Coaching',
            'description' => 'Personalized nutrition plan and guidance',
            'duration' => 45,
            'price' => 75.00,
            'category' => 'Health & Wellness',
            'is_virtual' => true,
        ]);

        // Create staff for Beauty Spot
        $emma = User::factory()->create([
            'name' => 'Emma Thompson',
            'email' => 'emma@beautyspot.com',
            'role' => 'staff',
        ]);

        $emmaStaff = Staff::factory()->create([
            'user_id' => $emma->id,
            'business_id' => $beautySpot->id,
            'position' => 'Senior Hair Stylist',
            'bio' => 'Expert in modern cuts and color with 8 years of experience.',
        ]);

        $james = User::factory()->create([
            'name' => 'James Wilson',
            'email' => 'james@beautyspot.com',
            'role' => 'staff',
        ]);

        $jamesStaff = Staff::factory()->create([
            'user_id' => $james->id,
            'business_id' => $beautySpot->id,
            'position' => 'Nail Technician',
            'bio' => 'Specialized in nail art and luxury manicures.',
        ]);

        // Create staff for Wellness Hub
        $lisa = User::factory()->create([
            'name' => 'Dr. Lisa Rodriguez',
            'email' => 'lisa@wellnesshub.com',
            'role' => 'staff',
        ]);

        $lisaStaff = Staff::factory()->create([
            'user_id' => $lisa->id,
            'business_id' => $wellnessHub->id,
            'position' => 'Wellness Consultant',
            'bio' => 'Certified health coach with expertise in holistic wellness.',
        ]);

        $alex = User::factory()->create([
            'name' => 'Alex Martinez',
            'email' => 'alex@wellnesshub.com',
            'role' => 'staff',
        ]);

        $alexStaff = Staff::factory()->create([
            'user_id' => $alex->id,
            'business_id' => $wellnessHub->id,
            'position' => 'Licensed Massage Therapist',
            'bio' => 'Specialized in therapeutic and relaxation massage techniques.',
        ]);

        // Link staff to services
        $emmaStaff->services()->attach([$haircut->id, $coloring->id, $facial->id]);
        $jamesStaff->services()->attach([$manicure->id]);
        $lisaStaff->services()->attach([$consultation->id, $nutrition->id]);
        $alexStaff->services()->attach([$massage->id]);

        // Create customer users
        $customers = User::factory(10)->create([
            'role' => 'customer',
        ]);

        // Create customer profiles
        foreach ($customers as $customer) {
            CustomerProfile::factory()->create([
                'user_id' => $customer->id,
                'business_id' => $beautySpot->id,
                'loyalty_points' => random_int(0, 500),
            ]);

            CustomerProfile::factory()->create([
                'user_id' => $customer->id,
                'business_id' => $wellnessHub->id,
                'loyalty_points' => random_int(0, 300),
            ]);
        }

        // Create some appointments for demonstration
        $services = [$haircut, $coloring, $manicure, $facial, $consultation, $massage, $nutrition];
        $staffMembers = [$emmaStaff, $jamesStaff, $lisaStaff, $alexStaff];

        foreach (range(1, 25) as $i) {
            $service = fake()->randomElement($services);
            $business = $service->business;
            
            // Find staff that can provide this service  
            $availableStaff = collect($staffMembers)->filter(function ($staff) use ($service) {
                return $staff->business_id === $service->business_id && 
                       $staff->services->contains($service->id);
            });

            if ($availableStaff->isNotEmpty()) {
                $selectedStaff = $availableStaff->random();
                $customer = $customers->random();

                Appointment::factory()->create([
                    'business_id' => $business->id,
                    'customer_id' => $customer->id,
                    'staff_id' => $selectedStaff->id,
                    'service_id' => $service->id,
                    'price' => $service->price,
                    'status' => fake()->randomElement(['pending', 'confirmed', 'completed']),
                ]);
            }
        }
    }
}