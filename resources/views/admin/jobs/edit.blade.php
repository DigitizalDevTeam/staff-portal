@extends('layouts.app')
@section('page-heading', 'Edit Job')
@section('content')

<div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden mx-auto">
    <div class="px-6 py-6 border-b border-gray-200 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Edit Job</h1>
        </div>
        <a href="{{ route('admin.jobs.index') }}" class="text-gray-600 hover:underline">Back</a>
    </div>

    <div class="px-6 py-6">
        <form action="{{ route('admin.jobs.update', $job->id) }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Job Title <span class="text-red-500">*</span></label>
                    <input type="text" name="title" value="{{ old('title', $job->title) }}" class="w-full border border-gray-300 rounded px-4 py-2 focus:ring-blue-200" required>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Location</label>
                    <input type="text" name="location" value="{{ old('location', $job->location) }}" class="w-full border border-gray-300 rounded px-4 py-2">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Job Type</label>
                    <select name="type" class="w-full border border-gray-300 rounded px-4 py-2">
                        <option value="">Select Type</option>
                        <option value="Full-time" {{ old('type', $job->type) == 'Full-time' ? 'selected' : '' }}>Full-time</option>
                        <option value="Part-time" {{ old('type', $job->type) == 'Part-time' ? 'selected' : '' }}>Part-time</option>
                        <option value="Contract" {{ old('type', $job->type) == 'Contract' ? 'selected' : '' }}>Contract</option>
                        <option value="Casual" {{ old('type', $job->type) == 'Casual' ? 'selected' : '' }}>Casual</option>
                        <option value="Remote" {{ old('type', $job->type) == 'Remote' ? 'selected' : '' }}>Remote</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Sector</label>
                    <select name="sector" class="w-full border border-gray-300 rounded px-4 py-2">
                        <option value="">Select Sector</option>
                        <option value="Manufacturing" {{ old('sector', $job->sector ?? '') == 'Manufacturing' ? 'selected' : '' }}>Manufacturing</option>
                        <option value="Logistics" {{ old('sector', $job->sector ?? '') == 'Logistics' ? 'selected' : '' }}>Logistics</option>
                        <option value="Agriculture" {{ old('sector', $job->sector ?? '') == 'Agriculture' ? 'selected' : '' }}>Agriculture</option>
                        <option value="Construction" {{ old('sector', $job->sector ?? '') == 'Construction' ? 'selected' : '' }}>Construction</option>
                        <option value="Healthcare" {{ old('sector', $job->sector ?? '') == 'Healthcare' ? 'selected' : '' }}>Healthcare</option>
                        <option value="Education" {{ old('sector', $job->sector ?? '') == 'Education' ? 'selected' : '' }}>Education</option>
                        <option value="IT" {{ old('sector', $job->sector ?? '') == 'IT' ? 'selected' : '' }}>IT</option>
                        <option value="Hospitality" {{ old('sector', $job->sector ?? '') == 'Hospitality' ? 'selected' : '' }}>Hospitality</option>
                        <option value="Retail" {{ old('sector', $job->sector ?? '') == 'Retail' ? 'selected' : '' }}>Retail</option>
                        <option value="Other" {{ old('sector', $job->sector ?? '') == 'Other' ? 'selected' : '' }}>Other</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Status</label>
                    <select name="status" class="w-full border border-gray-300 rounded px-4 py-2">
                        <option value="active" {{ old('status', $job->status ?? 'active') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status', $job->status ?? 'active') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Pay Rate / Salary</label>
                    <input type="text" name="salary" value="{{ old('salary', $job->salary) }}" class="w-full border border-gray-300 rounded px-4 py-2" placeholder="e.g., $25/hr or $50,000/year">
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Job Description</label>
                <textarea name="description" rows="6" class="w-full border border-gray-300 rounded px-4 py-2">{{ old('description', $job->description) }}</textarea>
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded shadow-sm transition">Update Job</button>
                <a href="{{ route('admin.jobs.index') }}" class="text-gray-600 hover:underline">Cancel</a>
            </div>
        </form>
    </div>
</div>

@endsection
