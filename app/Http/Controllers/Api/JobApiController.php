<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Job;
use App\Models\JobApplication;


class JobApiController extends Controller
{
   // GET all jobs
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => Job::latest()->get()
        ]);
    }

    // GET single job
    public function show($id)
    {
        $job = Job::find($id);

        if (!$job) {
            return response()->json(['success' => false, 'message' => 'Job not found'], 404);
        }

        return response()->json(['success' => true, 'data' => $job]);
    }

    // CREATE job
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required'
        ]);

        $job = Job::create($request->all());

       return response()->json(['success' => true, 'data' => $job], 201);

    }

    // UPDATE job
    public function update(Request $request, $id)
    {
        $job = Job::find($id);

        if (!$job) {
            return response()->json(['success' => false, 'message' => 'Job not found'], 404);
        }

        $job->update($request->all());

        return response()->json(['success' => true, 'data' => $job]);
    }

    // DELETE job
    public function destroy($id)
    {
        $job = Job::find($id);

        if (!$job) {
            return response()->json(['success' => false, 'message' => 'Job not found'], 404);
        }

        $job->delete();

        return response()->json(['success' => true, 'message' => 'Job deleted successfully']);
    }

    // APPLY TO A JOB
    public function apply(Request $request, $id)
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
            return response()->json([
                'success' => false,
                'message' => 'You have already applied for this job. Each candidate can only apply once per job.'
            ], 422);
        }

        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'resume' => 'required|mimes:pdf,doc,docx|max:2048',
            'message' => 'nullable'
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

        $application = JobApplication::create([
            'user_id' => $userId,
            'job_id' => $id,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'message' => $request->message,
            'resume' => $resumeName,
            'status' => 'new',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Application submitted successfully',
            'data' => $application
        ], 201);
    }
}
