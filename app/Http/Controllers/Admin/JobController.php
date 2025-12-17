<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Schema;

class JobController extends Controller
{
    public function index(Request $request)
    {
        $query = Job::with('applications');

        // Location filter
        if ($request->location) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        // Type filter
        if ($request->type) {
            $query->where('type', $request->type);
        }

        // Date range filter (created_at)
        if ($request->from) {
            $query->whereDate('created_at', '>=', $request->from);
        }

        if ($request->to) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        // Search filter (title)
        if ($request->search) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $jobs = $query->orderBy('id', 'DESC')->paginate(5)->withQueryString();
        
        // Get unique locations and types for filter dropdowns
        $locations = Job::distinct()->whereNotNull('location')->pluck('location')->sort()->values();
        $types = Job::distinct()->whereNotNull('type')->pluck('type')->sort()->values();

        return view('admin.jobs.index', compact('jobs', 'locations', 'types'));
    }

    public function showjobs()
    {
        $jobs = Job::latest()->get();
        return view('candidates', compact('jobs'));
    }

    public function welcomejobs()
    {
        $jobs = Job::latest()->get();
        return view('welcome', compact('jobs'));
    }

    public function job_Id($id)
    {
        $job = Job::findOrFail($id);
        return view('view_job', compact('job'));
    }

    public function applyForm($id)
    {
        $job = Job::findOrFail($id);
        return view('apply_job', compact('job'));
    }

    public function create()
    {
        return view('admin.jobs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required'
        ]);

        Job::create($request->all());

