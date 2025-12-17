@extends('layouts.app')

@section('page-heading', $member ? 'Edit Staff Member' : 'Add Staff Member')

@section('content')

<div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden mx-auto">
    <div class="px-6 py-6 border-b border-gray-200 flex justify-between items-center">
        <div>
            <h1 class="text-xl font-bold text-gray-900">{{ $member ? 'Edit Staff Member' : 'Add Staff Member' }}</h1>
        </div>
        <a href="{{ route('admin.staff.index') }}" class="text-gray-600 hover:underline">Back</a>
    </div>

    <div class="px-6 py-6">
        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                <ul class="list-disc ml-4 text-sm">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ $member ? route('admin.staff.update', $member->id) : route('admin.staff.store') }}" method="POST">
            @csrf
            @if($member)
                @method('PUT')
            @endif

            <!-- Personal Details Section -->
            <div class="mb-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b">Personal Details</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Full Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $member->name ?? '') }}" class="w-full border border-gray-300 p-2 rounded" required>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Email <span class="text-red-500">*</span></label>
                        <input type="email" name="email" value="{{ old('email', $member->email ?? '') }}" class="w-full border border-gray-300 p-2 rounded" required>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Date of Birth</label>
                        <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $member->date_of_birth ?? '') }}" class="w-full border border-gray-300 p-2 rounded">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Phone</label>
                        <input type="tel" name="phone" value="{{ old('phone', $member->phone ?? '') }}" class="w-full border border-gray-300 p-2 rounded">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Address</label>
                        <textarea name="address" rows="2" class="w-full border border-gray-300 p-2 rounded">{{ old('address', $member->address ?? '') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Emergency Contact Name</label>
                        <input type="text" name="emergency_contact_name" value="{{ old('emergency_contact_name', $member->emergency_contact_name ?? '') }}" class="w-full border border-gray-300 p-2 rounded">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Emergency Contact Phone</label>
                        <input type="tel" name="emergency_contact_phone" value="{{ old('emergency_contact_phone', $member->emergency_contact_phone ?? '') }}" class="w-full border border-gray-300 p-2 rounded">
                    </div>
                </div>
            </div>

            <!-- Employment Details Section -->
            <div class="mb-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b">Employment Details</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Role <span class="text-red-500">*</span></label>
                        <select name="role" class="w-full border border-gray-300 p-2 rounded" required>
                            <option value="staff" {{ old('role', $member->role ?? 'staff') == 'staff' ? 'selected' : '' }}>Staff</option>
                            <option value="admin" {{ old('role', $member->role ?? '') == 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Staff ID</label>
                        <input type="text" name="staff_id" value="{{ old('staff_id', $member->staff_id ?? '') }}" class="w-full border border-gray-300 p-2 rounded" placeholder="e.g., STF001">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Job Role / Position</label>
                        <input type="text" name="job_role" value="{{ old('job_role', $member->job_role ?? '') }}" class="w-full border border-gray-300 p-2 rounded" placeholder="e.g., Senior Developer, HR Manager">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Start Date</label>
                        <input type="date" name="start_date" value="{{ old('start_date', $member->start_date ?? '') }}" class="w-full border border-gray-300 p-2 rounded">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Work Type</label>
                        <select name="work_type" class="w-full border border-gray-300 p-2 rounded">
                            <option value="">Select Work Type</option>
                            <option value="full-time" {{ old('work_type', $member->work_type ?? '') == 'full-time' ? 'selected' : '' }}>Full-Time</option>
                            <option value="part-time" {{ old('work_type', $member->work_type ?? '') == 'part-time' ? 'selected' : '' }}>Part-Time</option>
                            <option value="contract" {{ old('work_type', $member->work_type ?? '') == 'contract' ? 'selected' : '' }}>Contract</option>
                            <option value="casual" {{ old('work_type', $member->work_type ?? '') == 'casual' ? 'selected' : '' }}>Casual</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Pay Rate</label>
                        <input type="number" name="pay_rate" step="0.01" value="{{ old('pay_rate', $member->pay_rate ?? '') }}" class="w-full border border-gray-300 p-2 rounded" placeholder="0.00">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Current Assignment</label>
                        <input type="text" name="current_assignment" value="{{ old('current_assignment', $member->current_assignment ?? '') }}" class="w-full border border-gray-300 p-2 rounded" placeholder="Current project or assignment">
                    </div>
                </div>
            </div>

            <!-- Account Settings Section -->
            <div class="mb-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b">Account Settings</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Status <span class="text-red-500">*</span></label>
                        <select name="status" class="w-full border border-gray-300 p-2 rounded" required>
                            <option value="Active" {{ old('status', $member->status ?? 'Active') == 'Active' ? 'selected' : '' }}>Active</option>
                            <option value="Inactive" {{ old('status', $member->status ?? '') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Password
                            @if($member)
                                <span class="text-gray-500 text-sm">(Leave blank to keep old password)</span>
                            @else
                                <span class="text-red-500 text-sm">*</span>
                                <span class="text-gray-500 text-sm">(Required - Staff will use this to login)</span>
                            @endif
                        </label>
                        <input type="password" name="password" class="w-full border border-gray-300 p-2 rounded" {{ !$member ? 'required' : '' }}>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Confirm Password
                            @if(!$member)
                                <span class="text-red-500 text-sm">*</span>
                            @else
                                <span class="text-gray-500 text-sm">(Required if changing password)</span>
                            @endif
                        </label>
                        <input type="password" name="password_confirmation" class="w-full border border-gray-300 p-2 rounded" {{ !$member ? 'required' : '' }}>
                    </div>
                </div>
            </div>

            <!-- Internal Notes Section (Admin Only) -->
            <div class="mb-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b">Internal Notes (Admin Only)</h2>
                <p class="text-sm text-gray-500 mb-2">These notes are only visible to administrators and will not be shown to staff members.</p>
                <textarea name="internal_notes" rows="4" class="w-full border border-gray-300 p-2 rounded" placeholder="Add any internal notes about this staff member...">{{ old('internal_notes', $member->internal_notes ?? '') }}</textarea>
            </div>

            <div class="flex items-center gap-3 pt-4 border-t">
                <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">{{ $member ? 'Update Staff Member' : 'Create Staff Member' }}</button>
                <a href="{{ route('admin.staff.index') }}" class="text-gray-600 hover:underline">Cancel</a>
            </div>

        </form>

    </div>
</div>

@endsection
