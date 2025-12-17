@extends('layouts.app')

@section('title', 'My Profile')

@section('page-heading', 'My Profile')

@section('content')

@if(session('success'))
    <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
        {{ session('success') }}
    </div>
@endif

<!-- Personal Profile Information (View Only) -->
<div class="bg-white shadow rounded-lg p-6 mb-6">
    <h2 class="text-lg font-semibold mb-4 pb-2 border-b">Personal Profile</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-500 mb-1">Full Name</label>
            <p class="text-gray-900 font-medium">{{ $user->name }}</p>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-500 mb-1">Email</label>
            <p class="text-gray-900">{{ $user->email }}</p>
        </div>

        @if($user->date_of_birth)
        <div>
            <label class="block text-sm font-medium text-gray-500 mb-1">Date of Birth</label>
            <p class="text-gray-900">{{ \Carbon\Carbon::parse($user->date_of_birth)->format('d M, Y') }}</p>
        </div>
        @endif
    </div>
</div>

<!-- Employment Information (View Only) -->
<div class="bg-white shadow rounded-lg p-6 mb-6">
    <h2 class="text-lg font-semibold mb-4 pb-2 border-b">Employment Information</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @if($user->staff_id)
        <div>
            <label class="block text-sm font-medium text-gray-500 mb-1">Staff ID</label>
            <p class="text-gray-900 font-medium">{{ $user->staff_id }}</p>
        </div>
        @endif

        @if($user->job_role)
        <div>
            <label class="block text-sm font-medium text-gray-500 mb-1">Job Role / Position</label>
            <p class="text-gray-900">{{ $user->job_role }}</p>
        </div>
        @endif

        @if($user->start_date)
        <div>
            <label class="block text-sm font-medium text-gray-500 mb-1">Start Date</label>
            <p class="text-gray-900">{{ \Carbon\Carbon::parse($user->start_date)->format('d M, Y') }}</p>
        </div>
        @endif

        @if($user->work_type)
        <div>
            <label class="block text-sm font-medium text-gray-500 mb-1">Work Type</label>
            <p class="text-gray-900 capitalize">{{ str_replace('-', ' ', $user->work_type) }}</p>
        </div>
        @endif

        @if($user->current_assignment)
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-500 mb-1">Current Assignment</label>
            <p class="text-gray-900">{{ $user->current_assignment }}</p>
        </div>
        @endif
    </div>
</div>

<!-- Contact Information (Editable) -->
<div class="bg-white shadow rounded-lg p-6 mb-6">
    <h2 class="text-lg font-semibold mb-4 pb-2 border-b">Contact Information</h2>
    <p class="text-sm text-gray-500 mb-4">You can update your contact details below.</p>

    <form method="POST" action="{{ route('my.profile.update') }}" class="space-y-4">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Phone</label>
                <input type="tel" name="phone" value="{{ old('phone', $user->phone ?? '') }}"
                       class="w-full border rounded px-3 py-2">
                @error('phone') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1">Address</label>
                <textarea name="address" rows="2" class="w-full border rounded px-3 py-2">{{ old('address', $user->address ?? '') }}</textarea>
                @error('address') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Emergency Contact Name</label>
                <input type="text" name="emergency_contact_name" value="{{ old('emergency_contact_name', $user->emergency_contact_name ?? '') }}"
                       class="w-full border rounded px-3 py-2">
                @error('emergency_contact_name') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Emergency Contact Phone</label>
                <input type="tel" name="emergency_contact_phone" value="{{ old('emergency_contact_phone', $user->emergency_contact_phone ?? '') }}"
                       class="w-full border rounded px-3 py-2">
                @error('emergency_contact_phone') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Save Contact Information
        </button>
    </form>
</div>

<!-- Password Update Section -->
<div class="bg-white shadow rounded-lg p-6 mb-6">
    <h2 class="text-lg font-semibold mb-4 pb-2 border-b">Update Password</h2>

    <form method="POST" action="{{ route('my.profile.password') }}" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium mb-1">Current Password</label>
            <input type="password" name="current_password" class="w-full border rounded px-3 py-2" required>
            @error('current_password') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">New Password</label>
            <input type="password" name="password" class="w-full border rounded px-3 py-2" required>
            @error('password') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Confirm New Password</label>
            <input type="password" name="password_confirmation" class="w-full border rounded px-3 py-2" required>
        </div>

        <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Update Password
        </button>
    </form>
</div>

@endsection
