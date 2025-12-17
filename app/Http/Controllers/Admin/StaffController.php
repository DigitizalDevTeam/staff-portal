<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class StaffController extends Controller
{
    // Staff List
    public function index(Request $request)
    {
        // Only show staff role users (not admin)
        // Note: This page is for managing staff members only
        $query = User::where('role', 'staff');

        // Status filter
        if ($request->status) {
            $query->where('status', $request->status);
        }

        // Search filter (name/email/staff_id)
        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
                // Only search by staff_id if column exists
                if (Schema::hasColumn('users', 'staff_id')) {
                    $q->orWhere('staff_id', 'like', '%' . $request->search . '%');
                }
            });
        }

        // Date range filter (created_at)
        if ($request->from) {
            $query->whereDate('created_at', '>=', $request->from);
        }

        if ($request->to) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        $staff = $query->orderBy('id', 'DESC')->paginate(5)->withQueryString();
        $staff->setPath(url()->current());
        return view('admin.staff.index', compact('staff'));
    }

    public function create()
    {
    return view('admin.staff.form', ['member' => null]);
    }
    public function store(Request $request)
    {
    // Check if staff_id column exists before validating uniqueness
    $staffIdRules = 'nullable';
    if (\Illuminate\Support\Facades\Schema::hasColumn('users', 'staff_id')) {
        $staffIdRules .= '|unique:users,staff_id';
    }
    
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users',
        'role' => 'required|in:staff,admin',
        'password' => 'required|confirmed|min:6',
        'staff_id' => $staffIdRules,
    ], [
        'password.required' => 'Password is required when creating a new staff member.',
        'password.confirmed' => 'Password confirmation does not match.',
        'password.min' => 'Password must be at least 6 characters.',
        'staff_id.unique' => 'This Staff ID is already in use.',
    ]);

    // Build user data array, only including fields that exist in the database
    // Ensure role is always 'staff' or 'admin' (default to 'staff')
    $role = $request->role ?? 'staff';
    if (!in_array($role, ['staff', 'admin'])) {
        $role = 'staff';
    }
    
    // Ensure status is set (default to 'Active')
    $status = $request->status ?? 'Active';
    
    $userData = [
        'name' => $request->name,
        'email' => $request->email,
        'role' => $role,
        'status' => $status,
        'password' => Hash::make($request->password),
        'email_verified_at' => now(),
    ];
    
    // Only add optional fields if the columns exist in the database
    $optionalFields = [
        'date_of_birth' => $request->date_of_birth,
        'phone' => $request->phone,
        'address' => $request->address,
        'emergency_contact_name' => $request->emergency_contact_name,
        'emergency_contact_phone' => $request->emergency_contact_phone,
        'start_date' => $request->start_date,
        'job_role' => $request->job_role,
        'staff_id' => $request->staff_id,
        'pay_rate' => $request->pay_rate,
        'work_type' => $request->work_type,
        'current_assignment' => $request->current_assignment,
        'internal_notes' => $request->internal_notes,
    ];
    
    foreach ($optionalFields as $field => $value) {
        if (Schema::hasColumn('users', $field) && $value !== null) {
            $userData[$field] = $value;
        }
    }
    
    $user = User::create($userData);

    // Ensure role is set correctly (fallback to 'staff' if somehow null)
    if (empty($user->role)) {
        $user->update(['role' => 'staff']);
        $user->refresh();
    }

    // If role is 'admin', redirect with a note that admin users won't appear in staff list
    if ($user->role === 'admin') {
        return redirect()->route('admin.staff.index')
                        ->with('success', 'Admin user created successfully! Note: Admin users do not appear in the staff members list.');
    }

    // Redirect to staff list without query parameters so new staff shows up
    // Explicitly clear any query parameters
    return redirect()->route('admin.staff.index', [])
                    ->with('success', 'Staff member created successfully! They can now login with their email and password.');
}
    public function edit($id)
    {
    $member = User::findOrFail($id);
    return view('admin.staff.form', compact('member'));
    }
    public function update(Request $request, $id)
{
    $member = User::findOrFail($id);

    // Check if staff_id column exists before validating uniqueness
    $staffIdRules = 'nullable';
    if (Schema::hasColumn('users', 'staff_id')) {
        $staffIdRules .= '|unique:users,staff_id,' . $id;
    }
    
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users,email,' . $id,
        'role' => 'required|in:staff,admin',
        'staff_id' => $staffIdRules,
    ], [
        'staff_id.unique' => 'This Staff ID is already in use.',
    ]);

    // Build update data array, only including fields that exist in the database
    $data = [
        'name' => $request->name,
        'email' => $request->email,
        'role' => $request->role,
        'status' => $request->status,
    ];
    
    // Only add optional fields if the columns exist in the database
    $optionalFields = [
        'date_of_birth' => $request->date_of_birth,
        'phone' => $request->phone,
        'address' => $request->address,
        'emergency_contact_name' => $request->emergency_contact_name,
        'emergency_contact_phone' => $request->emergency_contact_phone,
        'start_date' => $request->start_date,
        'job_role' => $request->job_role,
        'staff_id' => $request->staff_id,
        'pay_rate' => $request->pay_rate,
        'work_type' => $request->work_type,
        'current_assignment' => $request->current_assignment,
        'internal_notes' => $request->internal_notes,
    ];
    
    foreach ($optionalFields as $field => $value) {
        if (Schema::hasColumn('users', $field)) {
            $data[$field] = $value;
        }
    }

    // If password is entered, validate and update
    if ($request->password) {
        $request->validate([
            'password' => 'required|min:6|confirmed'
        ], [
            'password.required' => 'Password is required when resetting.',
            'password.confirmed' => 'Password confirmation does not match.',
            'password.min' => 'Password must be at least 6 characters.',
        ]);
        $data['password'] = Hash::make($request->password);
    }

    $member->update($data);

    return redirect()->route('admin.staff.index')->with('success', 'Staff member updated successfully!');
}
public function destroy($id)
{
    $member = User::findOrFail($id);

    // prevent deleting super admin if needed
    // if ($member->role == 'admin') { return back()->with('error', 'Cannot delete admin'); }

    $member->delete();

    return redirect()->route('admin.staff.index')
        ->with('success', 'Staff member deleted successfully!');
}

}
