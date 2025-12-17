<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NotificationsController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Controller;
use App\Http\Controllers\UserProfileController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|0
*/

Route::get('/', function (\Illuminate\Http\Request $request) {
    $query = \App\Models\Job::orderBy('created_at', 'desc');
    
    // Keyword filter (search in title and description)
    if ($request->keyword) {
        $query->where(function($q) use ($request) {
            $q->where('title', 'like', '%' . $request->keyword . '%')
              ->orWhere('description', 'like', '%' . $request->keyword . '%');
        });
    }
    
    // Location filter
    if ($request->location) {
        $query->where('location', 'like', '%' . $request->location . '%');
    }
    
    $jobs = $query->get();
    
    // Get unique locations and types from ALL jobs (not just filtered) for the form dropdowns
    $locations = \App\Models\Job::whereNotNull('location')
        ->where('location', '!=', '')
        ->distinct()
        ->pluck('location')
        ->sort()
        ->values();
    
    $types = \App\Models\Job::whereNotNull('type')
        ->where('type', '!=', '')
        ->distinct()
        ->pluck('type')
        ->sort()
        ->values();
    
    return view('candidates', compact('jobs', 'locations', 'types'));
})->name('candidates'); // Named 'candidates' for route() calls in views

// Public pages

Route::get('/clients', function () {
    return view('clients');
})->name('clients');

Route::get('/timesheets', function () {
    return view('timesheets');
})->name('timesheets');

Route::get('/privacy-policy', function () {
    return view('privacy-policy');
})->name('privacy-policy');

Route::get('/terms', function () {
    return view('terms');
})->name('terms');

Route::get('/blog', function (\Illuminate\Http\Request $request) {
    $query = \App\Models\Blog::with('category')
        ->where('status', 'active')
        ->orderBy('created_at', 'desc');

    // Category filter
    if ($request->category) {
        $query->where('category_id', $request->category);
    }

    // Tag filter
    if ($request->tag) {
        $query->where('tags', 'like', '%' . $request->tag . '%');
    }

    // Search filter
    if ($request->search) {
        $query->where(function($q) use ($request) {
            $q->where('title', 'like', '%' . $request->search . '%')
              ->orWhere('content', 'like', '%' . $request->search . '%')
              ->orWhere('short_description', 'like', '%' . $request->search . '%');
        });
    }

    $posts = $query->paginate(9)->withQueryString();
    $categories = \App\Models\BlogCategory::all();
    
    // Get all unique tags from active blogs
    $allTags = \App\Models\Blog::where('status', 'active')
        ->whereNotNull('tags')
        ->where('tags', '!=', '')
        ->pluck('tags')
        ->flatMap(function($tags) {
            return explode(',', $tags);
        })
        ->map(function($tag) {
            return trim($tag);
        })
        ->filter()
        ->unique()
        ->sort()
        ->values();
    
    return view('blog_list', compact('posts', 'categories', 'allTags'));
})->name('blog');

Route::get('/blog/{slug}', function ($slug) {
    // Try to find by slug first, or by ID if numeric
    $post = \App\Models\Blog::with('category')
        ->where('status', 'active')
        ->where(function($q) use ($slug) {
            $q->where('slug', $slug);
            // If slug looks like an ID (numeric), also try to find by ID
            if (is_numeric($slug)) {
                $q->orWhere('id', $slug);
            }
        })
        ->first();
    
    // If not found by slug, try to find by matching slug generated from title
    if (!$post) {
        $allPosts = \App\Models\Blog::with('category')
            ->where('status', 'active')
            ->get();
            
        $post = $allPosts->first(function($blog) use ($slug) {
            $blogSlug = $blog->slug ?: \Illuminate\Support\Str::slug($blog->title);
            return $blogSlug === $slug;
        });
    }
    
    if (!$post) {
        abort(404, 'Blog post not found');
    }
    
    // If post was found but slug is empty or doesn't match, update it
    if (empty($post->slug) || ($post->slug !== $slug && !is_numeric($slug))) {
        $post->slug = $slug;
        $post->save();
    }
    
    // Increment views - handle VARCHAR column properly
    $currentViews = intval($post->views ?? 0);
    $newViews = $currentViews + 1;
    \App\Models\Blog::where('id', $post->id)->update(['views' => (string)$newViews]);
    
    // Get fresh data from database to ensure updated view count
    $blog = \App\Models\Blog::with('category')
        ->where('id', $post->id)
        ->first();
    
    // Get related posts (same category, active status)
    $relatedPosts = \App\Models\Blog::where('status', 'active')
        ->where('id', '!=', $blog->id)
        ->where(function($q) use ($blog) {
            if ($blog->category_id) {
                $q->where('category_id', $blog->category_id);
            }
        })
        ->orderBy('created_at', 'desc')
        ->limit(3)
        ->get();
    return view('view_blog', compact('blog', 'relatedPosts'));
})->name('blog.show');

