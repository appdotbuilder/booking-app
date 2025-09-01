<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\CustomerProfile;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class DashboardService
{
    /**
     * Get admin dashboard data.
     */
    public function getAdminDashboardData($user)
    {
        $businesses = $user->ownedBusinesses;

        if ($businesses->isEmpty()) {
            return null;
        }

        $business = $businesses->first(); // For now, handle single business

        // Analytics data
        $analytics = [
            'total_revenue' => Payment::whereHas('appointment', function ($query) use ($business) {
                $query->where('business_id', $business->id);
            })->where('status', 'succeeded')->sum('amount'),
            
            'total_appointments' => Appointment::where('business_id', $business->id)->count(),
            
            'active_customers' => CustomerProfile::where('business_id', $business->id)->count(),
            
            'monthly_revenue' => Payment::whereHas('appointment', function ($query) use ($business) {
                $query->where('business_id', $business->id);
            })
            ->where('status', 'succeeded')
            ->whereMonth('created_at', now()->month)
            ->sum('amount'),
        ];

        // Recent appointments
        $recentAppointments = Appointment::with(['customer', 'service', 'staff.user'])
            ->where('business_id', $business->id)
            ->latest()
            ->limit(10)
            ->get();

        // Popular services
        $popularServices = Appointment::select('service_id', DB::raw('count(*) as total'))
            ->with('service')
            ->where('business_id', $business->id)
            ->groupBy('service_id')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        return [
            'business' => $business,
            'analytics' => $analytics,
            'recentAppointments' => $recentAppointments,
            'popularServices' => $popularServices,
        ];
    }

    /**
     * Get staff dashboard data.
     */
    public function getStaffDashboardData($user)
    {
        $staffProfile = $user->staffProfiles()->with('business')->first();

        if (!$staffProfile) {
            return null;
        }

        // Today's appointments
        $todayAppointments = Appointment::with(['customer', 'service'])
            ->where('staff_id', $staffProfile->id)
            ->whereDate('start_time', today())
            ->orderBy('start_time')
            ->get();

        // Upcoming appointments
        $upcomingAppointments = Appointment::with(['customer', 'service'])
            ->where('staff_id', $staffProfile->id)
            ->where('start_time', '>', now())
            ->orderBy('start_time')
            ->limit(10)
            ->get();

        // Performance metrics
        $metrics = [
            'appointments_today' => $todayAppointments->count(),
            'total_appointments' => Appointment::where('staff_id', $staffProfile->id)->count(),
            'revenue_this_month' => Payment::whereHas('appointment', function ($query) use ($staffProfile) {
                $query->where('staff_id', $staffProfile->id);
            })
            ->where('status', 'succeeded')
            ->whereMonth('created_at', now()->month)
            ->sum('amount'),
        ];

        return [
            'staffProfile' => $staffProfile,
            'todayAppointments' => $todayAppointments,
            'upcomingAppointments' => $upcomingAppointments,
            'metrics' => $metrics,
        ];
    }

    /**
     * Get customer dashboard data.
     */
    public function getCustomerDashboardData($user)
    {
        // Customer appointments
        $appointments = Appointment::with(['business', 'service', 'staff.user', 'payments'])
            ->where('customer_id', $user->id)
            ->latest()
            ->paginate(10);

        // Customer profiles across businesses
        $customerProfiles = CustomerProfile::with('business')
            ->where('user_id', $user->id)
            ->get();

        // Loyalty points summary
        $loyaltyPointsTotal = $customerProfiles->sum('loyalty_points');

        return [
            'appointments' => $appointments,
            'customerProfiles' => $customerProfiles,
            'loyaltyPointsTotal' => $loyaltyPointsTotal,
        ];
    }
}