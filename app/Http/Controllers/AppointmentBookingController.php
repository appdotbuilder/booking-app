<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAppointmentRequest;
use App\Models\Appointment;
use App\Models\Business;
use App\Models\Service;
use App\Models\Staff;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AppointmentBookingController extends Controller
{
    /**
     * Display the main appointment booking interface.
     */
    public function index()
    {
        // Get active businesses with their services and staff
        $businesses = Business::with([
            'services' => function ($query) {
                $query->where('is_active', true);
            },
            'staff.user',
            'staff.services' => function ($query) {
                $query->where('is_active', true);
            }
        ])
        ->where('is_active', true)
        ->get();

        // Get recent appointments if user is logged in
        $recentAppointments = [];
        if (auth()->check()) {
            $recentAppointments = Appointment::with(['business', 'service', 'staff.user'])
                ->where('customer_id', auth()->id())
                ->where('status', '!=', 'cancelled')
                ->latest()
                ->limit(5)
                ->get();
        }

        return Inertia::render('appointment-booking', [
            'businesses' => $businesses,
            'recentAppointments' => $recentAppointments,
        ]);
    }

    /**
     * Show booking form for a specific service.
     */
    public function show(Business $business, Service $service)
    {
        $business->load([
            'staff.user',
            'staff' => function ($query) use ($service) {
                $query->whereHas('services', function ($q) use ($service) {
                    $q->where('service_id', $service->id);
                })->where('is_active', true);
            }
        ]);

        return Inertia::render('booking/service', [
            'business' => $business,
            'service' => $service,
            'availableStaff' => $business->staff,
        ]);
    }

    /**
     * Store a new appointment.
     */
    public function store(StoreAppointmentRequest $request)
    {
        $validated = $request->validated();

        // Get service details for pricing and duration
        $service = Service::findOrFail($validated['service_id']);
        $staff = Staff::findOrFail($validated['staff_id']);

        // Calculate end time based on service duration
        $startTime = new \DateTime($validated['start_time']);
        $endTime = clone $startTime;
        $endTime->add(new \DateInterval('PT' . $service->duration . 'M'));

        // Create the appointment
        $appointment = Appointment::create([
            'business_id' => $validated['business_id'],
            'customer_id' => auth()->id(),
            'staff_id' => $validated['staff_id'],
            'service_id' => $validated['service_id'],
            'start_time' => $startTime,
            'end_time' => $endTime,
            'status' => 'pending',
            'price' => $service->price,
            'payment_status' => 'pending',
            'notes' => $validated['notes'],
            'is_virtual' => $service->is_virtual,
        ]);

        return redirect()->back()->with('success', 'Appointment booked successfully! You will receive a confirmation email shortly.');
    }
}