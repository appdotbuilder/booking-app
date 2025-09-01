<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    /**
     * The dashboard service instance.
     */
    protected $dashboardService;

    /**
     * Create a new controller instance.
     */
    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    /**
     * Display the dashboard based on user role.
     */
    public function index()
    {
        $user = auth()->user();

        switch ($user->role) {
            case 'admin':
                $data = $this->dashboardService->getAdminDashboardData($user);
                if (!$data) {
                    return Inertia::render('dashboard/admin/setup');
                }
                return Inertia::render('dashboard/admin/index', $data);

            case 'staff':
                $data = $this->dashboardService->getStaffDashboardData($user);
                if (!$data) {
                    return Inertia::render('dashboard/staff/setup');
                }
                return Inertia::render('dashboard/staff/index', $data);

            case 'customer':
            default:
                $data = $this->dashboardService->getCustomerDashboardData($user);
                return Inertia::render('dashboard/customer/index', $data);
        }
    }
}