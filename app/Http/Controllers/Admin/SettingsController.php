<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;

class SettingsController extends Controller
{
    public function index()
    {
        $setting = Setting::first() ?? new Setting(); 
        return view('admin.settings.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'site_name' => 'required|string|max:255',
            'primary_email' => 'nullable|email',
            'contact_email' => 'nullable|email',
            'notification_recipients' => ['nullable', 'string', function ($attribute, $value, $fail) {
                if ($value) {
                    $emails = array_map('trim', explode(',', $value));
                    foreach ($emails as $email) {
                        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                            $fail('The notification recipients must contain valid email addresses separated by commas.');
                            break;
                        }
                    }
                }
            }],
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,svg|max:2048',
        ]);

        $setting = Setting::first() ?? new Setting();

        $setting->site_name = $request->site_name;
        $setting->primary_email = $request->primary_email;
        $setting->contact_address = $request->contact_address;
        $setting->contact_phone = $request->contact_phone;
        $setting->contact_email = $request->contact_email;
        $setting->notification_recipients = $request->notification_recipients;

        // Handle logo upload
        if ($request->hasFile('logo')) {

            if ($setting->logo_path && file_exists(public_path($setting->logo_path))) {
                unlink(public_path($setting->logo_path));
            }

            $file = $request->file('logo');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);

            $setting->logo_path = 'images/' . $filename;
        }

        $setting->save();

        return redirect()->back()->with('success', 'Settings saved successfully.');
    }
}
