@extends('layouts.app')
@section('page-heading', 'Settings')

@section('content')
<div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden p-6">

    @if(session('success'))
        <div class="mb-4 rounded-md bg-emerald-50 border border-emerald-100 p-3 text-sm text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="border-b border-gray-200 pb-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">General Settings</h2>
            
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700">Site Name</label>
                    <input type="text" name="site_name" value="{{ old('site_name', $setting->site_name) }}"
                           class="mt-1 w-full border border-gray-300 rounded p-2" />
                    <p class="text-xs text-gray-500 mt-1">The name of your organization or website.</p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700">Primary Email</label>
                    <input type="email" name="primary_email" value="{{ old('primary_email', $setting->primary_email) }}"
                           class="mt-1 w-full border border-gray-300 rounded p-2" />
                    <p class="text-xs text-gray-500 mt-1">Email address used for contact form submissions and notifications.</p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700">Logo</label>
                    <div class="mt-2 flex items-center gap-4">
                        <div class="w-28 h-28 bg-gray-50 rounded border flex items-center justify-center overflow-hidden">
                            @if($setting->logo_path)
                                <img src="{{ asset($setting->logo_path) }}" alt="logo" class="object-contain w-full h-full">
                            @else
                                <span class="text-xs text-gray-400">No logo</span>
                            @endif
                        </div>
                        <div>
                            <input type="file" name="logo" accept="image/*" />
                            <p class="text-xs text-gray-500 mt-1">Max 2MB. JPG, PNG, SVG allowed.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="border-b border-gray-200 pb-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Contact Information</h2>
            
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700">Contact Address</label>
                    <textarea name="contact_address" class="mt-1 w-full border border-gray-300 rounded p-2" rows="3" placeholder="Enter your office address">{{ old('contact_address', $setting->contact_address) }}</textarea>
                    <p class="text-xs text-gray-500 mt-1">Physical address displayed on the contact page.</p>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700">Contact Phone</label>
                        <input type="text" name="contact_phone" value="{{ old('contact_phone', $setting->contact_phone) }}" 
                               class="mt-1 w-full border border-gray-300 rounded p-2" 
                               placeholder="+1 (555) 123-4567" />
                        <p class="text-xs text-gray-500 mt-1">Phone number for contact page.</p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700">Contact Email</label>
                        <input type="email" name="contact_email" value="{{ old('contact_email', $setting->contact_email) }}" 
                               class="mt-1 w-full border border-gray-300 rounded p-2" 
                               placeholder="contact@example.com" />
                        <p class="text-xs text-gray-500 mt-1">Email address displayed on the contact page.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="border-b border-gray-200 pb-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Notification Settings</h2>
            
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700">Notification Recipients</label>
                    <input type="text" name="notification_recipients"
                           value="{{ old('notification_recipients', $setting->notification_recipients) }}"
                           class="mt-1 w-full border border-gray-300 rounded p-2"
                           placeholder="email1@example.com, email2@example.com" />
                    <p class="text-xs text-gray-500 mt-1">Comma-separated list of email addresses to receive notifications (new job applications, contact enquiries, etc.).</p>
                </div>
            </div>
        </div>

        <div class="pt-4 border-t flex items-center gap-3">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Save Settings</button>
            <a href="{{ url()->current() }}" class="text-sm text-gray-600 hover:underline">Cancel</a>
        </div>
    </form>
</div>
@endsection
