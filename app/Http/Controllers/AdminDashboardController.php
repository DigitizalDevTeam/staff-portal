<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Job;
use App\Models\Timesheet;
use App\Models\User;
use App\Models\Certification;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AdminDashboardController extends Controller
{
    /**
     * Display the admin overview dashboard.
     */
    public function __invoke(Request $request)
    {
        $staffQuery = User::query()->where('role', 'staff');
        // Count all staff members except Inactive ones (includes Active, NULL, and any other status)
        $activeStaffCount = $staffQuery->where(function($query) {
            $query->whereNull('status')
                  ->orWhere('status', '!=', 'Inactive');
        })->count();

        $metrics = [
            'staff'      => $activeStaffCount, // Count all staff except Inactive
            'clients'    => Client::where(function($query) {
                $query->where('status', 1)
                      ->orWhere('status', '1')
                      ->orWhere('status', 'Active');
            })->count(), // Count only active clients
            'jobs'       => Job::count(),
            'timesheets' => Timesheet::count(),
            'pending'    => Timesheet::where('status', 'pending')->count(),
        ];

        $recentStaff = (clone $staffQuery)
            ->latest()
            ->select('id', 'name', 'role', 'created_at')
            ->take(5)
            ->get();

        $recentJobs = Job::query()
            ->latest()
            ->select('id', 'title', 'location', 'type', 'created_at')
            ->take(5)
            ->get();

        $pendingTimesheets = Timesheet::query()
            ->with(['staff:id,name', 'client:id,name'])
            ->where('status', 'pending')
            ->orderByDesc('date')
            ->take(5)
            ->get();

        // Get expiring certifications (expiring within 30 days)
        $expiringCertifications = Certification::query()
            ->with('staff:id,name')
            ->whereNotNull('expiry_date')
            ->whereDate('expiry_date', '>=', today())
            ->whereDate('expiry_date', '<=', today()->addDays(30))
            ->orderBy('expiry_date', 'asc')
            ->take(5)
            ->get()
            ->map(function($cert) {
                $daysUntilExpiry = today()->diffInDays(Carbon::parse($cert->expiry_date));
                return [
                    'id' => $cert->id,
                    'name' => $cert->name,
                    'staff_name' => $cert->staff?->name ?? 'Unknown Staff',
                    'expiry_date' => $cert->expiry_date,
                    'days_until_expiry' => $daysUntilExpiry,
                ];
            });

        $expiringCount = Certification::query()
            ->whereNotNull('expiry_date')
            ->whereDate('expiry_date', '>=', today())
            ->whereDate('expiry_date', '<=', today()->addDays(30))
            ->count();

        return view('admin.dashboard', [
            'metrics'    => $metrics,
            'staff'      => $recentStaff,
            'jobs'       => $recentJobs,
            'timesheets' => $pendingTimesheets,
            'expiringCertifications' => $expiringCertifications,
            'expiringCount' => $expiringCount,
        ]);
    }
}

