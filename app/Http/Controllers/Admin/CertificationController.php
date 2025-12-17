<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certification;
use App\Models\User;
use Illuminate\Http\Request;

class CertificationController extends Controller
{
    private function calcStatus($expiry)
    {
        if (!$expiry) return 'valid';

        if ($expiry < today()) return 'expired';

        if (today()->diffInDays($expiry) < 30) return 'expiring';

        return 'valid';
    }

    public function index(Request $request)
    {
        $query = Certification::with('staff');

        // Staff filter
        if ($request->staff_id) {
            $query->where('staff_id', $request->staff_id);
        }

        // Status filter
        if ($request->status) {
            $query->where('status', $request->status);
        }

        // Expiry date filter
        if ($request->expiry_from) {
            $query->whereDate('expiry_date', '>=', $request->expiry_from);
        }

        if ($request->expiry_to) {
            $query->whereDate('expiry_date', '<=', $request->expiry_to);
        }

        // Search filter (certification name/number)
        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('number', 'like', '%' . $request->search . '%');
            });
        }

        $certifications = $query->orderBy('id', 'DESC')->paginate(5)->withQueryString();
        
        $staff = \App\Models\User::where('role', 'staff')->get();
        
        return view('admin.certifications.index', compact('certifications', 'staff'));
    }

    public function create()
    {
        $staff = User::where('role', 'staff')->where('status', 'Active')->get();
        return view('admin.certifications.create', compact('staff'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'staff_id' => 'required',
            'name'     => 'required',
            'number'     => 'required',
            'issue_date'     => 'required',
            'expiry_date' => 'nullable|date',
        ]);

        // If status is manually set, use it; otherwise auto-calculate
        $status = $request->status && $request->status !== '' 
            ? $request->status 
            : $this->calcStatus($request->expiry_date);
        
        $cert = Certification::create([
            'staff_id'   => $request->staff_id,
            'name'       => $request->name,
            'number'     => $request->number,
            'issue_date' => $request->issue_date,
            'expiry_date'=> $request->expiry_date,
            'status'     => $status,
        ]);

        // Create notification if certification is expiring soon
        if ($status === 'expiring' && $request->expiry_date) {
            $this->createExpiringNotification($cert);
        }

        return redirect()->route('admin.certifications.index')
                         ->with('success', 'Certification added successfully.');
    }

    public function edit($id)
    {
        $cert = Certification::findOrFail($id);
        $staff = User::where('role', 'staff')->get();

        return view('admin.certifications.edit', compact('cert', 'staff'));
    }

    public function update(Request $request, $id)
    {
        $cert = Certification::findOrFail($id);

        // If status is manually set, use it; otherwise auto-calculate based on expiry date
        $status = $request->status && $request->status !== '' 
            ? $request->status 
            : $this->calcStatus($request->expiry_date);
        
        $cert->update([
            'staff_id'   => $request->staff_id,
            'name'       => $request->name,
            'number'     => $request->number,
            'issue_date' => $request->issue_date,
            'expiry_date'=> $request->expiry_date,
            'status'     => $status,
        ]);

        // Create notification if certification is expiring soon
        if ($status === 'expiring' && $request->expiry_date) {
            $this->createExpiringNotification($cert);
        }

        return redirect()->route('admin.certifications.index')
                         ->with('success', 'Certification updated successfully.');
    }

    private function createExpiringNotification($cert)
    {
        try {
            $staff = User::find($cert->staff_id);
            $admins = User::where('role', 'admin')->get();
            
            $daysUntilExpiry = today()->diffInDays(\Carbon\Carbon::parse($cert->expiry_date));
            
            foreach ($admins as $admin) {
                // Check if notification already exists to avoid duplicates
                $existing = \App\Models\Notification::where('user_id', $admin->id)
                    ->where('type', 'certification_expiring')
                    ->where('data->certification_id', $cert->id)
                    ->whereNull('read_at')
                    ->first();
                
                if (!$existing) {
                    \App\Models\Notification::create([
                        'user_id' => $admin->id,
                        'type' => 'certification_expiring',
                        'title' => 'Certification Expiring Soon',
                        'message' => ($staff ? $staff->name : 'A staff member') . '\'s certification "' . $cert->name . '" expires in ' . $daysUntilExpiry . ' days.',
                        'data' => [
                            'certification_id' => $cert->id,
                            'staff_id' => $cert->staff_id,
                            'certification_name' => $cert->name,
                            'expiry_date' => $cert->expiry_date,
                            'days_until_expiry' => $daysUntilExpiry,
                        ],
                    ]);
                }
            }
        } catch (\Exception $e) {
            \Log::error('CertificationController: Failed to create expiring notification', [
                'certification_id' => $cert->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    public function destroy($id)
    {
        Certification::findOrFail($id)->delete();

        return back()->with('success', 'Certification deleted.');
    }
     public function staff_index()
    {
        $staffId = auth()->id();
        
        // Get all certifications for the logged-in staff member
        $certs = Certification::where('staff_id', $staffId)
            ->orderByRaw("CASE 
                WHEN status = 'expired' THEN 1 
                WHEN status = 'expiring' THEN 2 
                WHEN status = 'pending' THEN 3 
                WHEN status = 'rejected' THEN 4 
                ELSE 5 
            END")
            ->orderBy('expiry_date', 'ASC')
            ->orderBy('created_at', 'DESC')
            ->get();
            
        return view('staff.certifications', compact('certs'));
    }
 public function upload(Request $request, $id)
{
    // 1. Validate the request, ensuring the file input is named 'document'
    $request->validate([
        'document' => 'required|mimes:pdf,jpg,jpeg,png',
    ]);

    // 2. Find the certification record
    $cert = Certification::findOrFail($id);
    
    // Get the uploaded file instance
    $file = $request->file('document');

    // 3. Generate a unique file name
    // Using time() and the original extension is safer than the full original name
    $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

    // 4. Move the file to the public storage location
    // The file is now at public/pending_certificates/{$fileName}
    $file->move(public_path('pending_certificates'), $fileName);

    // 5. Store the accessible path/filename in the database
    $cert->pending_document = 'pending_certificates/' . $fileName;
    $cert->save();

    // 6. Notify all admin users about the certification upload
    try {
        $admins = \App\Models\User::where('role', 'admin')->get();
        $staff = \App\Models\User::find($cert->staff_id);
        
        foreach ($admins as $admin) {
            \App\Models\Notification::create([
                'user_id' => $admin->id,
                'type' => 'certification_uploaded',
                'title' => 'New Certification Uploaded',
                'message' => ($staff ? $staff->name : 'A staff member') . ' has uploaded a document for certification: ' . $cert->name . '. Please review it.',
                'data' => [
                    'certification_id' => $cert->id,
                    'staff_id' => $cert->staff_id,
                    'certification_name' => $cert->name,
                ],
            ]);
        }
    } catch (\Exception $e) {
        \Log::error('CertificationController: Failed to create admin notifications', [
            'certification_id' => $cert->id,
            'error' => $e->getMessage(),
        ]);
    }

    return back()->with('success', 'Certificate uploaded for review!');
}
     public function approve($id)
    {
        $cert = Certification::findOrFail($id);

        // move pending to final approved document
        $cert->document = $cert->pending_document;
        $cert->pending_document = null;
        $cert->status = 'valid';
        $cert->save();

        return back()->with('success', 'Certificate approved!');
    }

    public function reject($id)
    {
        $cert = Certification::findOrFail($id);

        // remove pending document only
        $cert->pending_document = null;
        $cert->status = 'rejected';
        $cert->save();

        return back()->with('error', 'Certificate rejected!');
    }
}