// Jobs routes
Route::get('/jobs', function () {
    $jobs = \App\Models\Job::orderBy('created_at', 'desc')->get();
    return view('all_jobs', compact('jobs'));
})->name('all_jobs');

Route::get('/job/{id}', function ($id) {
    $job = \App\Models\Job::findOrFail($id);
    return view('view_job', compact('job'));
})->name('view_job');

Route::get('/job/{id}/apply', function ($id) {
    $job = \App\Models\Job::findOrFail($id);
    return view('apply_job', compact('job'));
})->name('apply_job');

// Admin dashboard (named for role-based redirects)
Route::get('/admin/dashboard', AdminDashboardController::class)
    ->middleware(['auth', 'verified', 'role:admin'])
    ->name('admin.dashboard');

// Staff dashboard (named for role-based redirects)
Route::get('/staff/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified', 'role:staff'])
    ->name('staff.dashboard');
// Contact form routes
Route::get('/contact', function () {
    $setting = \App\Models\Setting::first() ?? new \App\Models\Setting();
    return view('contact_form', compact('setting'));
})->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::middleware(['auth', 'verified', 'role:admin'])->group(function () {
    Route::get('/admin/contact-enquiries', [ContactController::class, 'index'])->name('admin.contact_enquiries');
    Route::get('/admin/contact-enquiries/{id}', [ContactController::class, 'show'])->name('admin.contact_enquiries.show');
    Route::post('/admin/contact-enquiries/{id}/update-status', [ContactController::class, 'updateStatus'])->name('admin.contact_enquiries.update_status');
    Route::delete('/admin/contacts/delete/{id}', [ContactController::class, 'destroy'])->name('admin.contact_enquiries.destroy');
    
    // Serve resume files securely
    Route::get('/admin/resumes/{filename}', function ($filename) {
        // Security: Prevent path traversal attacks
        $filename = basename($filename);
        
        // Security: Only allow PDF, DOC, DOCX files
        $allowedExtensions = ['pdf', 'doc', 'docx'];
        $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (!in_array($extension, $allowedExtensions)) {
            abort(403, 'Invalid file type');
        }
        
        $filePath = public_path('resumes/' . $filename);
        
        if (!file_exists($filePath)) {
            abort(404, 'Resume file not found');
        }
        
        return response()->file($filePath, [
            'Content-Type' => mime_content_type($filePath),
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
        ]);
    })->name('admin.resumes.view');
});



Route::middleware('auth')->group(function () {
    // Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    // Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    // Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/my-profile', [UserProfileController::class, 'edit'])->name('my.profile');
    Route::post('/my-profile', [UserProfileController::class, 'update'])->name('my.profile.update');
    Route::post('/my-profile/password', [UserProfileController::class, 'updatePassword'])->name('my.profile.password');

    // Notification routes
    Route::prefix('/api/notifications')->group(function () {
        Route::get('/unread-count', [NotificationsController::class, 'unreadCount'])->name('notifications.unread-count');
        Route::get('/recent', [NotificationsController::class, 'recent'])->name('notifications.recent');
        Route::post('/{id}/mark-read', [NotificationsController::class, 'markRead'])->name('notifications.mark-read');
        Route::post('/mark-all-read', [NotificationsController::class, 'markAllRead'])->name('notifications.mark-all-read');
    });
    
    // View all notifications page
    Route::get('/notifications', [NotificationsController::class, 'index'])->name('notifications.index');
});
Route::get('/redirect-by-role', function () {
    if (auth()->user()->role === 'admin') {
        return redirect('/admin/dashboard');
    }

    return redirect('/staff/dashboard');
})->middleware(['auth']);

require __DIR__.'/auth.php';