        return redirect()->route('admin.jobs.index')->with('success', 'Job created successfully!');
    }

    public function edit($id)
    {
        $job = Job::findOrFail($id);
        return view('admin.jobs.edit', compact('job'));
    }

    public function update(Request $request, $id)
    {
        $job = Job::findOrFail($id);
        $job->update($request->all());

        return redirect()->route('admin.jobs.index')->with('success', 'Job updated successfully!');
    }

    public function destroy($id)
    {
        $job = Job::findOrFail($id);
        // Delete associated applications
        $job->applications()->delete();
        $job->delete();
        return redirect()->route('admin.jobs.index')->with('success', 'Job deleted successfully!');
    }

    // ===== JOB APPLICATIONS =====

    // All applications (across all jobs)
    public function all_application(Request $request)
    {
        $query = JobApplication::with('job');

        // Status filter
        if ($request->status) {
            $query->where('status', $request->status);
        }

        // Get per_page from request, default to 5
        $perPage = $request->get('per_page', 5);
        // Validate per_page to only allow specific values
        if (!in_array($perPage, [5, 10, 25, 50])) {
            $perPage = 5;
        }

        $applications = $query->latest()->paginate($perPage)->withQueryString();
        return view('admin.jobs.job_applications', compact('applications'));
    }

    // Applications for a specific job
    public function jobApplications(Request $request, $jobId)
    {
        $job = Job::findOrFail($jobId);
        $query = JobApplication::where('job_id', $jobId);

        // Status filter
        if ($request->status) {
            $query->where('status', $request->status);
        }

        // Get per_page from request, default to 5
        $perPage = $request->get('per_page', 5);
        // Validate per_page to only allow specific values
        if (!in_array($perPage, [5, 10, 25, 50])) {
            $perPage = 5;
        }

        $applications = $query->latest()->paginate($perPage)->withQueryString();
        return view('admin.jobs.job_applications', compact('applications', 'job'));
    }

    // View single application
    public function showApplication($id)
    {
        $application = JobApplication::with('job')->findOrFail($id);
        return view('admin.jobs.show_application', compact('application'));
    }

    // Update application status
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:new,in_review,shortlisted,rejected,hired'
        ]);

        $application = JobApplication::findOrFail($id);
        
        // Check if status column exists before updating
        if (!Schema::hasColumn('applications', 'status')) {
            return redirect()->back()->with('error', 'Status column not found. Please run the migration: php artisan migrate');
        }
        
        $application->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Application status updated successfully!');
    }

    public function exportPDF(Request $request)
    {
        try {
            // Check if DomPDF is installed
            if (!class_exists('Barryvdh\DomPDF\Facade\Pdf')) {
                return redirect()->back()->with('error', 'PDF export is not available. The DomPDF package is not installed on the server. Please run: composer install (or composer require barryvdh/laravel-dompdf) on your live server.');
            }

            $jobId = $request->query('job_id');

            $query = JobApplication::with('job');
            if ($jobId) {
                $query->where('job_id', $jobId);
            }
            $applications = $query->latest()->get();
            
            if ($applications->isEmpty()) {
                return redirect()->back()->with('error', 'No applications found to export.');
            }
            
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.jobs.export_pdf', [
                'applications' => $applications,
                'job' => $jobId ? Job::find($jobId) : null
            ]);

            $filename = 'job_applications_' . date('Y-m-d') . '.pdf';
            
            return $pdf->download($filename);
            
        } catch (\Exception $e) {
            \Log::error('PDF Export Error: ' . $e->getMessage());
            \Log::error('PDF Export Stack Trace: ' . $e->getTraceAsString());
            return redirect()->back()->with('error', 'Failed to generate PDF. Error: ' . $e->getMessage());
        }
    }

    // Export applications to CSV
    public function exportApplications(Request $request)
    {
        $jobId = $request->query('job_id');
        
        $query = JobApplication::with('job');
        if ($jobId) {
            $query->where('job_id', $jobId);
        }
        $applications = $query->latest()->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="job_applications_' . date('Y-m-d') . '.csv"',
        ];

        $callback = function() use ($applications) {
            $file = fopen('php://output', 'w');
            
            // Header row
            fputcsv($file, [
                'ID', 
                'Job Title', 
                'Name', 
                'Email', 
                'Phone', 
                'Work Rights', 
                'Visa Details', 
                'Cover Message', 
                'GDPR Consent', 
                'Applied At'
            ]);
            
            // Data rows
            foreach ($applications as $app) {
                fputcsv($file, [
                    $app->id,
                    $app->job ? $app->job->title : 'N/A',
                    $app->name,
                    $app->email,
                    $app->phone ?? '-',
                    $app->has_work_rights ? 'Yes' : 'No',
                    $app->work_rights_details ?? '-',
                    $app->cover_message ?? '-',
                    $app->gdpr_consent ? 'Yes (' . ($app->gdpr_consent_at ? $app->gdpr_consent_at->format('Y-m-d H:i') : 'N/A') . ')' : 'No',
                    $app->created_at->format('Y-m-d H:i:s'),
                ]);
            }
            
            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    // Apply for a job (public)
    public function applySubmit(Request $request, $id)
    {
        // Check if this email/user has already applied for this job
        $query = JobApplication::where('job_id', $id);
        
        // If user is logged in, check by user_id first, otherwise check by email
        if (auth()->check()) {
            $query->where(function($q) use ($request) {
                $q->where('user_id', auth()->id())
                  ->orWhere('email', $request->email);
            });
        } else {
            $query->where('email', $request->email);
        }
        
        $existingApplication = $query->first();

        if ($existingApplication) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'You have already applied for this job. Each candidate can only apply once per job.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:50',
            'resume' => 'required|mimes:pdf,doc,docx|max:2048',
            'has_work_rights' => 'required|boolean',
            'work_rights_details' => 'nullable|string|max:500',
            'cover_message' => 'nullable|string|max:2000',
            'gdpr_consent' => 'required|accepted',
        ], [
            'resume.required' => 'Please upload your CV/Resume. This field is required.',
            'resume.mimes' => 'CV/Resume must be a PDF, DOC, or DOCX file.',
            'resume.max' => 'CV/Resume file size must not exceed 2MB.',
            'gdpr_consent.required' => 'You must consent to our privacy policy to submit your application.',
            'gdpr_consent.accepted' => 'You must consent to our privacy policy to submit your application.',
        ]);

        $resumeName = time() . '-' . uniqid() . '.' . $request->resume->extension();
        $request->resume->move(public_path('resumes'), $resumeName);

        // Link to user if logged in, or try to find user by email
        $userId = null;
        if (auth()->check()) {
            $userId = auth()->id();
        } else {
            // Try to find user by email
            $user = \App\Models\User::where('email', $request->email)->first();
            if ($user) {
                $userId = $user->id;
            }
        }

        JobApplication::create([
            'user_id' => $userId,
            'job_id' => $id,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'resume' => $resumeName,
            'has_work_rights' => $request->has_work_rights,
            'work_rights_details' => $request->work_rights_details,
            'cover_message' => $request->cover_message,
            'gdpr_consent' => true,
            'gdpr_consent_at' => now(),
            'status' => 'new',
        ]);

        return redirect()->back()->with('success', 'Your application has been submitted successfully!');
    }

    // Show user's applied jobs
    public function myApplications(Request $request)
    {
        $user = auth()->user();
        
        if (!$user) {
            return redirect()->route('login')->with('error', 'Please login to view your applications.');
        }

        $query = JobApplication::with('job')
            ->where(function($q) use ($user) {
                // Show applications linked to user account
                $q->where('user_id', $user->id)
                  // Also show applications with same email (for guest applications that match user email)
                  ->orWhere('email', $user->email);
            })
            ->orderBy('created_at', 'DESC');

        $applications = $query->paginate(10)->withQueryString();

        return view('staff.my_applications', compact('applications'));
    }
}
